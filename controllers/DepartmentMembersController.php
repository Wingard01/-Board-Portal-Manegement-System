<?php

namespace app\controllers;

use Yii;
use app\models\DepartmentMembers;
use app\models\Departments;
use app\models\Users;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\AuthItem;
use yii\helpers\Html;
use yii\filters\AccessControl;

class DepartmentMembersController extends CompanyBaseController  // ← Extended from CompanyBaseController
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['add-member',  'all-members', 'update-member'],
                        'roles' => ['@'], // Any authenticated user
                    ],
                    [
                        'allow' => true,
                        'actions' => ['add-member','all-members', 'update-member'],
                        'roles' => ['department-members.create'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['add-member','all-members', 'update-member'],
                        'roles' => ['department-members.update'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete'],
                        'roles' => ['department-members.delete'],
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

 public function actionAddMember()
{
    $model = new DepartmentMembers();
    $user = Yii::$app->user->identity;

    // Automatically set company_id for non-superadmins
    if (!$user->isSuperAdmin()) {
        $model->company_id = $user->company_id;
    }

    if ($model->load(Yii::$app->request->post())) {
        // Ensure company_id is set
        if (empty($model->company_id)) {
            $model->company_id = $user->company_id;
        }

        if ($model->save()) {
            // Assign role to the user
            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }

            Yii::$app->session->setFlash('success', 'Department member added successfully.');
            return $this->redirect(['all-members']);
        } else {
            Yii::$app->session->setFlash('error', 'Failed to save member. Please check the form inputs.');
        }
    }

    // SuperAdmin can see all departments and users
    if ($user->isSuperAdmin()) {
        $departments = Departments::find()->select(['name', 'id'])->indexBy('id')->column();
        $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
    } else {
        // Regular users: show only departments and users from their company
        $departments = Departments::find()
            ->where(['company_id' => $user->company_id])
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        $users = Users::find()
            ->where(['company_id' => $user->company_id])
            ->select(['username', 'id'])
            ->indexBy('id')
            ->column();
    }

    $roles = AuthItem::find()
        ->where(['type' => 1])
        ->select(['name', 'name'])
        ->indexBy('name')
        ->column();

    return $this->render('add-member', [
        'model' => $model,
        'departments' => $departments,
        'users' => $users,
        'roles' => $roles,
    ]);
}

public function actionGetUsers($id)
{
    $department = Departments::findOne($id);
    
    // Check if user has access to this department
    if ($department && !Yii::$app->user->identity->isSuperAdmin()) {
        $userCompanyId = Yii::$app->session->get('company_id');
        if ($department->company_id != $userCompanyId) {
            throw new NotFoundHttpException('The requested department does not exist.');
        }
    }
    
    // Get users from the same company as the department
    $users = $department ? Users::find()
        ->where(['company_id' => $department->company_id])
        ->andWhere(['status' => 1]) // Only active users
        ->all() : [];
    
    $options = '<option value="">Select a User</option>';
    foreach ($users as $user) {
        $options .= "<option value='{$user->id}'>" . Html::encode($user->username) . "</option>";
    }
    
    return $options;
}

    public function actionAllMembers($company_id = null)
{
    $query = DepartmentMembers::find()->joinWith(['department', 'user']);

    // Filter by company if provided
    if ($company_id) {
        $query->andWhere(['departments.company_id' => $company_id]);
    }

    $dataProvider = new \yii\data\ActiveDataProvider([
        'query' => $query,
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
        'company_id' => $company_id,
    ]);
}


    // Update a department member
    public function actionUpdateMember($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to this department member's company
        $this->checkDepartmentMemberAccess($model);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Update role
            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }
            Yii::$app->session->setFlash('success', 'Member updated successfully.');
            return $this->redirect(['all-members']);
        }

        return $this->render('update-member', [
            'model' => $model,     
        ]);
    }

    // Delete a department member
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to this department member's company
        $this->checkDepartmentMemberAccess($model);
        
        $model->delete();
        Yii::$app->session->setFlash('success', 'Member deleted successfully.');
        return $this->redirect(['all-members']);
    }

    protected function findModel($id)
    {
        $model = DepartmentMembers::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('The requested department member does not exist.');
        }
        
        // For regular users, ensure they can only access members from their company
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $this->checkDepartmentMemberAccess($model);
        }
        
        return $model;
    }
    
    protected function checkDepartmentMemberAccess($departmentMember)
    {
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $userCompanyId = Yii::$app->session->get('company_id');
            if ($departmentMember->department->company_id != $userCompanyId) {
                throw new NotFoundHttpException('The requested department member does not exist.');
            }
        }
    }


}