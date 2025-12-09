<?php

namespace app\controllers;

use Yii;
use app\models\ExecutiveManagement;
use app\models\ExecutiveManagementSearch;
use app\models\User;
use app\models\Board;
use app\models\Department;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\Json;

class ExecutiveManagementController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'org-chart', 'reporting-chain'],
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['admin', 'board_member'],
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

    public function actionIndex()
    {
        $searchModel = new ExecutiveManagementSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Get organizational chart data
        $orgChart = $this->buildOrgChart(Yii::$app->user->identity->company_id);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'orgChart' => $orgChart,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        // Get additional data
        $functionalCommittee = $model->getFunctionalCommittee();
        $subordinates = $model->getAllSubordinates();
        $reportingChain = $model->getReportingChain();

        return $this->render('view', [
            'model' => $model,
            'functionalCommittee' => $functionalCommittee,
            'subordinates' => $subordinates,
            'reportingChain' => $reportingChain,
        ]);
    }

    public function actionCreate()
    {
        $model = new ExecutiveManagement();
        $model->company_id = Yii::$app->user->identity->company_id;
        $model->is_active = true;

        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            
            try {
                // Deactivate any existing executive role for this user
                ExecutiveManagement::updateAll(
                    ['is_active' => false],
                    ['user_id' => $model->user_id, 'company_id' => $model->company_id]
                );

                if ($model->save()) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Executive appointed successfully.');
                    return $this->redirect(['view', 'id' => $model->id]);
                } else {
                    $transaction->rollBack();
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed to appoint executive: ' . $e->getMessage());
            }
        }

        return $this->render('create', [
            'model' => $model,
            'users' => $this->getAvailableUsers(),
            'executives' => $this->getActiveExecutives(),
            'boards' => $this->getActiveBoards(),
            'departments' => $this->getActiveDepartments(),
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            
            try {
                if ($model->save()) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Executive updated successfully.');
                    return $this->redirect(['view', 'id' => $model->id]);
                } else {
                    $transaction->rollBack();
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed to update executive: ' . $e->getMessage());
            }
        }

        return $this->render('update', [
            'model' => $model,
            'executives' => $this->getActiveExecutives($model->id),
            'boards' => $this->getActiveBoards(),
            'departments' => $this->getActiveDepartments(),
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // Check if has direct reports
        if ($model->getDirectReportsCount() > 0) {
            Yii::$app->session->setFlash('error', 'Cannot delete executive with active direct reports.');
            return $this->redirect(['index']);
        }

        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Soft delete - just mark as inactive
            $model->is_active = false;
            if ($model->save(false)) {
                $transaction->commit();
                Yii::$app->session->setFlash('success', 'Executive removed successfully.');
            } else {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed to remove executive.');
            }
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', 'Failed to remove executive: ' . $e->getMessage());
        }

        return $this->redirect(['index']);
    }

    public function actionOrgChart()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $companyId = Yii::$app->user->identity->company_id;
        $chart = $this->buildOrgChart($companyId);

        return $chart;
    }

    public function actionReportingChain($id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $model = $this->findModel($id);
        
        return [
            'chain' => $model->getReportingChain(),
            'subordinates_count' => count($model->getAllSubordinates()),
        ];
    }

    // Helper methods
    protected function findModel($id)
    {
        if (($model = ExecutiveManagement::findOne($id)) !== null) {
            // Check if user can access this executive (same company)
            if ($model->company_id != Yii::$app->user->identity->company_id) {
                throw new NotFoundHttpException('The requested executive does not exist.');
            }
            return $model;
        }

        throw new NotFoundHttpException('The requested executive does not exist.');
    }

    protected function getAvailableUsers()
    {
        $companyId = Yii::$app->user->identity->company_id;
        
        return User::find()
            ->where(['company_id' => $companyId])
            ->andWhere([
                'NOT EXISTS',
                ExecutiveManagement::find()
                    ->select('1')
                    ->where(['user_id' => new \yii\db\Expression('user.id')])
                    ->andWhere(['is_active' => true])
            ])
            ->all();
    }

    protected function getActiveExecutives($excludeId = null)
    {
        $companyId = Yii::$app->user->identity->company_id;
        
        $query = ExecutiveManagement::find()
            ->forCompany($companyId)
            ->active()
            ->with('user');

        if ($excludeId) {
            $query->andWhere(['<>', 'id', $excludeId]);
        }

        return $query->all();
    }

    protected function getActiveBoards()
    {
        $companyId = Yii::$app->user->identity->company_id;
        
        return Board::find()
            ->where(['company_id' => $companyId, 'is_active' => true])
            ->all();
    }

    protected function getActiveDepartments()
    {
        $companyId = Yii::$app->user->identity->company_id;
        
        return Department::find()
            ->where(['company_id' => $companyId, 'is_active' => true])
            ->all();
    }

    protected function buildOrgChart($companyId)
    {
        $executives = ExecutiveManagement::find()
            ->forCompany($companyId)
            ->active()
            ->withRelations()
            ->all();

        if (empty($executives)) {
            return [];
        }

        // Find CEO (root node)
        $ceo = null;
        foreach ($executives as $exec) {
            if ($exec->position === ExecutiveManagement::POSITION_CEO) {
                $ceo = $exec;
                break;
            }
        }

        if (!$ceo) {
            // If no CEO, use the first executive with no supervisor
            foreach ($executives as $exec) {
                if (!$exec->reports_to_user_id) {
                    $ceo = $exec;
                    break;
                }
            }
        }

        if (!$ceo) {
            return [];
        }

        return $this->buildNode($ceo, $executives);
    }

    protected function buildNode($executive, $allExecs)
    {
        $node = [
            'id' => $executive->id,
            'user_id' => $executive->user_id,
            'name' => $executive->user ? $executive->user->name : 'Unknown',
            'position' => $executive->position,
            'position_label' => $executive->getPositionLabel(),
            'department' => $executive->department ? $executive->department->name : null,
            'appointment_date' => $executive->appointment_date,
            'children' => [],
        ];

        // Find direct reports
        foreach ($allExecs as $exec) {
            if ($exec->reports_to_user_id == $executive->user_id) {
                $node['children'][] = $this->buildNode($exec, $allExecs);
            }
        }

        return $node;
    }
}


