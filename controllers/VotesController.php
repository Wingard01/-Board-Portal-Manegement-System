<?php

namespace app\controllers;

use Yii;
use app\models\Votes;
use app\models\AgendaItems;
use app\models\Meetings;
use app\models\Users;
use yii\data\ActiveDataProvider;
// Remove: use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class VotesController extends CompanyBaseController  // ← Extend CompanyBaseController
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
        // Find meeting using company-filtered query
        $meeting = $this->findMeetingModel($meeting_id);
        
        // Check if user has access to this meeting
        $this->checkCompanyAccess($meeting->company_id);

        $model = new Votes();
        $model->meeting_id = $meeting_id;
        
        // Auto-set company_id for regular users
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $model->company_id = $meeting->company_id;
        }

        if ($model->load(Yii::$app->request->post())) {
            // Ensure company_id is set for regular users
            if (!Yii::$app->user->identity->isSuperAdmin() && empty($model->company_id)) {
                $model->company_id = $meeting->company_id;
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Vote recorded successfully.');
                return $this->redirect(['index', 'meeting_id' => $meeting_id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to record vote. Please check your input.');
            }
        }

        // Fetch agenda items using company-filtered query
        $agendaItems = $this->getCompanyQuery(AgendaItems::class)
                          ->andWhere(['meeting_id' => $meeting_id])
                          ->all();

        // Fetch users using company-filtered query (only users from the same company)
        $users = $this->getCompanyQuery(Users::class)->all();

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

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Vote updated successfully.');
                return $this->redirect(['index', 'meeting_id' => $model->meeting_id]);
            } else {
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
        
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Vote deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete vote.');
        }

        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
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