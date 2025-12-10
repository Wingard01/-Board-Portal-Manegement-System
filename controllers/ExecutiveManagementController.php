<?php

namespace app\controllers;

use Yii;
use app\models\ExecutiveManagement;
use app\models\ExecutiveManagementSearch;
use app\models\Users;
use app\models\Boards;
use app\models\Departments;
use app\models\Company;
use app\models\Committees;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;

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
                        'actions' => ['index', 'view', 'org-chart', 'reporting-chain', 'create', 'update', 'delete', 'get-users', 'get-boards', 'get-departments'],
                        'roles' => ['@'],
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
        $user = Yii::$app->user->identity;
        
        // Filter by company for non-superadmin
        $params = Yii::$app->request->queryParams;
        if ($user->role !== 'superadmin') {
            $params['ExecutiveManagementSearch']['company_id'] = $user->company_id;
        }
        
        $dataProvider = $searchModel->search($params);

        // Get organizational chart data
        $companyId = $user->role === 'superadmin' 
            ? ($params['ExecutiveManagementSearch']['company_id'] ?? null)
            : $user->company_id;
            
        $orgChart = $companyId ? $this->buildOrgChart($companyId) : [];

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
        $user = Yii::$app->user->identity;
        
        // Set company_id based on user role
        if ($user->role === 'superadmin') {
            // Superadmin can select company
            $model->company_id = null;
        } else {
            // Others use their company
            $model->company_id = $user->company_id;
        }
        
        $model->is_active = true;

        // Get dropdown data
        $companyList = $this->getCompanyList($user);
        $usersList = $this->getUsersList($model->company_id);
        $executivesList = $this->getExecutivesList($model->company_id);
        $boardsList = $this->getBoardsList($model->company_id);
        $departmentsList = $this->getDepartmentsList($model->company_id);

        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            
            try {
                // Auto-assign company for non-superadmin
                if ($user->role !== 'superadmin') {
                    $model->company_id = $user->company_id;
                }
                
                // Validate company_id is set
                if (!$model->company_id) {
                    Yii::$app->session->setFlash('error', 'Please select a company.');
                    throw new \Exception('Company is required');
                }
                
                // Deactivate any existing active executive role for this user in this company
                ExecutiveManagement::updateAll(
                    ['is_active' => false],
                    [
                        'user_id' => $model->user_id, 
                        'company_id' => $model->company_id,
                        'is_active' => true
                    ]
                );

                if ($model->save()) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Executive appointed successfully.');
                    return $this->redirect(['view', 'id' => $model->id]);
                } else {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', 'Validation failed: ' . json_encode($model->errors));
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed to appoint executive: ' . $e->getMessage());
            }
        }

        return $this->render('create', [
            'model' => $model,
            'companyList' => $companyList,
            'usersList' => $usersList,
            'executivesList' => $executivesList,
            'boardsList' => $boardsList,
            'departmentsList' => $departmentsList,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        // Get dropdown data for this company
        $executivesList = $this->getExecutivesList($model->company_id, $id);
        $boardsList = $this->getBoardsList($model->company_id);
        $departmentsList = $this->getDepartmentsList($model->company_id);

        if ($model->load(Yii::$app->request->post())) {
            $transaction = Yii::$app->db->beginTransaction();
            
            try {
                if ($model->save()) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('success', 'Executive updated successfully.');
                    return $this->redirect(['view', 'id' => $model->id]);
                } else {
                    $transaction->rollBack();
                    Yii::$app->session->setFlash('error', 'Validation failed: ' . json_encode($model->errors));
                }
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Failed to update executive: ' . $e->getMessage());
            }
        }

        return $this->render('update', [
            'model' => $model,
            'executivesList' => $executivesList,
            'boardsList' => $boardsList,
            'departmentsList' => $departmentsList,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // Check if has direct reports
        if ($model->getDirectReportsCount() > 0) {
            Yii::$app->session->setFlash('error', 'Cannot delete executive with active direct reports. Please reassign them first.');
            return $this->redirect(['view', 'id' => $id]);
        }

        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            // Soft delete - mark as inactive
            $model->is_active = false;
            $model->term_end_date = date('Y-m-d');
            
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

    /**
     * AJAX: Get users by company
     */
    public function actionGetUsers($company_id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $users = $this->getUsersList($company_id);
        
        return [
            'users' => array_map(function($user) {
                $fullName = trim($user->first_name . ' ' . $user->last_name);
                $displayName = !empty($fullName) ? $fullName : $user->username;
                return [
                    'id' => $user->id,
                    'text' => $displayName . ' (' . $user->email . ')'
                ];
            }, $users)
        ];
    }

    /**
     * AJAX: Get boards by company
     */
    public function actionGetBoards($company_id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $boards = $this->getBoardsList($company_id);
        
        return [
            'boards' => array_map(function($board) {
                return [
                    'id' => $board->id,
                    'text' => $board->name
                ];
            }, $boards)
        ];
    }

    /**
     * AJAX: Get departments by company
     */
    public function actionGetDepartments($company_id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $departments = $this->getDepartmentsList($company_id);
        
        return [
            'departments' => array_map(function($dept) {
                return [
                    'id' => $dept->id,
                    'text' => $dept->name
                ];
            }, $departments)
        ];
    }

    public function actionOrgChart()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $companyId = Yii::$app->request->get('company_id') ?? Yii::$app->user->identity->company_id;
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

    // ========== HELPER METHODS ==========

    protected function findModel($id)
    {
        if (($model = ExecutiveManagement::findOne($id)) !== null) {
            $user = Yii::$app->user->identity;
            
            // Check access: superadmin can access all, others only their company
            if ($user->role !== 'superadmin' && $model->company_id != $user->company_id) {
                throw new NotFoundHttpException('The requested executive does not exist.');
            }
            
            return $model;
        }

        throw new NotFoundHttpException('The requested executive does not exist.');
    }

    /**
     * Get company list for superadmin
     */
    protected function getCompanyList($user)
    {
        if ($user->role === 'superadmin') {
            return ArrayHelper::map(
                Company::find()->orderBy(['name' => SORT_ASC])->all(),
                'id',
                'name'
            );
        }
        return [];
    }

    /**
     * Get available users for executive appointment
     * Only users from specified company who don't have active executive role
     */
    protected function getUsersList($companyId)
    {
        if (!$companyId) {
            return [];
        }
        
        return Users::find()
            ->where(['company_id' => $companyId])
            ->andWhere(['status' => 'active'])
            ->andWhere([
                'NOT IN',
                'id',
                ExecutiveManagement::find()
                    ->select('user_id')
                    ->where(['company_id' => $companyId, 'is_active' => true])
            ])
            ->orderBy(['first_name' => SORT_ASC, 'last_name' => SORT_ASC])
            ->all();
    }

    /**
     * Get active executives for "reports to" dropdown
     */
    protected function getExecutivesList($companyId, $excludeId = null)
    {
        if (!$companyId) {
            return [];
        }
        
        $query = ExecutiveManagement::find()
            ->where(['company_id' => $companyId, 'is_active' => true])
            ->with('user');

        if ($excludeId) {
            $query->andWhere(['!=', 'id', $excludeId]);
        }

        return $query->orderBy(['position' => SORT_ASC])->all();
    }

    /**
     * Get active boards for company
     */
    protected function getBoardsList($companyId)
    {
        if (!$companyId) {
            return [];
        }
        
        return Boards::find()
            ->where(['company_id' => $companyId])
            ->andWhere(['status' => 'active'])
            ->orderBy(['name' => SORT_ASC])
            ->all();
    }

    /**
     * Get active departments for company
     */
    protected function getDepartmentsList($companyId)
    {
        if (!$companyId) {
            return [];
        }
        
        return Departments::find()
            ->where(['company_id' => $companyId])
            ->andWhere(['status' => 'active'])
            ->orderBy(['name' => SORT_ASC])
            ->all();
    }

    /**
     * Build organizational chart
     */
    protected function buildOrgChart($companyId)
    {
        $executives = ExecutiveManagement::find()
            ->where(['company_id' => $companyId, 'is_active' => true])
            ->with(['user', 'departments'])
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

        // If no CEO, find top-level executive (no supervisor)
        if (!$ceo) {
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

    /**
     * Build node recursively
     */
    protected function buildNode($executive, $allExecs)
    {
        $userName = 'Unknown';
        if ($executive->user) {
            $fullName = trim($executive->user->first_name . ' ' . $executive->user->last_name);
            $userName = !empty($fullName) ? $fullName : $executive->user->username;
        }
        
        $node = [
            'id' => $executive->id,
            'user_id' => $executive->user_id,
            'name' => $userName,
            'position' => $executive->position,
            'position_label' => $executive->getPositionLabel(),
            'department' => $executive->departments ? $executive->departments->name : null,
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