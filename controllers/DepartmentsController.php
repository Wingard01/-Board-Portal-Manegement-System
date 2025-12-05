<?php

namespace app\controllers;

use Yii;
use app\models\Departments;
use app\models\Users;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class DepartmentsController extends CompanyBaseController
{
    public function actionAllDepartments()
    {
        $query = $this->getCompanyQuery(Departments::class)->orderBy(['id' => SORT_DESC]);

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
        $model->created_by = Yii::$app->user->id;
        $model->updated_by = Yii::$app->user->id;
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');

        // Set company for regular users
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $model->company_id = Yii::$app->session->get('company_id');
        }

        // Users dropdown for department head
        $usersQuery = Users::find();
        if ($model->company_id) {
            $usersQuery->where(['company_id' => $model->company_id]);
        }
        $users = \yii\helpers\ArrayHelper::map($usersQuery->all(), 'id', 'username');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Department created successfully.');
            return $this->redirect(['all-departments']);
        }

        return $this->render('add-department', [
            'model' => $model,
            'users' => $users,
            'companies' => \yii\helpers\ArrayHelper::map(\app\models\Company::find()->all(), 'id', 'name'),
        ]);
    }

    public function actionUpdateDepartment($id)
    {
        $model = $this->findModel($id);
        $model->updated_by = Yii::$app->user->id;
        $model->updated_at = date('Y-m-d H:i:s');

        $usersQuery = Users::find()->where(['company_id' => $model->company_id]);
        $users = \yii\helpers\ArrayHelper::map($usersQuery->all(), 'id', 'username');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Department updated successfully.');
            return $this->redirect(['all-departments']);
        }

        return $this->render('update-department', [
            'model' => $model,
            'users' => $users,
        ]);
    }

    public function actionDeleteDepartment($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        Yii::$app->session->setFlash('success', 'Department deleted successfully.');
        return $this->redirect(['all-departments']);
    }

    protected function findModel($id)
    {
        $model = Departments::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Department not found.');
        }
        return $model;
    } 

       public function actionGetCompanyUsers($company_id)
       {
    \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
    $users = \app\models\User::find()
        ->where(['company_id' => $company_id])
        ->select(['id', 'CONCAT(first_name, " ", last_name) AS name'])
        ->indexBy('id')
        ->column();
    
    return $users;
       }

}
