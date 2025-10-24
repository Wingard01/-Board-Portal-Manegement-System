<?php

namespace app\controllers;

use Yii;
use app\models\Committees;
use app\models\CommitteeMembers;
use app\models\Companies;
use app\models\Company;
use app\models\Departments;
use app\models\Users;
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

    // Check if user is logged in
    if ($user === null) {
        return $this->redirect(['site/login']);
    }

    // Super Admin can view all committees
    if ($user->role_id == 1) {
        $committees = Committees::find()->all();
    } else {
        // Regular users only see committees from their company
        $committees = Committees::find()
            ->where(['company_id' => $user->company_id])
            ->all();
    }

    return $this->render('index', [
        'committees' => $committees,
    ]);
}


    /**
     * Add a new committee
     */
  public function actionAdd()
{
    $model = new \app\models\Committees();

    // Get logged-in user
    $user = Yii::$app->user->identity;

    // Automatically set company_id
    $model->company_id = $user->company_id;

    // Fetch company name for display
    $company = \app\models\Company::findOne($user->company_id);
    $companyName = $company ? $company->name : 'Unknown Company';

    // Only departments belonging to this company
    $departments = \yii\helpers\ArrayHelper::map(
        \app\models\Departments::find()->where(['company_id' => $user->company_id])->all(),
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

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        $companies = Company::find()->select(['name', 'id'])->indexBy('id')->column();
        $departments = Departments::find()->select(['name', 'id'])->indexBy('id')->column();

        return $this->render('edit', [
            'model' => $model,
            'companies' => $companies,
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

    // Only superadmin can create committees for any company
    if (!Yii::$app->user->identity->isSuperAdmin()) {
        $model->company_id = Yii::$app->session->get('company_id');
    }

    // Fetch all companies (for super admin only)
    $companies = [];
    if (Yii::$app->user->identity->isSuperAdmin()) {
        $companies = \yii\helpers\ArrayHelper::map(
            \app\models\Company::find()->orderBy(['name' => SORT_ASC])->all(),
            'company_id',
            'name'
        );
    } else {
        // Non-super admins only see their own company
        $companies = \yii\helpers\ArrayHelper::map(
            \app\models\Company::find()->where(['company_id' => Yii::$app->session->get('company_id')])->all(),
            'company_id',
            'name'
        );
    }

    // Departments — optionally filter based on company
    $departments = \yii\helpers\ArrayHelper::map(
        \app\models\Departments::find()->orderBy(['name' => SORT_ASC])->all(),
        'id',
        'name'
    );

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Committee created successfully.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    return $this->render('create', [
        'model' => $model,
        'companies' => $companies,
        'departments' => $departments,
    ]);
}

}
