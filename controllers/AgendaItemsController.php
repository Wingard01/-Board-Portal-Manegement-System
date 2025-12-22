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
use yii\web\UploadedFile;

class AgendaItemsController extends CompanyBaseController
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

public function actionCreate($meeting_id)
{
    $meeting = Meetings::findOne($meeting_id);
    if (!$meeting) {
        throw new NotFoundHttpException('The requested meeting does not exist.');
    }
    
    $model = new AgendaItems();
    $model->meeting_id = $meeting_id;
    $model->company_id = Yii::$app->user->identity->company_id;
    
    if (Yii::$app->request->isPost) {
        // Load POST data
        $model->load(Yii::$app->request->post());
        $model->created_by = Yii::$app->user->id;
        
        // Get uploaded file instance
        $uploadedFile = UploadedFile::getInstance($model, 'documentFile');
        
        // Manually validate the file if uploaded
        if ($uploadedFile && $uploadedFile->tempName) {
            // Check file size
            if ($uploadedFile->size > 10 * 1024 * 1024) {
                $model->addError('documentFile', 'File size cannot exceed 10MB.');
            }
            
            // Check file extension
            $allowedExtensions = ['pdf', 'doc', 'docx', 'txt', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif', 'bmp', 'zip', 'rar'];
            $extension = strtolower($uploadedFile->extension);
            if (!in_array($extension, $allowedExtensions)) {
                $model->addError('documentFile', 'File type not allowed.');
            }
        }
        
        // Validate the model (excluding file validation errors)
        $valid = $model->validate();
        
        if ($valid) {
            // Save the model first
            if ($model->save(false)) {
                // Handle file upload AFTER the model is saved
                if ($uploadedFile && $uploadedFile->tempName) {
                    $model->documentFile = $uploadedFile; // Assign the uploaded file
                    if (!$model->uploadDocument()) {
                        Yii::$app->session->setFlash('error', 'Error uploading file.');
                    }
                }
                
                // Handle linked action items
                $linkedActionItems = Yii::$app->request->post('AgendaItems')['linked_action_items'] ?? [];
                $this->linkActionItems($model->id, $linkedActionItems, $meeting_id);
                
                Yii::$app->session->setFlash('success', 'Agenda item created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            Yii::$app->session->setFlash('error', 'Error creating agenda item: ' . implode(', ', $model->getFirstErrors()));
        }
    }
    
    // Get action items for this meeting
    $actionItems = ActionItems::find()
        ->where(['meeting_id' => $meeting_id])
        ->orderBy(['created_at' => SORT_DESC])
        ->all();
    
    return $this->render('create', [
        'model' => $model,
        'meeting' => $meeting,
        'actionItems' => $actionItems,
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
        $model = $this->findModel($id);
        $model->updated_by = Yii::$app->user->id;
        
        // Check if user has access to update this agenda item
        $user = Yii::$app->user->identity;
        if ($model->meeting && $model->meeting->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to update this agenda item.');
        }
        
        // Get meetings for dropdown
        $meetings = Meetings::find()
            ->where(['company_id' => Yii::$app->user->identity->company_id])
            ->orderBy(['start_time' => SORT_DESC])
            ->all();
        
        // Get action items for this meeting
        $actionItems = ActionItems::find()
            ->where(['meeting_id' => $model->meeting_id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
        
        if ($model->load(Yii::$app->request->post())) {
            // Handle file removal
            $removeFile = Yii::$app->request->post('remove_file');
            if ($removeFile == '1') {
                $model->removeFile();
            }
            
            // Handle new file upload
            $model->documentFile = UploadedFile::getInstance($model, 'documentFile');
            if ($model->documentFile) {
                // Remove old file if exists
                $model->removeFile();
                // Upload new file
                if (!$model->uploadDocument()) {
                    Yii::$app->session->setFlash('error', 'Error uploading file.');
                }
            }
            
            if ($model->save()) {
                // Handle linked action items
                $linkedActionItems = Yii::$app->request->post('AgendaItems')['linked_action_items'] ?? [];
                $this->linkActionItems($model->id, $linkedActionItems, $model->meeting_id);
                
                Yii::$app->session->setFlash('success', 'Agenda item updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Error updating agenda item: ' . implode(', ', $model->getFirstErrors()));
            }
        }
        
        return $this->render('update', [
            'model' => $model,
            'meetings' => $meetings,
            'actionItems' => $actionItems,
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
        
        // Delete the file first
        $model->removeFile();
        
        // Delete the agenda item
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
    private function linkActionItems($agendaItemId, $linkedActionItems, $meetingId)
    {
        // Get all action items for this meeting
        $allActionItems = ActionItems::find()
            ->where(['meeting_id' => $meetingId])
            ->all();
        
        foreach ($allActionItems as $actionItem) {
            if (in_array($actionItem->id, $linkedActionItems)) {
                // Link if checked
                if ($actionItem->agenda_item_id != $agendaItemId) {
                    $actionItem->agenda_item_id = $agendaItemId;
                    $actionItem->save(false);
                }
            } else {
                // Unlink if unchecked and currently linked to this agenda item
                if ($actionItem->agenda_item_id == $agendaItemId) {
                    $actionItem->agenda_item_id = null;
                    $actionItem->save(false);
                }
            }
        }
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
     * Download file for agenda item
     * @param integer $id Agenda item ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDownloadFile($id)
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
            throw new \yii\web\ForbiddenHttpException('You are not authorized to access this file.');
        }
        
        // Check if file exists
        if (!$model->file_path || !$model->fileExists()) {
            throw new NotFoundHttpException('The requested file does not exist.');
        }
        
        $filePath = $model->getAbsoluteFilePath();
        $fileName = $model->getFileName();
        
        if (file_exists($filePath)) {
            return Yii::$app->response->sendFile($filePath, $fileName);
        } else {
            throw new NotFoundHttpException('The requested file does not exist.');
        }
    }

    /**
     * Remove file from agenda item
     * @param integer $id Agenda item ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionRemoveFile($id)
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
        
        if ($model->removeFile()) {
            $model->save(false); // Save without validation
            Yii::$app->session->setFlash('success', 'File removed successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Error removing file.');
        }
        
        return $this->redirect(['update', 'id' => $model->id]);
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