<?php

namespace app\controllers;

use Yii;
use app\models\Departments;
use app\models\Users;
use app\models\Company;
use app\models\Committees;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;

class DepartmentsController extends CompanyBaseController
{
    public function actionAllDepartments()
    {
        $query = $this->getCompanyQuery(Departments::class)
            ->with(['departmentHead', 'parentDepartment', 'oversightCommittee'])
            ->orderBy(['id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
        ]);

        return $this->render('all-departments', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionAddDepartment()
    {
        $model = new Departments();

        // Set company for regular users
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $model->company_id = Yii::$app->session->get('company_id');
        }

        // Prepare dropdown data
        $users = $this->getUsersForCompany($model->company_id);
        $companies = $this->getCompanies();
        $departments = $this->getDepartmentsForCompany($model->company_id);
        $committees = $this->getCommitteesForCompany($model->company_id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Department created successfully.');
            return $this->redirect(['all-departments']);
        }

        return $this->render('add-department', [
            'model' => $model,
            'users' => $users,
            'companies' => $companies,
            'departments' => $departments,
            'committees' => $committees,
        ]);
    }

    public function actionUpdateDepartment($id)
    {
        $model = $this->findModel($id);

        // Prepare dropdown data
        $users = $this->getUsersForCompany($model->company_id);
        $departments = $this->getDepartmentsForCompany($model->company_id, $id);
        $committees = $this->getCommitteesForCompany($model->company_id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Department updated successfully.');
            return $this->redirect(['all-departments']);
        }

        return $this->render('update-department', [
            'model' => $model,
            'users' => $users,
            'departments' => $departments,
            'committees' => $committees,
        ]);
    }

    public function actionDeleteDepartment($id)
    {
        $model = $this->findModel($id);
        
        // Check if department has sub-departments
        if ($model->getSubDepartments()->count() > 0) {
            Yii::$app->session->setFlash('error', 'Cannot delete department with sub-departments.');
            return $this->redirect(['all-departments']);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Department deleted successfully.');
        return $this->redirect(['all-departments']);
    }

    public function actionViewDepartment($id)
    {
        $model = $this->findModel($id);
        
        return $this->render('view-department', [
            'model' => $model,
        ]);
    }

    protected function findModel($id)
    {
        $model = Departments::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Department not found.');
        }
        return $model;
    }

    protected function getUsersForCompany($company_id)
    {
        if (!$company_id) {
            return [];
        }

        return ArrayHelper::map(
            Users::find()
                ->where(['company_id' => $company_id])
                ->orderBy(['username' => SORT_ASC])
                ->all(),
            'id',
            'username'
        );
    }

    protected function getCompanies()
    {
        if (Yii::$app->user->identity->isSuperAdmin()) {
            return ArrayHelper::map(Company::find()->all(), 'id', 'name');
        }
        return [];
    }

    protected function getDepartmentsForCompany($company_id, $excludeId = null)
    {
        if (!$company_id) {
            return [];
        }

        $query = Departments::find()
            ->where(['company_id' => $company_id, 'status' => Departments::STATUS_ACTIVE]);

        if ($excludeId) {
            $query->andWhere(['!=', 'id', $excludeId]);
        }

        return ArrayHelper::map(
            $query->orderBy(['name' => SORT_ASC])->all(),
            'id',
            'name'
        );
    }

    protected function getCommitteesForCompany($company_id)
    {
        if (!$company_id) {
            return [];
        }

        // Assuming you have a Committees model
        return ArrayHelper::map(
            Committees::find()
                ->where(['company_id' => $company_id])
                ->orderBy(['name' => SORT_ASC])
                ->all(),
            'id',
            'name'
        );
    }

    /**
     * AJAX action to get users based on company
     */
    public function actionGetCompanyUsers($company_id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $users = Users::find()
            ->where(['company_id' => $company_id])
            ->select(['id', 'username as name'])
            ->asArray()
            ->all();

        return $users;
    }

    /**
     * AJAX action to get departments based on company
     */
    public function actionGetCompanyDepartments($company_id, $exclude_id = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $query = Departments::find()
            ->where(['company_id' => $company_id, 'status' => Departments::STATUS_ACTIVE]);

        if ($exclude_id) {
            $query->andWhere(['!=', 'id', $exclude_id]);
        }

        $departments = $query->select(['id', 'name'])->asArray()->all();

        return $departments;
    }

    /**
     * AJAX action to get committees based on company
     */
    public function actionGetCompanyCommittees($company_id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $committees = Committees::find()
            ->where(['company_id' => $company_id])
            ->select(['id', 'name'])
            ->asArray()
            ->all();

        return $committees;
    }
}