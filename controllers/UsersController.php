<?php
namespace app\controllers;

use Yii;
use app\models\Users;
use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class UsersController extends Controller
{
    // Only logged-in users can access (especially superadmin)
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['superadmin', 'admin'], // only superadmin can access user management
                    ],
                ],
            ],
        ];
    }

    public function actionAddUser()
    {
        $model = new Users();
        $auth = Yii::$app->authManager;
        $roles = $auth->getRoles(); // All roles
    
        // 🔹 Role filtering logic
        if (Yii::$app->user->can('admin') && !Yii::$app->user->can('superadmin')) {
            // Company Admins should NOT see or assign 'superadmin' or 'admin'
            foreach ($roles as $key => $role) {
                if (in_array($role->name, ['superadmin', 'admin'])) {
                    unset($roles[$key]);
                }
            }
        }
    
        // 🔹 Load form data
        if ($model->load(Yii::$app->request->post())) {
            // Hash password
            if (!empty($model->password_hash)) {
                $model->password_hash = Yii::$app->security->generatePasswordHash($model->password_hash);
            }
    
            // Company assignment
            if (Yii::$app->user->can('admin') && !Yii::$app->user->can('superadmin')) {
                // Company Admin → Auto-set their own company
                $model->company_id = Yii::$app->user->identity->company_id;
            }
    
            $model->created_at = date('Y-m-d H:i:s');
    
            if ($model->save(false)) {
                // Assign role
                $selectedRole = Yii::$app->request->post('role');
                if (!empty($selectedRole)) {
                    $role = $auth->getRole($selectedRole);
                    if ($role) {
                        $auth->assign($role, $model->id);
                    }
                }
    
                Yii::$app->session->setFlash('success', 'User created successfully.');
                return $this->redirect(['view']);
            }
        }
    
        return $this->render('add-user', [
            'model' => $model,
            'roles' => $roles,
        ]);
    }
    
    public function actionView()
    {
        $query = Users::find();
        $auth = Yii::$app->authManager;
        $currentUser = Yii::$app->user->identity;
    
        // 🔹 Restrict company admin (ca)
        if (Yii::$app->user->can('ca') && !Yii::$app->user->can('admin')) {
            // 1️⃣ Only users from the same company
            $query->andWhere(['company_id' => $currentUser->company_id]);
    
            // 2️⃣ Exclude users with restricted roles (ga, superadmin)
            $restrictedUserIds = [];
    
            // Fetch all users who have ga or superadmin roles
            $restrictedRoles = ['admin', 'superadmin'];
            foreach ($restrictedRoles as $r) {
                $roleUsers = $auth->getUserIdsByRole($r);
                $restrictedUserIds = array_merge($restrictedUserIds, $roleUsers);
            }
    
            if (!empty($restrictedUserIds)) {
                $query->andWhere(['not in', 'id', $restrictedUserIds]);
            }
        }
    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);
    
        return $this->render('view', [
            'dataProvider' => $dataProvider,
        ]);
    }
    

    

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
    
        // 🔹 Company admins can only edit users in their company
        if (Yii::$app->user->can('admin') &&
            $model->company_id != Yii::$app->user->identity->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to edit this user.');
        }
    
        $auth = Yii::$app->authManager;
        $allRoles = $auth->getRoles();
    
        // 🔹 Filter out restricted roles
        if (!Yii::$app->user->can('superadmin')) {
            foreach ($allRoles as $key => $role) {
                if ($role->name === 'superadmin') {
                    unset($allRoles[$key]);
                }
            }
        }
    
        // ✅ Define company model for the view
        $modelCompany = $model->company_id ? \app\models\Company::findOne($model->company_id) : null;
    
        if ($model->load(Yii::$app->request->post())) {
            // 🔹 Password handling
            if (!empty($model->password)) {
                $model->password_hash = Yii::$app->security->generatePasswordHash($model->password);
            } else {
                $model->password_hash = $model->getOldAttribute('password_hash');
            }
    
            // 🔹 Only GA/superadmin can change company
            if (!Yii::$app->user->can('ga') && !Yii::$app->user->can('superadmin')) {
                $model->company_id = Yii::$app->user->identity->company_id;
            }
    
            if ($model->save(false)) {
                // 🔹 Handle role reassignment
                $newRoleName = Yii::$app->request->post('Users')['role'] ?? null;
                if ($newRoleName) {
                    $auth->revokeAll($model->id);
                    $newRole = $auth->getRole($newRoleName);
                    if ($newRole) {
                        $auth->assign($newRole, $model->id);
                    }
                }
    
                Yii::$app->session->setFlash('success', 'User updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
    
        return $this->render('update', [
            'model' => $model,
            'roles' => $allRoles,
            'modelCompany' => $modelCompany, // ✅ visible in the view
        ]);
    }
    
    

    protected function findModel($id)
    {
        if (($model = Users::findOne($id)) !== null) {
            return $model;
        }

        throw new \yii\web\NotFoundHttpException('The requested user does not exist.');
    }


    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        \app\models\MeetingParticipants::deleteAll(['user_id' => $id]);
        \app\models\Votes::deleteAll(['user_id' => $id]);
        \app\models\Departments::deleteAll(['created_by' => $id]);
    
        if ($model) {
            $model->delete();
            Yii::$app->session->setFlash('success', 'User deleted successfully!');
           
        } else {
            Yii::$app->session->setFlash('error', 'User not found!');
        }

        return $this->redirect(['view']); // redirect back to users list
    }

    public function actionAssignRole($id)
    {
        $auth = Yii::$app->authManager;
        $users = Users::findOne($id); // match variable name

        if (!$users) {
            throw new \yii\web\NotFoundHttpException("User not found.");
        }

        $roles = $auth->getRoles();
        $assignedRoles = $auth->getRolesByUser($id);

        if (Yii::$app->request->isPost) {
            $selectedRole = Yii::$app->request->post('role');

            // Clear old roles
            foreach ($assignedRoles as $oldRole) {
                $auth->revoke($oldRole, $id);
            }

            // Assign new role
            $newRole = $auth->getRole($selectedRole);
            if ($newRole) {
                $auth->assign($newRole, $id);
                Yii::$app->session->setFlash('success', "Role '$selectedRole' assigned to user successfully.");
            } else {
                Yii::$app->session->setFlash('error', "Invalid role selected.");
            }

            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('assign-role', [
            'users' => $users,       // match variable name
            'roles' => $roles,
            'assignedRoles' => $assignedRoles,
        ]);
    }

}
