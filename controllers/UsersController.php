<?php
namespace app\controllers;

use app\models\Company;
use Yii;
use app\models\Users;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class UsersController extends CompanyBaseController
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    // For Company Admin routes
                    [
                        'actions' => ['index', 'create','edit'],
                        'allow' => true,
                        'roles' => ['user.create'],
                    ],
                    // For Super Admin routes  
                    [
                        'actions' => ['all-users', 'add-user', 'assign-role'],
                        'allow' => true,
                        'roles' => ['superadmin'],
                    ],
                    // Common actions for both
                    [
                        'actions' => ['update', 'delete', 'view'],
                        'allow' => true,
                        'roles' => ['user.update', 'user.delete', 'user.view'],
                    ],
                ],
            ],
        ];
    }

    /**
     * ACTION FOR COMPANY ADMINS - Shows only their company users
     */
    public function actionIndex()
    {
        $currentUser = Yii::$app->user->identity;

        $query = Users::find();

        // SIMPLE AND DIRECT FILTERING - This should work
        if (!$currentUser->isSuperAdmin()) {
            // If user is NOT superadmin, filter by their company
            if ($currentUser->company_id) {
                $query->andWhere(['company_id' => $currentUser->company_id]);
            } else {
                // User has no company - show empty
                $query->andWhere('1=0');
            }
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'currentUser' => $currentUser,
        ]);
    }

    /**
     * ACTION FOR SUPER ADMINS - View all users across all companies (LIST VIEW)
     */
    public function actionAllUsers()
    {
        $query = Users::find();
        $currentUser = Yii::$app->user->identity;

        // Only superadmins should access this, but add safety filter
        if (!$currentUser->isSuperAdmin() && $currentUser->company_id) {
            $query->andWhere(['company_id' => $currentUser->company_id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('all-users', [
            'dataProvider' => $dataProvider,
        ]);
    }


    public function actionViewSingle($id)
    {
        $model = $this->findModel($id);
        $currentUser = Yii::$app->user->identity;

        // Security check: Company admins can only view users in their company
        if (!$currentUser->isSuperAdmin() && $model->company_id != $currentUser->company_id) {
            throw new \yii\web\ForbiddenHttpException('You can only view users in your company.');
        }

        return $this->render('view-single', [
            'model' => $model,
            'currentUser' => $currentUser,
        ]);
    }

    /**
     * ACTION FOR VIEWING SINGLE USER DETAILS
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $currentUser = Yii::$app->user->identity;

        // Security check: Company admins can only view users in their company
        if (!$currentUser->isSuperAdmin() && $model->company_id != $currentUser->company_id) {
            throw new \yii\web\ForbiddenHttpException('You can only view users in your company.');
        }

        return $this->render('view', [
            'model' => $model,
            'currentUser' => $currentUser,
        ]);
    }

    /**
     * ACTION FOR COMPANY ADMINS - Create users for their company only
     */
    public function actionCreate()
{
    $model = new Users(); // fresh user model
    $currentUser = Yii::$app->user->identity;

    // Only set company_id for non-superadmins
    if (!$currentUser->isSuperAdmin()) {
        $model->company_id = $currentUser->company_id;
    }

    // Get filtered roles for dropdown
    $roles = $this->getFilteredRoles();

    // Get company name
    $companyName = $currentUser->company->name ?? 'Your Company';

    if ($model->load(Yii::$app->request->post())) {

        // Ensure non-superadmins cannot change company
        if (!$currentUser->isSuperAdmin()) {
            $model->company_id = $currentUser->company_id;
        }

        // Save user (password will be hashed in beforeSave)
        if ($model->save()) {

            // Assign role
            if ($model->role_name) {
                $auth = Yii::$app->authManager;
                $role = $auth->getRole($model->role_name);
                if ($role) {
                    $auth->assign($role, $model->id);
                }
            }

            Yii::$app->session->setFlash('success', 'User created successfully.');
            return $this->redirect(['index']); // or wherever you want
        }
    }

    // Clear password fields so browser doesn’t autofill
    $model->password = '';
    $model->password_confirmation = '';

    return $this->render('create', [
        'model' => $model,
        'roles' => $roles,
        'currentUser' => $currentUser,
        'companyName' => $companyName,
    ]);
}

    /**
     * ACTION FOR SUPER ADMINS - Add users with company selection
     */
    public function actionAddUser()
    {
        $currentUser = Yii::$app->user->identity;

        if (!Yii::$app->user->can('superadmin')) {
            throw new \yii\web\ForbiddenHttpException('Only superadmins can access this page.');
        }

        $model = new Users();
        $auth = Yii::$app->authManager;
        $roles = $auth->getRoles(); // All roles for superadmin

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save(false)) {
                // Assign role
                $selectedRole = $model->role_name;
                if (!empty($selectedRole)) {
                    $role = $auth->getRole($selectedRole);
                    if ($role) {
                        $auth->assign($role, $model->id);
                    }
                }

                Yii::$app->session->setFlash('success', 'User created successfully.');
                return $this->redirect(['all-users']);
            }
        }

        return $this->render('add-user', [
            'model' => $model,
            'roles' => $roles,
            'currentUser' => $currentUser,
        ]);
    }

    public function actionUpdate($id)
{
    $model = $this->findModel($id);
    $currentUser = Yii::$app->user->identity;

    // RBAC roles
    $auth = Yii::$app->authManager;
    $roles = $auth->getRoles();
    $assignedRoles = $auth->getRolesByUser($model->id);

    $model->role_name = $assignedRoles ? array_keys($assignedRoles)[0] : null;

    if ($model->load(Yii::$app->request->post())) {

        // 1. Handle password
        if (!empty($model->new_password)) {
            $model->setPassword($model->new_password);
        }

        // 2. Validate before saving
        if (!$model->validate()) {
            Yii::$app->session->setFlash('error', 'Please correct the errors.');
            return $this->render('update', [
                'model' => $model,
                'roles' => $roles,
                'currentUser' => $currentUser,
            ]);
        }

        // 3. Save user normally WITH validation
        if ($model->save()) {

            // 4. Update RBAC role
            if (!empty($model->role_name)) {
                $auth->revokeAll($model->id);
                $role = $auth->getRole($model->role_name);
                if ($role) {
                    $auth->assign($role, $model->id);
                }
            }

            Yii::$app->session->setFlash('success', 'User updated successfully!');
            return $this->redirect(['all-users']);
        }

        // If save fails, display the exact errors
        Yii::$app->session->setFlash('error', print_r($model->getErrors(), true));
    }

    return $this->render('update', [
        'model' => $model,
        'roles' => $roles,
        'currentUser' => $currentUser,
    ]);
}

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $currentUser = Yii::$app->user->identity;

        // Security check: Company admins can only delete users in their company
        if (!$currentUser->isSuperAdmin() && $model->company_id != $currentUser->company_id) {
            throw new \yii\web\ForbiddenHttpException('You can only delete users in your company.');
        }

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'User deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete user.');
        }

        return $this->redirectAfterAction();
    }

    public function actionAssignRole($id)
    {
        $model = $this->findModel($id);
        $auth = Yii::$app->authManager;
        $currentUser = Yii::$app->user->identity;

        // Security check
        if (!$currentUser->isSuperAdmin() && $model->company_id != $currentUser->company_id) {
            throw new \yii\web\ForbiddenHttpException('You can only assign roles to users in your company.');
        }

        if (Yii::$app->request->isPost) {
            $selectedRole = Yii::$app->request->post('role_name');

            // Remove all existing roles
            $auth->revokeAll($model->id);

            // Assign new role
            if ($selectedRole) {
                $role = $auth->getRole($selectedRole);
                if ($role) {
                    $auth->assign($role, $model->id);
                    $model->role_name = $selectedRole;
                    $model->save(false);

                    Yii::$app->session->setFlash('success', 'Role assigned successfully.');
                    return $this->redirectAfterAction();
                }
            }
        }

        $roles = $this->getFilteredRoles();
        return $this->render('assign-role', [
            'model' => $model,
            'roles' => $roles,
        ]);
    }

    /**
     * Get filtered roles based on user type
     */
    protected function getFilteredRoles()
    {
        $currentUser = Yii::$app->user->identity;
        $allRoles = Yii::$app->authManager->getRoles();
        $roles = [];

        if (!$currentUser->isSuperAdmin()) {
            // Company admins can only assign non-admin roles
            $restrictedRoles = ['superadmin', 'admin', 'GroupCEO'];

            foreach ($allRoles as $roleName => $role) {
                if (!in_array($roleName, $restrictedRoles)) {
                    $roles[$roleName] = $role->description ?? $roleName;
                }
            }
        } else {
            // Superadmin sees all roles
            foreach ($allRoles as $roleName => $role) {
                $roles[$roleName] = $role->description ?? $roleName;
            }
        }

        return $roles;
    }

    public function actionEdit($id)
    {
        $model = $this->findModel($id);
        $currentUser = Yii::$app->user->identity;
    
        // RBAC roles
        $auth = Yii::$app->authManager;
        $roles = $auth->getRoles();
        $assignedRoles = $auth->getRolesByUser($model->id);
    
        $model->role_name = $assignedRoles ? array_keys($assignedRoles)[0] : null;
    
        if ($model->load(Yii::$app->request->post())) {
    
            // 1. Handle password
            if (!empty($model->new_password)) {
                $model->setPassword($model->new_password);
            }
    
            // 2. Validate before saving
            if (!$model->validate()) {
                Yii::$app->session->setFlash('error', 'Please correct the errors.');
                return $this->render('edit', [
                    'model' => $model,
                    'roles' => $roles,
                    'currentUser' => $currentUser,
                ]);
            }
    
            // 3. Save user normally WITH validation
            if ($model->save()) {
    
                // 4. Update RBAC role
                if (!empty($model->role_name)) {
                    $auth->revokeAll($model->id);
                    $role = $auth->getRole($model->role_name);
                    if ($role) {
                        $auth->assign($role, $model->id);
                    }
                }
    
                Yii::$app->session->setFlash('success', 'User updated successfully!');
                return $this->redirect(['index']);
            }
    
            // If save fails, display the exact errors
            Yii::$app->session->setFlash('error', print_r($model->getErrors(), true));
        }
    
        return $this->render('edit', [
            'model' => $model,
            'roles' => $roles,
            'currentUser' => $currentUser,
        ]);
    }

    /**
     * Smart redirect based on user type
     */
    protected function redirectAfterAction()
    {
        $currentUser = Yii::$app->user->identity;
        if ($currentUser->isSuperAdmin()) {
            return $this->redirect(['all-users']); // Superadmin goes to all-users list
        } else {
            return $this->redirect(['index']); // Company admin goes to company users list
        }
    }

    protected function findModel($id)
    {
        if (($model = Users::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested user does not exist.');
    }
}