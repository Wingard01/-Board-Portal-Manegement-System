<?php

namespace app\controllers;

use Yii;
use app\models\Committees;
use app\models\Company;
use app\models\Departments;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;

class CommitteesController extends CompanyBaseController
{
    /**
     * Access control rules
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Logged-in users only
                    ],
                ],
            ],
        ];
    }

    /**
     * List all committees
     */
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        if ($user === null) {
            return $this->redirect(['site/login']);
        }

        $query = Committees::find()->with(['company', 'department', 'createdBy']);

        // Restrict data for non-superadmins (role_id ≠ 1)
        if ($user->role_id != 1) {
            $query->where(['committees.company_id' => $user->company_id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * View a single committee
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $this->render('view', ['model' => $model]);
    }

    /**
     * Create a new committee
     */
public function actionCreate()
{
    $model = new Committees();
    $user = Yii::$app->user->identity;

    // Set company_id automatically for non-superadmins
    if ($user->role_id != 1) {
        $model->company_id = $user->company_id;
    }

    // Determine company_id to pass to view
    $company_id = $model->company_id ?? Yii::$app->session->get('company_id');

    // Company name for display
    $companyName = $user->company ? $user->company->name : 'Unknown Company';

    // Departments for dropdown (filtered by company if not superadmin)
    $departmentsQuery = Departments::find();
    if ($user->role_id != 1) {
        $departmentsQuery->where(['company_id' => $user->company_id]);
    }
    $departments = \yii\helpers\ArrayHelper::map($departmentsQuery->all(), 'id', 'name');

    if ($model->load(Yii::$app->request->post())) {
        // Ensure company_id is set for non-superadmins
        if ($user->role_id != 1) {
            $model->company_id = $user->company_id;
        }
        
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Committee created successfully.');
            return $this->redirect(['index']);
        } else {
            Yii::$app->session->setFlash('error', 'Failed to create committee. Please check your input.');
        }
    }

    return $this->render('create', [
        'model' => $model,
        'companyName' => $companyName,
        'departments' => $departments,
        'isSuperAdmin' => ($user->role_id == 1),
        'company_id' => $company_id, // ✅ Correct variable name
    ]);
}

    /**
     * Update an existing committee
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        // Company name
        $company = Company::findOne($model->company_id);
        $companyName = $company ? $company->name : 'Unknown Company';

        // Departments belonging to this company
        $departments = ArrayHelper::map(
            Departments::find()->where(['company_id' => $model->company_id])->all(),
            'id',
            'name'
        );

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Committee updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'companyName' => $companyName,
            'departments' => $departments,
        ]);
    }

    /**
     * Delete a committee
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Committee deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete committee.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Find committee model by ID
     */
    protected function findModel($id)
    {
        if (($model = Committees::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested committee does not exist.');
    }
}
