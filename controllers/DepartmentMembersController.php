<?php

namespace app\controllers;

use Yii;
use app\models\DepartmentMembers;
use app\models\Departments;
use app\models\Users;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\AuthItem;

class DepartmentMembersController extends Controller
{
    public function actionAddMember()
{
    $model = new DepartmentMembers();

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        // Assign role to the user
        if ($model->role) {
            Yii::$app->authManager->revokeAll($model->user_id); // Remove old roles
            $role = Yii::$app->authManager->getRole($model->role);
            if ($role) {
                Yii::$app->authManager->assign($role, $model->user_id);
            }
        }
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

        $roles = AuthItem::find()
        ->where(['type' => 1])
        ->select(['name', 'name'])
        ->indexBy('name')->column();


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
            ->with(['department', 'user']),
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
        // Update role
        if ($model->role) {
            Yii::$app->authManager->revokeAll($model->user_id);
            $role = Yii::$app->authManager->getRole($model->role);
            if ($role) {
                Yii::$app->authManager->assign($role, $model->user_id);
            }
        }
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
