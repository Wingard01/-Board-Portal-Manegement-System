<?php

namespace app\controllers;

use Yii;
use app\models\DepartmentMembers;
use app\models\Departments;
use app\models\Users;
use app\models\Roles;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class DepartmentMembersController extends Controller
{
    public function actionAddMember()
{
    $model = new DepartmentMembers();

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Member added successfully.');
        return $this->redirect(['all-members']); // better redirect to list
    }

    $departments = Departments::find()
        ->select(['name', 'id'])
        ->indexBy('id')
        ->column();

        $users = Users::find()
        ->select(['username', 'id'])
        ->indexBy('id')
        ->column();
    

    $roles = Roles::find()
        ->select(['name', 'id'])
        ->indexBy('id')
        ->column();

    return $this->render('add-member', [
        'model' => $model,
        'departments' => $departments,
        'users' => $users,
        'roles' => $roles,
    ]);
}

public function actionAllMembers()
{
    $dataProvider = new ActiveDataProvider([
        'query' => DepartmentMembers::find()
            ->with(['department', 'user', 'role']),
        'pagination' => [
            'pageSize' => 10,
        ],
        'sort' => [
            'defaultOrder' => [
                'id' => SORT_DESC,
            ],
        ],
    ]);

    return $this->render('all-members', [
        'dataProvider' => $dataProvider,
    ]);
}

 // Update a department member
 public function actionUpdateMember($id)
 {
     $model = $this->findModel($id);

     if ($model->load(Yii::$app->request->post()) && $model->save()) {
         return $this->redirect( ['all-members']);
     }

     return $this->render('update-member', [
         'model' => $model,
     ]);
 }

 // Delete a department member
 public function actionDelete($id)
 {
     $this->findModel($id)->delete();
     return $this->redirect( ['all-members']);
 }

 protected function findModel($id)
{
    if (($model = DepartmentMembers::findOne($id)) !== null) {
        return $model;
    }

    throw new NotFoundHttpException('The requested department member does not exist.');
}
   
}
