<?php

namespace app\controllers;

use Yii;
use app\models\Committees;
use app\models\CommitteeMembers;
use app\models\Companies;
use app\models\Company;
use app\models\Departments;
use app\models\Users;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;


class CommitteesController extends Controller
{
    /**
     * List all committees
     */

    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
    
        if ($user === null) {
            return $this->redirect(['site/login']);
        }
    
        $query = Committees::find();
    
        // Restrict by company for non-superadmin
        if ($user->role_id != 1) {
            $query->where(['company_id' => $user->company_id]);
        }
    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ],
            ],
        ]);
    
        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }
    


    /**
     * Add a new committee
     */
  public function actionAdd()
{
    $model = new Committees();

    // Get logged-in user
    $user = Yii::$app->user->identity;

// Get company name for current user
$companyName = $user->company ? $user->company->name : '';

// Get departments for dropdown (example)
$departments = Departments::find()
    ->where(['company_id' => $user->company_id])
    ->select(['name', 'id'])
    ->indexBy('id')
    ->column();

    // Automatically set company_id
    $model->company_id = $user->company_id;

    // Fetch company name for display
    $company = Company::findOne($user->company_id);
    $companyName = $company ? $company->name : 'Unknown Company';

    // Only departments belonging to this company
    $departments = \yii\helpers\ArrayHelper::map(
        Departments::find()->where(['company_id' => $user->company_id])->all(),
        'id',
        'name'
    );

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Committee created successfully.');
        return $this->redirect(['index']);
    }

    return $this->render('add', [
        'model' => $model,
        'companyName' => $companyName,
        'departments' => $departments,

    ]);
}

    /**
     * Edit a committee
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;
    
        // Fetch company name for display (readonly)
        $company = Company::findOne($model->company_id);
        $companyName = $company ? $company->name : 'Unknown Company';
    
        // Get departments belonging to the same company
        $departments = \yii\helpers\ArrayHelper::map(
            Departments::find()->where(['company_id' => $model->company_id])->all(),
            'id',
            'name'
        );
    
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Committee updated successfully.');
            return $this->redirect(['index']);
        }
    
        return $this->render('edit', [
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
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    /**
     * Helper to find a committee
     */
    protected function findModel($id)
    {
        if (($model = Committees::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Committee not found.');
    }

    public function actionCreate()
{
    $model = new Committees();

    $user = Yii::$app->user->identity;

// Get company name for current user
$companyName = $user->company ? $user->company->name : '';

// Get departments for dropdown (example)
$departments = Departments::find()
    ->where(['company_id' => $user->company_id])
    ->select(['name', 'id'])
    ->indexBy('id')
    ->column();

    // If not superadmin, restrict company
if(!$user->isSuperAdmin()){
        $model->company_id = $user->company_id;
        $company = Company::findOne($user->company_id);
        $companyName = $company ? $company->name : 'Unknown Company';
    } else {
        $companyName = null; // or you can skip showing company input for superadmin
    }

    // Departments — optionally filter based on company
    $departmentsQuery = Departments::find();
    if (!$user->isSuperAdmin()) {
        $departmentsQuery->where(['company_id' => $user->company_id]);
    }
    $departments = \yii\helpers\ArrayHelper::map($departmentsQuery->all(), 'id', 'name');

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Committee created successfully.');
        return $this->redirect(['index']);
    }

    return $this->render('create', [
        'model' => $model,
        'companyName' => $companyName,
        'departments' => $departments,
    ]);
}


}
