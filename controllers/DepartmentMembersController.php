<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\Html;

use app\models\DepartmentMembers;
use app\models\Departments;
use app\models\Users;
use app\models\AuthItem;

class DepartmentMembersController extends CompanyBaseController
{
    /**
     * Behaviors
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['add-member', 'all-members', 'update-member'],
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['add-member', 'all-members', 'update-member'],
                        'roles' => ['department-members.create'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['add-member', 'all-members', 'update-member'],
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
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    /**
     * Add a member to a department
     */
    public function actionAddMember($department_id = null)
    {
        $model = new DepartmentMembers();
        $user = Yii::$app->user->identity;

        // Auto-set company_id for non-superadmins
        if (!$user->isSuperAdmin()) {
            $model->company_id = $user->company_id;
        }

        // Set department_id if provided
        if ($department_id) {
            $model->department_id = $department_id;
        }

        if ($model->load(Yii::$app->request->post())) {
            if (empty($model->company_id)) {
                $model->company_id = $user->company_id;
            }

            if ($model->save()) {
                // Assign role if selected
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

        // Get departments and users based on user type
        if ($user->isSuperAdmin()) {
            $departments = Departments::find()->select(['name', 'id'])->indexBy('id')->column();
            $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
        } else {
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

    /**
     * Fetch users for a department (AJAX)
     */
    public function actionGetUsers($id)
    {
        $department = Departments::findOne($id);
        if ($department && !Yii::$app->user->identity->isSuperAdmin()) {
            $userCompanyId = Yii::$app->session->get('company_id');
            if ($department->company_id != $userCompanyId) {
                throw new NotFoundHttpException('The requested department does not exist.');
            }
        }

        $users = $department ? Users::find()
            ->where(['company_id' => $department->company_id, 'status' => 1])
            ->all() : [];

        $options = '<option value="">Select a User</option>';
        foreach ($users as $user) {
            $options .= "<option value='{$user->id}'>" . Html::encode($user->username) . "</option>";
        }

        return $options;
    }

    /**
     * List all department members
     */
    public function actionAllMembers($company_id = null)
    {
        $query = DepartmentMembers::find()->joinWith(['department', 'user']);

        if ($company_id) {
            $query->andWhere(['departments.company_id' => $company_id]);
        }

        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('all-members', [
            'dataProvider' => $dataProvider,
            'company_id' => $company_id,
        ]);
    }

    /**
     * Update a department member
     */
    public function actionUpdateMember($id)
    {
        $model = $this->findModel($id);
        $this->checkDepartmentMemberAccess($model);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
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

        return $this->render('update-member', ['model' => $model]);
    }

    /**
     * Delete a department member
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->checkDepartmentMemberAccess($model);

        $model->delete();
        Yii::$app->session->setFlash('success', 'Member deleted successfully.');
        return $this->redirect(['all-members']);
    }

    /**
     * Find a department member by ID
     */
    protected function findModel($id)
    {
        $model = DepartmentMembers::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('The requested department member does not exist.');
        }

        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $this->checkDepartmentMemberAccess($model);
        }

        return $model;
    }

    /**
     * Check access for regular users
     */
    protected function checkDepartmentMemberAccess($departmentMember)
    {
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $userCompanyId = Yii::$app->session->get('company_id');
            if ($departmentMember->department->company_id != $userCompanyId) {
                throw new NotFoundHttpException('The requested department member does not exist.');
            }
        }
    }
    public function getUser()
{
    return $this->hasOne(Users::class, ['id' => 'user_id']);
}

public function getDepartment()
{
    return $this->hasOne(Departments::class, ['id' => 'department_id']);
}

}
