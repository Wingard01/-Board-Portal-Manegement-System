<?php

namespace app\controllers;

use app\models\User;
use Yii;
use app\models\Resolutions;
use app\models\Meetings;
use app\models\AgendaItems;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;
use yii\db\Expression;

class ResolutionsController extends Controller
{
    public function actionCreate($agenda_item_id = null, $meeting_id = null)
{
    $model = new Resolutions();
    
    // Set default agenda item if provided
    if ($agenda_item_id) {
        $model->agenda_item_id = $agenda_item_id;
        
        // Also set meeting_id from agenda item
        $agendaItem = AgendaItems::findOne($agenda_item_id);
        if ($agendaItem && $agendaItem->meeting_id) {
            $model->meeting_id = $agendaItem->meeting_id;
        }
    }
    
    // Or set from meeting_id parameter
    if ($meeting_id) {
        $model->meeting_id = $meeting_id;
    }
    
    if ($model->load(Yii::$app->request->post())) {
        // If meeting_id wasn't set from form, get it from agenda item
        if (empty($model->meeting_id) && $model->agenda_item_id) {
            $agendaItem = AgendaItems::findOne($model->agenda_item_id);
            if ($agendaItem && $agendaItem->meeting_id) {
                $model->meeting_id = $agendaItem->meeting_id;
            }
        }
        
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Resolution created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            Yii::$app->session->setFlash('error', 'There was an error saving the resolution.');
        }
    }
    
    // Get agenda items for dropdown
    $agendaItems = $this->getAgendaItemsForDropdown();
    
    // Get company members for approved_by dropdown
    list($users, $meeting) = $this->getCompanyUsers($agenda_item_id, $meeting_id);
    
    return $this->render('create', [
        'model' => $model,
        'agendaItems' => $agendaItems,
        'users' => $users,
        'meeting' => $meeting,
        'agenda_item_id' => $agenda_item_id,
    ]);
}
    
    /**
     * Updates an existing resolution
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Store original values for comparison
        $originalAttributes = $model->attributes;
        
        if ($model->load(Yii::$app->request->post())) {
            // Set updated_by and updated_at
            $model->updated_by = Yii::$app->user->id;
            $model->updated_at = new Expression('NOW()');
            
            if ($model->save()) {
                // Log changes
                $this->logChanges($originalAttributes, $model->attributes);
                
                Yii::$app->session->setFlash('success', 'Resolution updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'There was an error updating the resolution. ' . 
                    implode(', ', $model->getFirstErrors()));
            }
        }
        
        // Get agenda items for dropdown
        $agendaItems = $this->getAgendaItemsForDropdown();
        
        // Get company members for approved_by dropdown
        list($users, $meeting) = $this->getCompanyUsersForModel($model);
        
        return $this->render('update', [
            'model' => $model,
            'agendaItems' => $agendaItems,
            'users' => $users,
            'meeting' => $meeting,
        ]);
    }
    
    /**
     * View a single resolution
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Load related data
        $model->agendaItem; // Eager load
        
        return $this->render('view', [
            'model' => $model,
        ]);
    }
    
    /**
     * Delete a resolution
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Get meeting_id before deletion
        $meetingId = null;
        if ($model->agendaItem && $model->agendaItem->meeting) {
            $meetingId = $model->agendaItem->meeting->id;
        }
        
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Resolution deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'There was an error deleting the resolution.');
        }
        
        if ($meetingId) {
            return $this->redirect(['meetings/view', 'id' => $meetingId]);
        }
        
        return $this->redirect(['index']);
    }
    
    /**
     * Log changes made to the resolution
     */
    private function logChanges($oldAttributes, $newAttributes)
    {
        $changes = [];
        foreach ($oldAttributes as $key => $oldValue) {
            if (isset($newAttributes[$key]) && $oldValue != $newAttributes[$key]) {
                $changes[$key] = [
                    'old' => $oldValue,
                    'new' => $newAttributes[$key]
                ];
            }
        }
        
        if (!empty($changes)) {
            Yii::info("Resolution changes: " . print_r($changes, true));
        }
    }
    
    /**
     * Get agenda items formatted for dropdown
     */
    private function getAgendaItemsForDropdown()
    {
        $agendaItemsQuery = AgendaItems::find()
            ->with(['meeting'])
            ->all();
        
        return ArrayHelper::map($agendaItemsQuery, 'id', function($item) {
            return $item->title . ' (Meeting: ' . ($item->meeting->title ?? 'N/A') . ')';
        });
    }
    
    /**
     * Get company users for create action
     */
    private function getCompanyUsers($agenda_item_id = null, $meeting_id = null)
    {
        $users = [];
        $meeting = null;
        
        // Try to get from meeting_id first
        if ($meeting_id) {
            $meeting = Meetings::findOne($meeting_id);
            if ($meeting && isset($meeting->company_id)) {
                $users = $this->getUsersByCompanyId($meeting->company_id);
            }
        }
        
        // If no users found, try to get from agenda item
        if (empty($users) && $agenda_item_id) {
            $agendaItem = AgendaItems::findOne($agenda_item_id);
            if ($agendaItem && $agendaItem->meeting && isset($agendaItem->meeting->company_id)) {
                $meeting = $agendaItem->meeting;
                $users = $this->getUsersByCompanyId($agendaItem->meeting->company_id);
            }
        }
        
        return [$users, $meeting];
    }
    
    /**
     * Get company users for update action
     */
    private function getCompanyUsersForModel($model)
    {
        $users = [];
        $meeting = null;
        
        if ($model->agendaItem && $model->agendaItem->meeting) {
            $meeting = $model->agendaItem->meeting;
            if ($meeting && isset($meeting->company_id)) {
                $users = $this->getUsersByCompanyId($meeting->company_id);
            }
        }
        
        return [$users, $meeting];
    }
    
    /**
     * Get users by company ID and format for dropdown
     */
    private function getUsersByCompanyId($company_id)
    {
        if (!$company_id) {
            Yii::warning("No company_id provided");
            return [];
        }
        
        try {
            // Try to get users with this company_id
            $usersQuery = User::find()
                ->where(['company_id' => $company_id])
                ->orderBy(['username' => SORT_ASC])
                ->all();
            
            $users = [];
            if (!empty($usersQuery)) {
                $users = ArrayHelper::map($usersQuery, 'id', function($user) {
                    return $user->username . ' (' . ($user->email ?? 'No email') . ')';
                });
            }
            
            return $users;
            
        } catch (\Exception $e) {
            Yii::error("Error fetching users: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Finds the Resolutions model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     */
    protected function findModel($id)
    {
        if (($model = Resolutions::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested resolution does not exist.');
    }
    public function actionIndex($meeting_id = null)
{
    if ($meeting_id) {
        // Get resolutions for a specific meeting
        $meeting = \app\models\Meetings::findOne($meeting_id);
        if (!$meeting) {
            throw new \yii\web\NotFoundHttpException('Meeting not found.');
        }
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => \app\models\Resolutions::find()
                ->where(['meeting_id' => $meeting_id])
                ->with(['agendaItem', 'approvedBy']),
            'sort' => [
                'defaultOrder' => ['resolution_date' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'meeting' => $meeting,
        ]);
    } else {
        // Show all resolutions
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => \app\models\Resolutions::find()->with(['agendaItem', 'approvedBy']),
            'sort' => [
                'defaultOrder' => ['resolution_date' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'meeting' => null,
        ]);
    }
}
}