<?php

namespace app\controllers;

use app\models\Company;
use app\models\User;
use Yii;
use app\models\ActionItems;
use app\models\Meetings;
use app\models\AgendaItems;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class ActionItemsController extends CompanyBaseController
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'bulk-update' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all action items for a meeting
     */
   public function actionIndex($meeting_id = null)
{
    $user = Yii::$app->user->identity;
    
    $query = ActionItems::find()
        ->joinWith('meeting')
        ->where(['meetings.company_id' => $user->company_id]);
    
    if ($meeting_id) {
        $meeting = Meetings::find()
            ->where(['id' => $meeting_id, 'company_id' => $user->company_id])
            ->one();
            
        if (!$meeting) throw new NotFoundHttpException('Meeting not found.');
        
        $query->andWhere(['action_items.meeting_id' => $meeting_id]);
        $title = "Action Items for: " . $meeting->title;
    } else {
        $meeting = null;
        $title = "All Action Items";
    }
    
    $actionItems = $query->all();

    return $this->render('index', [
        'meeting' => $meeting,
        'actionItems' => $actionItems,
        'title' => $title
    ]);
}

    /**
     * Displays a single ActionItems model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to this action item (based on company)
        $user = Yii::$app->user->identity;
        if ($model->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to view this action item.');
        }
        
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new action item
     */
    public function actionCreate($meeting_id = null)
    {
        $user = Yii::$app->user->identity;

        $model = new ActionItems();
        $model->company_id = $user->company_id;   // auto-fill
        $model->created_by = $user->id;

        // Restrict everything to the logged-in user's company
        $companies = Company::find()
            ->where(['id' => $user->company_id])
            ->all();

        $meetings = Meetings::find()
            ->where(['company_id' => $user->company_id])
            ->all();

        $users = User::find()
            ->where(['company_id' => $user->company_id])
            ->all();

        $agendaItems = AgendaItems::find()
            ->where([
                'company_id' => $user->company_id,
                'meeting_id' => $meeting_id
            ])
            ->all();

        // Force: meeting must belong to this company
        $meeting = Meetings::find()
            ->where([
                'id' => $meeting_id,
                'company_id' => $user->company_id
            ])
            ->one();

        if (!$meeting) {
            throw new \yii\web\ForbiddenHttpException('Unauthorized access');
        }

        // Set default meeting_id
        $model->meeting_id = $meeting_id;

        // Save data
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Action Item created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'companies' => $companies,
            'meetings' => $meetings,
            'users' => $users,
            'agendaItems' => $agendaItems,
            'meeting' => $meeting,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to this action item (based on company)
        $user = Yii::$app->user->identity;
        if ($model->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to update this action item.');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Action Item updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        // Get related data for the form
        $companies = Company::find()
            ->where(['id' => $user->company_id])
            ->all();

        $meetings = Meetings::find()
            ->where(['company_id' => $user->company_id])
            ->all();

        $users = User::find()
            ->where(['company_id' => $user->company_id])
            ->all();

        $agendaItems = AgendaItems::find()
            ->where(['meeting_id' => $model->meeting_id])
            ->all();

        return $this->render('update', [
            'model' => $model,
            'companies' => $companies,
            'meetings' => $meetings,
            'users' => $users,
            'agendaItems' => $agendaItems,
        ]);
    }

    /**
     * Deletes an action item
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to this action item (based on company)
        $user = Yii::$app->user->identity;
        if ($model->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to delete this action item.');
        }
        
        $meeting_id = $model->meeting_id;
        $model->delete();
        Yii::$app->session->setFlash('success', 'Action Item deleted successfully.');
        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }
    
    /**
     * Finds the ActionItems model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ActionItems the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ActionItems::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested action item does not exist.');
    }
    
    /**
     * Preview bulk update changes
     * @return array
     */
    public function actionPreviewBulkUpdate()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $request = Yii::$app->request;
        $actionIds = $request->post('action_ids', []);
        $bulkStatus = $request->post('bulk_status', '');
        $assignedTo = $request->post('assigned_to', '');
        $dueDate = $request->post('due_date', '');
        $bulkNotes = $request->post('bulk_notes', '');
        
        if (empty($actionIds)) {
            return [
                'success' => false,
                'message' => 'No action items selected.'
            ];
        }
        
        // Verify user has access to all selected action items
        $user = Yii::$app->user->identity;
        $validItems = [];
        
        foreach ($actionIds as $actionId) {
            $item = ActionItems::findOne($actionId);
            if ($item && $item->company_id == $user->company_id) {
                $validItems[] = $item;
            }
        }
        
        if (empty($validItems)) {
            return [
                'success' => false,
                'message' => 'No accessible action items found.'
            ];
        }
        
        $previewItems = [];
        $users = User::find()->where(['company_id' => $user->company_id])->indexBy('id')->all();
        
        foreach ($validItems as $item) {
            $changes = [];
            
            // Status change
            if ($bulkStatus && $item->status !== $bulkStatus) {
                $changes[] = [
                    'field' => 'Status',
                    'from' => ucfirst(str_replace('_', ' ', $item->status)),
                    'to' => ucfirst(str_replace('_', ' ', $bulkStatus)),
                    'from_class' => $this->getStatusClass($item->status),
                    'to_class' => $this->getStatusClass($bulkStatus)
                ];
            }
            
            // Assigned to change
            if ($assignedTo && $item->assigned_to != $assignedTo) {
                $oldUser = $item->assigned_to && isset($users[$item->assigned_to]) 
                    ? $users[$item->assigned_to]->username 
                    : 'Not assigned';
                $newUser = isset($users[$assignedTo]) ? $users[$assignedTo]->username : 'Unknown';
                if ($oldUser !== $newUser) {
                    $changes[] = [
                        'field' => 'Assigned To',
                        'from' => $oldUser,
                        'to' => $newUser
                    ];
                }
            }
            
            // Due date change
            if ($dueDate && $item->due_date !== $dueDate) {
                $oldDate = $item->due_date ? Yii::$app->formatter->asDate($item->due_date, 'short') : 'Not set';
                $newDate = Yii::$app->formatter->asDate($dueDate, 'short');
                if ($oldDate !== $newDate) {
                    $changes[] = [
                        'field' => 'Due Date',
                        'from' => $oldDate,
                        'to' => $newDate
                    ];
                }
            }
            
            // Notes addition
            if ($bulkNotes) {
                $changes[] = [
                    'field' => 'Notes',
                    'from' => $item->notes ? 'Has existing notes' : 'No notes',
                    'to' => 'Will add: ' . substr($bulkNotes, 0, 50) . (strlen($bulkNotes) > 50 ? '...' : '')
                ];
            }
            
            if (!empty($changes)) {
                $previewItems[] = [
                    'id' => $item->id,
                    'description' => $item->description,
                    'changes' => $changes
                ];
            }
        }
        
        if (empty($previewItems)) {
            return [
                'success' => false,
                'message' => 'No changes detected for selected items.'
            ];
        }
        
        // Generate HTML preview
        $html = $this->renderPartial('_bulk_preview', [
            'previewItems' => $previewItems,
            'totalItems' => count($validItems),
            'bulkNotes' => $bulkNotes
        ]);
        
        return [
            'success' => true,
            'html' => $html,
            'count' => count($previewItems)
        ];
    }

    /**
     * Bulk update action items with full form support
     * @return \yii\web\Response|array
     */
    public function actionBulkUpdate()
    {
        $request = Yii::$app->request;
        
        if ($request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        }
        
        $actionIds = $request->post('action_ids', []);
        $bulkStatus = $request->post('bulk_status', '');
        $assignedTo = $request->post('assigned_to', '');
        $dueDate = $request->post('due_date', '');
        $bulkNotes = $request->post('bulk_notes', '');
        $meetingId = $request->post('meeting_id');
        
        if (empty($actionIds)) {
            if ($request->isAjax) {
                return [
                    'success' => false,
                    'message' => 'No action items selected.'
                ];
            } else {
                Yii::$app->session->setFlash('error', 'No action items selected.');
                return $this->redirect(['meetings/view', 'id' => $meetingId]);
            }
        }
        
        $user = Yii::$app->user->identity;
        $updatedCount = 0;
        $errors = [];
        
        foreach ($actionIds as $actionId) {
            $model = ActionItems::findOne($actionId);
            
            // Check access and meeting_id
            if ($model && $model->company_id == $user->company_id && $model->meeting_id == $meetingId) {
                $hasChanges = false;
                
                // Update status
                if ($bulkStatus && in_array($bulkStatus, ['completed', 'in_progress', 'pending', 'cancelled'])) {
                    if ($model->status !== $bulkStatus) {
                        $model->status = $bulkStatus;
                        $hasChanges = true;
                        
                        // Set completed date if marking as completed
                        if ($bulkStatus === 'completed') {
                            $model->completed_at = date('Y-m-d H:i:s');
                        }
                    }
                }
                
                // Update assigned to
                if ($assignedTo !== '') {
                    if ($model->assigned_to != $assignedTo) {
                        $model->assigned_to = $assignedTo ?: null;
                        $hasChanges = true;
                    }
                }
                
                // Update due date
                if ($dueDate !== '') {
                    if ($model->due_date !== $dueDate) {
                        $model->due_date = $dueDate ?: null;
                        $hasChanges = true;
                    }
                }
                
                // Add notes
                if ($bulkNotes) {
                    $existingNotes = $model->notes ?: '';
                    $model->notes = $existingNotes . ($existingNotes ? "\n\n" : '') . 
                                   "Bulk Update: " . date('Y-m-d H:i:s') . "\n" . $bulkNotes;
                    $hasChanges = true;
                }
                
                if ($hasChanges && $model->save()) {
                    $updatedCount++;
                } elseif ($hasChanges) {
                    $errors[] = "Action item #{$actionId}: " . implode(', ', $model->getFirstErrors());
                }
            }
        }
        
        $message = "Successfully updated {$updatedCount} action item(s).";
        
        if ($request->isAjax) {
            return [
                'success' => $updatedCount > 0,
                'message' => $message,
                'updatedCount' => $updatedCount,
                'errors' => $errors
            ];
        } else {
            if ($updatedCount > 0) {
                Yii::$app->session->setFlash('success', $message);
            } else {
                Yii::$app->session->setFlash('error', 'No items were updated. ' . implode(', ', $errors));
            }
            return $this->redirect(['meetings/view', 'id' => $meetingId]);
        }
    }

    /**
     * Get CSS class for status badge
     * @param string $status
     * @return string
     */
    private function getStatusClass($status)
    {
        switch($status) {
            case 'completed': return 'badge-success';
            case 'in_progress': return 'badge-info';
            case 'pending': return 'badge-warning';
            case 'cancelled': return 'badge-danger';
            default: return 'badge-secondary';
        }
    }
}