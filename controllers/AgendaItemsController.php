<?php

namespace app\controllers;

use Yii;
use app\models\AgendaItems;
use app\models\Meetings;
use app\models\User;
use app\models\ActionItems;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class AgendaItemsController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Require authenticated users
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * List all agenda items for a meeting
     */
    public function actionIndex($meeting_id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $meeting = Meetings::findOne($meeting_id);
        if (!$meeting) {
            throw new NotFoundHttpException("Meeting not found.");
        }

        // Check if user has access to this meeting (based on company)
        if ($meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to view this meeting.');
        }

        $agendaItems = AgendaItems::find()
            ->where(['meeting_id' => $meeting_id])
            ->orderBy(['priority' => SORT_DESC, 'id' => SORT_ASC])
            ->all();

        return $this->render('index', [
            'meeting' => $meeting,
            'agendaItems' => $agendaItems,
        ]);
    }

    /**
     * View a single agenda item
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $model = $this->findModel($id);
        
        // Check if the agenda item has a meeting associated
        if (!$model->meeting) {
            throw new NotFoundHttpException("The associated meeting for this agenda item was not found.");
        }
        
        // Check if user has access to this agenda item (based on company)
        if ($model->meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to view this agenda item.');
        }
        
        // Fetch action items from the same meeting that are not linked to this agenda item
        // or are already linked to this agenda item (to show in the modal)
        $existingActionItems = ActionItems::find()
            ->where(['meeting_id' => $model->meeting_id])
            ->andWhere(['or', 
                ['agenda_item_id' => null], // Action items not linked to any agenda item
                ['agenda_item_id' => $id]   // Action items already linked to this agenda item
            ])
            ->orderBy(['status' => SORT_ASC, 'due_date' => SORT_ASC])
            ->all();
        
        return $this->render('view', [
            'model' => $model,
            'existingActionItems' => $existingActionItems,
        ]);
    }

    /**
     * Create a new agenda item for a meeting
     */
    public function actionCreate($meeting_id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $meeting = Meetings::findOne([
            'id' => $meeting_id,
            'company_id' => $user->company_id
        ]);
        
        if (!$meeting) {
            throw new NotFoundHttpException("Meeting not found or you don't have access.");
        }

        $model = new AgendaItems();
        $model->meeting_id = $meeting_id;
        $model->created_by = $user->id;
        $model->status = 'pending'; // Default status
        $model->priority = 2; // Default to medium priority

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Agenda item created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'meeting' => $meeting,
        ]);
    }

    /**
     * Update an agenda item
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $model = $this->findModel($id);
        
        // Check if the agenda item has a meeting associated
        if (!$model->meeting) {
            throw new NotFoundHttpException("The associated meeting for this agenda item was not found.");
        }
        
        // Check if user has access to this agenda item (based on company)
        if ($model->meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to update this agenda item.');
        }

        // Set updated_by
        $model->updated_by = $user->id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Agenda item updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        // Get meetings for dropdown (only from user's company)
        $meetings = Meetings::find()
            ->where(['company_id' => $user->company_id])
            ->all();

        // Get users for presenter dropdown
        $users = User::find()
            ->where(['company_id' => $user->company_id])
            ->all();

        return $this->render('update', [
            'model' => $model,
            'meetings' => $meetings,
            'users' => $users,
        ]);
    }

    /**
     * Delete an agenda item
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $model = $this->findModel($id);
        
        // Check if the agenda item has a meeting associated
        if (!$model->meeting) {
            throw new NotFoundHttpException("The associated meeting for this agenda item was not found.");
        }
        
        // Check if user has access to this agenda item (based on company)
        if ($model->meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to delete this agenda item.');
        }
        
        $meeting_id = $model->meeting_id;
        $model->delete();
        
        Yii::$app->session->setFlash('success', 'Agenda item deleted successfully.');
        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }

    /**
     * Link action items to agenda item
     * @param integer $id Agenda item ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionLinkActionItems($id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $model = $this->findModel($id);
        
        // Check if the agenda item has a meeting associated
        if (!$model->meeting) {
            throw new NotFoundHttpException("The associated meeting for this agenda item was not found.");
        }
        
        // Check if user has access to this agenda item
        if ($model->meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to modify this agenda item.');
        }
        
        if (Yii::$app->request->isPost) {
            $actionItemIds = Yii::$app->request->post('action_item_ids', []);
            
            foreach ($actionItemIds as $actionItemId) {
                $actionItem = ActionItems::findOne($actionItemId);
                
                // Verify the action item belongs to the same meeting
                if ($actionItem && $actionItem->meeting_id == $model->meeting_id) {
                    $actionItem->agenda_item_id = $model->id;
                    $actionItem->save();
                }
            }
            
            Yii::$app->session->setFlash('success', 'Action items linked successfully.');
        }
        
        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Unlink action item from agenda item
     * @param integer $id Agenda item ID
     * @param integer $action_item_id Action item ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUnlinkActionItem($id, $action_item_id)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return $this->redirect(['site/login']);
        }
        
        $model = $this->findModel($id);
        
        // Check if the agenda item has a meeting associated
        if (!$model->meeting) {
            throw new NotFoundHttpException("The associated meeting for this agenda item was not found.");
        }
        
        // Check if user has access
        if ($model->meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to modify this agenda item.');
        }
        
        $actionItem = ActionItems::findOne($action_item_id);
        
        if ($actionItem && $actionItem->agenda_item_id == $model->id) {
            $actionItem->agenda_item_id = null;
            $actionItem->save();
            Yii::$app->session->setFlash('success', 'Action item unlinked successfully.');
        }
        
        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Finds the AgendaItems model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return AgendaItems the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = AgendaItems::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested agenda item does not exist.');
    }
}