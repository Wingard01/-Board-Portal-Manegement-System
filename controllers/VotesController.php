<?php

namespace app\controllers;

use Yii;
use app\models\Votes;
use app\models\AgendaItems;
use app\models\Meetings;
use app\models\Users;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;

class VotesController extends CompanyBaseController
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('votes.view') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'view','create'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('votes.save') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('votes.create') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('votes.update') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('votes.delete') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    Yii::$app->session->setFlash('error', 'You are not allowed to access this page.');
                    return $this->redirect(['site/index']);
                },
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
     * List votes for a meeting with company isolation.
     * Users can only view votes from their company.
     */
    public function actionIndex($meeting_id)
    {
        // Find meeting using company-filtered query
        $meeting = $this->findMeetingModel($meeting_id);
        
        // Check if user has access to this meeting
        $this->checkCompanyAccess($meeting->company_id);

        // AUDIT LOG: View votes list for meeting
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            'vote',
            null,
            'Votes for Meeting: ' . ($meeting->title ?? 'Meeting #' . $meeting_id)
        );

        // Fetch votes using company-filtered query
        $votes = $this->getCompanyQuery(Votes::class)
                    ->andWhere(['meeting_id' => $meeting_id])
                    ->all();

        return $this->render('index', [
            'votes' => $votes,
            'meeting' => $meeting,
        ]);
    }

    /**
     * View a single vote with company isolation.
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to view this vote
        $this->checkCompanyAccess($model->company_id);

        // AUDIT LOG: View single vote
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            'vote',
            $model->id,
            'Vote Details'
        );

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Create a new vote for a meeting with company isolation.
     * Users can only create votes for meetings from their company.
     */
    public function actionCreate($meeting_id)
    {
        $meeting = $this->findMeetingModel($meeting_id);
        $this->checkCompanyAccess($meeting->company_id);

        $model = new Votes();
        $model->meeting_id = $meeting_id;

        if ($model->load(Yii::$app->request->post())) {
            $model->company_id = $meeting->company_id; // if Votes table has company_id
            
            // Get agenda item title for logging
            $agendaTitle = '';
            if ($model->agenda_item_id) {
                $agendaItem = AgendaItems::findOne($model->agenda_item_id);
                $agendaTitle = $agendaItem ? $agendaItem->title : 'Agenda #' . $model->agenda_item_id;
            }
            
            if ($model->save()) {
                // AUDIT LOG: Vote created
                $this->logCrudOperation('CREATE', $model);
                
                Yii::$app->session->setFlash('success', 'Vote recorded successfully.');
                return $this->redirect(['index', 'meeting_id' => $meeting_id]);
            } else {
                // AUDIT LOG: Vote creation failed
                $this->logFailedAction(
                    \app\models\AuditLog::ACTION_CREATE,
                    'vote',
                    null,
                    'New Vote for ' . $agendaTitle,
                    'Validation failed: ' . json_encode($model->errors)
                );
                
                Yii::$app->session->setFlash('error', 'Failed to record vote.');
            }
        }

        // Fetch agenda items for dropdown
        $agendaItems = ArrayHelper::map(
            AgendaItems::find()->where(['meeting_id' => $meeting_id])->all(),
            'id',
            'title'
        );

        // Fetch users for dropdown
        $users = ArrayHelper::map(
            Users::find()->all(),
            'id',
            'username'
        );

        return $this->render('create', [
            'model' => $model,
            'agendaItems' => $agendaItems,
            'users' => $users,
            'meeting' => $meeting,
        ]);
    }

    /**
     * Update an existing vote with company isolation.
     * Users can only update votes from their company.
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to update this vote
        $this->checkCompanyAccess($model->company_id);
        
        $oldAttributes = $model->oldAttributes;

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                // Calculate changes
                $changes = [];
                foreach ($model->attributes as $key => $value) {
                    if (isset($oldAttributes[$key]) && $oldAttributes[$key] != $value) {
                        $changes[$key] = [
                            'old' => $oldAttributes[$key],
                            'new' => $value
                        ];
                    }
                }
                
                // AUDIT LOG: Vote updated
                $this->logCrudOperation('UPDATE', $model, $oldAttributes, $changes);
                
                Yii::$app->session->setFlash('success', 'Vote updated successfully.');
                return $this->redirect(['index', 'meeting_id' => $model->meeting_id]);
            } else {
                // AUDIT LOG: Vote update failed
                $this->logFailedAction(
                    \app\models\AuditLog::ACTION_UPDATE,
                    'vote',
                    $model->id,
                    'Vote Update',
                    'Validation failed: ' . json_encode($model->errors)
                );
                
                Yii::$app->session->setFlash('error', 'Failed to update vote.');
            }
        }

        // Fetch agenda items using company-filtered query
        $agendaItems = $this->getCompanyQuery(AgendaItems::class)
                          ->andWhere(['meeting_id' => $model->meeting_id])
                          ->all();

        // Fetch users using company-filtered query
        $users = $this->getCompanyQuery(Users::class)->all();

        return $this->render('update', [
            'model' => $model,
            'agendaItems' => $agendaItems,
            'users' => $users,
        ]);
    }

    /**
     * Delete an existing vote with company isolation.
     * Users can only delete votes from their company.
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to delete this vote
        $this->checkCompanyAccess($model->company_id);

        $meeting_id = $model->meeting_id;
        
        // AUDIT LOG: Vote deleted (log before actual deletion)
        $this->logCrudOperation('DELETE', $model);
        
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Vote deleted successfully.');
        } else {
            // AUDIT LOG: Vote deletion failed
            $this->logFailedAction(
                \app\models\AuditLog::ACTION_DELETE,
                'vote',
                $model->id,
                'Vote Deletion',
                'Database deletion failed'
            );
            
            Yii::$app->session->setFlash('error', 'Failed to delete vote.');
        }

        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }

    /**
     * Cast a vote (if you have a separate action for voting)
     */
    public function actionCast($meeting_id, $agenda_item_id)
    {
        $meeting = $this->findMeetingModel($meeting_id);
        $this->checkCompanyAccess($meeting->company_id);
        
        $model = new Votes();
        $model->meeting_id = $meeting_id;
        $model->agenda_item_id = $agenda_item_id;
        $model->voter_id = Yii::$app->user->id;
        $model->company_id = $meeting->company_id;

        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            
            if ($model->save()) {
                // Get agenda item for logging
                $agendaItem = AgendaItems::findOne($agenda_item_id);
                $agendaTitle = $agendaItem ? $agendaItem->title : 'Agenda #' . $agenda_item_id;
                
                // AUDIT LOG: Vote cast
                $this->logAction(
                    'CAST', // You might want to add this to your AuditLog constants
                    'vote',
                    $model->id,
                    'Vote cast for: ' . $agendaTitle,
                    null,
                    null,
                    ['vote' => $model->vote_value]
                );
                
                Yii::$app->session->setFlash('success', 'Your vote has been recorded.');
                return $this->redirect(['meetings/view', 'id' => $meeting_id]);
            }
        }
        
        return $this->render('cast', [
            'model' => $model,
            'meeting' => $meeting,
            'agenda_item_id' => $agenda_item_id,
        ]);
    }

    /**
     * Export votes (if you have export functionality)
     */
    public function actionExport($meeting_id)
    {
        $meeting = $this->findMeetingModel($meeting_id);
        $this->checkCompanyAccess($meeting->company_id);
        
        // AUDIT LOG: Votes exported
        $this->logExportAction(
            'vote',
            null,
            'Votes Export for Meeting: ' . ($meeting->title ?? 'Meeting #' . $meeting_id)
        );
        
        // Your export logic here
        // ...
    }

    /**
     * Finds the Votes model based on its primary key value.
     * Regular users can only find votes from their company.
     * 
     * @param int $id
     * @return Votes the loaded model
     * @throws NotFoundHttpException if the model cannot be found or user doesn't have access
     */
    protected function findModel($id)
    {
        // Use company-filtered query to ensure security
        $query = $this->getCompanyQuery(Votes::class);
        $model = $query->andWhere(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested vote does not exist.');
        }

        return $model;
    }

    /**
     * Finds the Meetings model based on its primary key value.
     * Regular users can only find meetings from their company.
     * 
     * @param int $id
     * @return Meetings the loaded model
     * @throws NotFoundHttpException if the model cannot be found or user doesn't have access
     */
    protected function findMeetingModel($id)
    {
        // Use company-filtered query to ensure security
        $query = $this->getCompanyQuery(Meetings::class);
        $model = $query->andWhere(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested meeting does not exist.');
        }

        return $model;
    }
}