// ============================================
// app/models/ExecutiveManagementSearch.php
// ============================================

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class ExecutiveManagementSearch extends ExecutiveManagement
{
    public $userName;
    public $departmentName;

    public function rules()
    {
        return [
            [['id', 'user_id', 'company_id', 'department_id'], 'integer'],
            [['position', 'appointment_date', 'term_end_date', 'userName', 'departmentName'], 'safe'],
            [['is_active'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ExecutiveManagement::find()
            ->joinWith(['user', 'department'])
            ->forCompany(\Yii::$app->user->identity->company_id)
            ->active();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['appointment_date' => SORT_DESC],
                'attributes' => [
                    'id',
                    'position',
                    'appointment_date',
                    'term_end_date',
                    'userName' => [
                        'asc' => ['user.name' => SORT_ASC],
                        'desc' => ['user.name' => SORT_DESC],
                    ],
                    'departmentName' => [
                        'asc' => ['department.name' => SORT_ASC],
                        'desc' => ['department.name' => SORT_DESC],
                    ],
                ],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Grid filtering
        $query->andFilterWhere([
            'executive_management.id' => $this->id,
            'executive_management.user_id' => $this->user_id,
            'executive_management.department_id' => $this->department_id,
            'executive_management.is_active' => $this->is_active,
        ]);

        $query->andFilterWhere(['like', 'executive_management.position', $this->position])
            ->andFilterWhere(['like', 'user.name', $this->userName])
            ->andFilterWhere(['like', 'department.name', $this->departmentName])
            ->andFilterWhere(['>=', 'executive_management.appointment_date', $this->appointment_date])
            ->andFilterWhere(['<=', 'executive_management.term_end_date', $this->term_end_date]);

        return $dataProvider;
    }
}