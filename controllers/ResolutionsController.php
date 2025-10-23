<?php

namespace app\controllers;

use Yii;
use app\models\Resolutions;
use app\models\AgendaItems;
use app\models\Meetings;
// Remove: use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class ResolutionsController extends CompanyBaseController  // ← Extend CompanyBaseController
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
                        'actions' => ['index'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('resolutions.view') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('resolutions.create') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('resolutions.update') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('resolutions.delete') || Yii::$app->user->identity->isSuperAdmin();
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
     * Lists all resolutions for a given meeting.
     * Users can only view resolutions from their company.
     */
    public function actionIndex($meeting_id)
    {
        // Find meeting using company-filtered query
        $meeting = $this->findMeetingModel($meeting_id);
        
        // Check if user has access to this meeting
        $this->checkCompanyAccess($meeting->company_id);

        // Fetch resolutions using company-filtered query
        $resolutions = $this->getCompanyQuery(Resolutions::class)
                          ->andWhere(['meeting_id' => $meeting_id])
                          ->all();

        return $this->render('index', [
            'meeting' => $meeting,
            'resolutions' => $resolutions,
        ]);
    }

    /**
     * Create a new resolution for a meeting.
     * Users can only create resolutions for meetings from their company.
     */
    public function actionCreate($meeting_id)
    {
        // Find meeting using company-filtered query
        $meeting = $this->findMeetingModel($meeting_id);
        
        // Check if user has access to this meeting
        $this->checkCompanyAccess($meeting->company_id);

        $model = new Resolutions();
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
                Yii::$app->session->setFlash('success', 'Resolution added successfully.');
                return $this->redirect(['index', 'meeting_id' => $meeting_id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to create resolution. Please check your input.');
            }
        }

        // Fetch agenda items using company-filtered query
        $agendaItems = $this->getCompanyQuery(AgendaItems::class)
                          ->andWhere(['meeting_id' => $meeting_id])
                          ->select(['title', 'id'])
                          ->indexBy('id')
                          ->column();

        return $this->render('create', [
            'model' => $model,
            'agendaItems' => $agendaItems,
            'meeting' => $meeting,
        ]);
    }

    /**
     * Update an existing resolution.
     * Users can only update resolutions from their company.
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to this resolution
        $this->checkCompanyAccess($model->company_id);

        // Fetch agenda items using company-filtered query
        $agendaItems = $this->getCompanyQuery(AgendaItems::class)
                          ->andWhere(['meeting_id' => $model->meeting_id])
                          ->select(['title', 'id'])
                          ->indexBy('id')
                          ->column();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Resolution updated successfully.');
            return $this->redirect(['index', 'meeting_id' => $model->meeting_id]);
        } else {
            Yii::$app->session->setFlash('error', 'Failed to update resolution.');
        }

        return $this->render('update', [
            'model' => $model,
            'agendaItems' => $agendaItems,
        ]);
    }

    /**
     * Delete an existing resolution.
     * Users can only delete resolutions from their company.
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to delete this resolution
        $this->checkCompanyAccess($model->company_id);

        $meetingId = $model->meeting_id;
        
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Resolution deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete resolution.');
        }

        return $this->redirect(['index', 'meeting_id' => $meetingId]);
    }

    /**
     * Finds the Resolutions model based on its primary key value.
     * Regular users can only find resolutions from their company.
     * 
     * @param int $id
     * @return Resolutions the loaded model
     * @throws NotFoundHttpException if the model cannot be found or user doesn't have access
     */
    protected function findModel($id)
    {
        // Use company-filtered query to ensure security
        $query = $this->getCompanyQuery(Resolutions::class);
        $model = $query->andWhere(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested resolution does not exist.');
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