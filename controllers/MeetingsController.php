<?php

namespace app\controllers;

use app\models\ActionItems;
use app\models\AgendaItems;
use app\models\MeetingParticipants;
use app\models\Meetings;
use app\models\Minutes;
use app\models\Resolutions;
use Yii;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class MeetingsController extends CompanyBaseController  // ← Extend CompanyBaseController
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
                        'actions' => ['index', 'view', 'load-tab'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('meeting.view') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('meeting.create') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('meeting.update') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('meeting.delete') || Yii::$app->user->identity->isSuperAdmin();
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
     * Lists all Meetings for the current company.
     * Super admin sees all meetings across all companies.
     * Regular users only see meetings from their company.
     */
    public function actionIndex()
    {
        // Use the company-filtered query from CompanyBaseController
        $query = $this->getCompanyQuery(\app\models\Meetings::class)
            ->orderBy(['start_time' => SORT_DESC]);
    
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);
    
        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }
    

    /**
     * Displays a single meeting.
     * Users can only view meetings from their company.
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to view this meeting
        $this->checkCompanyAccess($model->company_id);

        return $this->render('view', [
            'model' => $model,
            'participants' => $model->participants,
            'agendaItems' => $model->agendaItems,
            'minutes' => $model->minutes,
            'resolutions' => $model->resolutions,
            'actionItems' => $model->actionItems
        ]);
    }

    /**
     * Creates a new Meeting for the current company.
     * Automatically sets company_id for regular users.
     */
    public function actionCreate()
    {
        $model = new Meetings();

        // Auto-set company_id for regular users
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $companyId = Yii::$app->session->get('company_id');
            if ($companyId) {
                $model->company_id = $companyId;
            }
        }

        if ($model->load(Yii::$app->request->post())) {
            // Ensure company_id is set for regular users on form submission
            if (!Yii::$app->user->identity->isSuperAdmin() && empty($model->company_id)) {
                $companyId = Yii::$app->session->get('company_id');
                if ($companyId) {
                    $model->company_id = $companyId;
                }
            }

            $model->created_by = Yii::$app->user->id;
            $model->updated_by = Yii::$app->user->id;
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Meeting created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to create meeting. Please check your input.');
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Meeting.
     * Users can only update meetings from their company.
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to update this meeting
        $this->checkCompanyAccess($model->company_id);

        if ($model->load(Yii::$app->request->post())) {
            $model->updated_by = Yii::$app->user->id;
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Meeting updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update meeting.');
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Meeting.
     * Users can only delete meetings from their company.
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to delete this meeting
        $this->checkCompanyAccess($model->company_id);

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Meeting deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete meeting.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Loads tab content for meeting details.
     * Users can only access tabs for meetings from their company.
     */
    public function actionLoadTab($tab, $meeting_id)
    {
        // Find the meeting using company-filtered query
        $meeting = $this->findModel($meeting_id);
        
        // Check if user has access to this meeting
        $this->checkCompanyAccess($meeting->company_id);

        switch ($tab) {
            case 'details':
                // Details tab
                return $this->renderPartial('_details', [
                    'meeting' => $meeting
                ]);

            case 'participants':
                // Participants tab - use company-filtered query
                $participants = $this->getCompanyQuery(MeetingParticipants::class)
                                   ->andWhere(['meeting_id' => $meeting->id])
                                   ->all();
                return $this->renderPartial('_participants', [
                    'meeting' => $meeting,
                    'participants' => $participants
                ]);

            case 'agenda':
                // Agenda tab - use company-filtered query
                $agendaItems = $this->getCompanyQuery(AgendaItems::class)
                                  ->andWhere(['meeting_id' => $meeting->id])
                                  ->all();
                return $this->renderPartial('_agenda', [
                    'meeting' => $meeting,
                    'agendaItems' => $agendaItems
                ]);

            case 'minutes':
                // Minutes tab - use company-filtered query
                $minutes = $this->getCompanyQuery(Minutes::class)
                              ->andWhere(['meeting_id' => $meeting->id])
                              ->all();
                return $this->renderPartial('_minutes', [
                    'meeting' => $meeting,
                    'minutes' => $minutes
                ]);

            case 'resolutions':
                // Resolutions tab - use company-filtered query
                $resolutions = $this->getCompanyQuery(Resolutions::class)
                                  ->andWhere(['meeting_id' => $meeting->id])
                                  ->all();
                return $this->renderPartial('_resolutions', [
                    'meeting' => $meeting,
                    'resolutions' => $resolutions
                ]);

            case 'actions':
                // Action items tab - use company-filtered query
                $actions = $this->getCompanyQuery(ActionItems::class)
                              ->andWhere(['meeting_id' => $meeting->id])
                              ->all();
                return $this->renderPartial('_actions', [
                    'meeting' => $meeting,
                    'actions' => $actions
                ]);

            default:
                throw new \yii\web\BadRequestHttpException('Invalid tab requested.');
        }
    }

    /**
     * Finds the Meetings model based on its primary key value.
     * Regular users can only find meetings from their company.
     * 
     * @param int $id
     * @return Meetings the loaded model
     * @throws NotFoundHttpException if the model cannot be found or user doesn't have access
     */
    protected function findModel($id)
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