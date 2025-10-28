<?php

namespace app\controllers;

use Yii;
use app\models\Departments;
use yii\data\ActiveDataProvider;
// Remove: use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class DepartmentsController extends CompanyBaseController  // ← Extend CompanyBaseController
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
                        'actions' => ['all-departments', 'view'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('department.view') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['add-department', 'create'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('department.create') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update-department', 'update'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('department.update') || Yii::$app->user->identity->isSuperAdmin();
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete-department', 'delete'],
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->can('department.delete') || Yii::$app->user->identity->isSuperAdmin();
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
                    'delete-department' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Departments for the current company.
     * Super admin sees all departments across all companies.
     * Regular users only see departments from their company.
     */
    public function actionAllDepartments()
    {
        // Use the company-filtered query from CompanyBaseController
        $query = $this->getCompanyQuery(Departments::class)
                     ->orderBy(['id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],
        ]);

        return $this->render('all-departments', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new Department for the current company.
     * Automatically sets company_id for regular users.
     */
  public function actionAddDepartment()
{
    $model = new Departments();

    // Set audit fields
    $model->created_by = Yii::$app->user->id ?? null;
    $model->updated_by = Yii::$app->user->id ?? null;
    $model->created_at = date('Y-m-d H:i:s');
    $model->updated_at = date('Y-m-d H:i:s');

    // Fetch companies for dropdown
    if (Yii::$app->user->identity->isSuperAdmin()) {
        $companies = \yii\helpers\ArrayHelper::map(\app\models\Company::find()->all(), 'id', 'name');
    } else {
        // Regular user: only their company
        $companyId = Yii::$app->session->get('company_id');
        $companies = $companyId ? \yii\helpers\ArrayHelper::map(
            \app\models\Company::find()->where(['id' => $companyId])->all(),
            'id',
            'name'
        ) : [];
        $model->company_id = $companyId; // Auto-set for regular user
    }

    // Fetch users for department head dropdown
    $usersQuery = \app\models\Users::find();
    if (!Yii::$app->user->identity->isSuperAdmin() && $model->company_id) {
        $usersQuery->where(['company_id' => $model->company_id]);
    }
    $users = \yii\helpers\ArrayHelper::map($usersQuery->all(), 'id', 'username');

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Department created successfully.');
        return $this->redirect(['all-departments']);
    }

    return $this->render('add-department', [
        'model' => $model,
        'companies' => $companies,
        'users' => $users,
    ]);
}


    /**
     * Alternative action name for RESTful conventions
     */
    public function actionCreate()
    {
        return $this->actionAddDepartment();
    }

    /**
     * Updates an existing Department.
     * Users can only update departments from their company.
     */
    public function actionUpdateDepartment($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to update this department
        $this->checkCompanyAccess($model->company_id);

        $model->updated_by = Yii::$app->user->id;
        $model->updated_at = date('Y-m-d H:i:s');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Department updated successfully!');
            return $this->redirect(['all-departments']);
        }

        return $this->render('update-department', [
            'model' => $model,
        ]);
    }

    /**
     * Alternative action name for RESTful conventions
     */
    public function actionUpdate($id)
    {
        return $this->actionUpdateDepartment($id);
    }

    /**
     * View a single department
     */
    public function actionView($company_id)
{
    $departments = Departments::find()->where(['company_id' => $company_id])->all();

    return $this->render('view', [
        'departments' => $departments,
        'company_id' => $company_id,
    ]);
}


    /**
     * Deletes an existing Department.
     * Users can only delete departments from their company.
     */
    public function actionDeleteDepartment($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to delete this department
        $this->checkCompanyAccess($model->company_id);

        // Option 1: Hard delete
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Department deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete department.');
        }

        // Option 2: Soft delete (uncomment if you have status field)
        // $model->status = 'Inactive';
        // if ($model->save(false)) {
        //     Yii::$app->session->setFlash('success', 'Department deactivated successfully.');
        // } else {
        //     Yii::$app->session->setFlash('error', 'Failed to deactivate department.');
        // }

        return $this->redirect(['all-departments']);
    }

    /**
     * Alternative action name for RESTful conventions
     */
    public function actionDelete($id)
    {
        return $this->actionDeleteDepartment($id);
    }

    /**
     * Finds the Departments model based on its primary key value.
     * Regular users can only find departments from their company.
     * 
     * @param int $id
     * @return Departments the loaded model
     * @throws NotFoundHttpException if the model cannot be found or user doesn't have access
     */
    protected function findModel($id)
    {
        // Use company-filtered query to ensure security
        $query = $this->getCompanyQuery(Departments::class);
        $model = $query->andWhere(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested department does not exist.');
        }

        return $model;
    }
}