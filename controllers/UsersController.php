<?php

namespace app\controllers;

use app\components\UserComponent;
use app\models\Company;
use Yii;
use app\models\Users;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\web\ForbiddenHttpException;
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
                        'actions' => ['index', 'create', 'edit'],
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

        // AUDIT LOG: View users list (company-specific)
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_USER,
            null,
            'Company Users List'
        );

        $query = Users::find();

        // Get list of company IDs the user is allowed to manage
        $allowedCompanies = $this->getUserAccessibleCompanies($currentUser);

        if (!UserComponent::isSuperAdmin()) {
            // Parent company can see its own users + child companies' users
            $companyIds = Company::find()
                ->where(['id' => $currentUser->company_id])
                ->orWhere(['parent_id' => $currentUser->company_id])
                ->select('id')
                ->column();

            if (!empty($companyIds)) {
                $query->andWhere(['company_id' => $companyIds]);
            } else {
                $query->andWhere('1=0'); // fallback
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
            'allowedCompanies' => $allowedCompanies,
        ]);
    }

    private function getUserAccessibleCompanies($currentUser)
    {
        if ($currentUser->isSuperAdmin()) {
            return Company::find()->select('id')->column(); // all
        }

        // Parent company + all its subsidiaries
        return Company::find()
            ->where(['id' => $currentUser->company_id])
            ->orWhere(['parent_id' => $currentUser->company_id])
            ->select('id')
            ->column();
    }

    /**
     * ACTION FOR SUPER ADMINS - View all users across all companies (LIST VIEW)
     */
    public function actionAllUsers()
    {
        // AUDIT LOG: View all users (superadmin view)
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_USER,
            null,
            'All Users (Super Admin View)'
        );

        $query = Users::find();
        $currentUser = Yii::$app->user->identity;

        // Only superadmins should access this, but add safety filter
        if (!UserComponent::isSuperAdmin() && $currentUser->company_id) {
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
        if (!UserComponent::isSuperAdmin() && $model->company_id != $currentUser->company_id) {
            throw new \yii\web\ForbiddenHttpException('You can only view users in your company.');
        }

        // AUDIT LOG: View single user details
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_USER,
            $model->id,
            $model->username
        );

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
        $model = Users::findOne($id);
        $currentUser = Yii::$app->user->identity;

        if (!$model) {
            throw new NotFoundHttpException("User not found.");
        }

        // AUDIT LOG: View user profile
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_USER,
            $model->id,
            $model->username
        );

        // Allow superadmin everything
        if (UserComponent::isSuperAdmin()) {
            return $this->render('view', [
                'model' => $model,
                'currentUser' => $currentUser,
            ]);
        }

        // Parent company can view:
        //  - Their own company users
        //  - Users from their child companies
        $childCompanyIds = Company::find()
            ->select('id')
            ->where(['parent_id' => $currentUser->company_id])
            ->column();

        $allowedCompanies = array_merge([$currentUser->company_id], $childCompanyIds);

        if (!in_array($model->company_id, $allowedCompanies)) {
            throw new ForbiddenHttpException('You are not allowed to view this user.');
        }

        return $this->render('view', ['model' => $model, 'currentUser' => $currentUser,]);
    }

    /**
     * ACTION FOR COMPANY ADMINS - Create users for their company only
     */
   public function actionCreate()
{
    $model = new Users();
    $currentUser = Yii::$app->user->identity;

    // Load allowed companies depending on user role
    if (UserComponent::isSuperAdmin()) {
        $allowedCompanies = Company::find()->select(['id', 'name'])->indexBy('id')->column();
    } else {
        $data = Company::find()
            ->select(['id', 'name'])
            ->where(['id' => $currentUser->company_id])
            ->orWhere(['parent_id' => $currentUser->company_id])
            ->asArray()
            ->all();
        $allowedCompanies = ArrayHelper::map($data, 'id', 'name');
    }

    // Load roles for dropdown
    $roles = $this->getFilteredRoles();

    if ($model->load(Yii::$app->request->post())) {
        // Security: Prevent injection
        if (!UserComponent::isSuperAdmin()) {
            if (!array_key_exists($model->company_id, $allowedCompanies)) {
                Yii::$app->session->setFlash('error', 'You are not allowed to assign users to this company.');
                return $this->redirect(['index']);
            }
        }

        // Hash the password
        if (!empty($model->password)) {
            $model->password_hash = Yii::$app->security->generatePasswordHash($model->password);
        }

        if ($model->save()) {
            // Assign RBAC role
            if ($model->role_name) {
                $auth = Yii::$app->authManager;
                $role = $auth->getRole($model->role_name);
                if ($role) {
                    $auth->assign($role, $model->id);
                }
            }

            // Send email to user
            Yii::$app->mailer->compose('newUser', [
                    'user' => $model,
                    'password' => $model->password, // the password from form
                ])
                ->setFrom(['boardportal79@gmail.com' => 'Service COPS Board Portal'])
                ->setTo($model->email)
                ->setSubject('Your Service COPS Account is Ready')
                ->send();

            // AUDIT LOG
            $this->logCrudOperation('CREATE', $model);

            Yii::$app->session->setFlash('success', 'User created successfully and email sent.');
            return $this->redirect(['index']);
        } else {
            // AUDIT LOG for failed creation
            $this->logFailedAction(
                \app\models\AuditLog::ACTION_CREATE,
                \app\models\AuditLog::ENTITY_USER,
                null,
                'New User: ' . ($model->username ?? 'unknown'),
                'Validation failed: ' . json_encode($model->errors)
            );
        }
    }

    // Reset password fields
    $model->password = '';
    $model->password_confirmation = '';

    return $this->render('create', [
        'model' => $model,
        'roles' => $roles,
        'allowedCompanies' => $allowedCompanies,
        'currentUser' => $currentUser,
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
        // Hash the password if provided
        if (!empty($model->password)) {
            $model->password_hash = Yii::$app->security->generatePasswordHash($model->password);
        }

        if ($model->save(false)) {
            // Assign role
            $selectedRole = $model->role_name;
            if (!empty($selectedRole)) {
                $role = $auth->getRole($selectedRole);
                if ($role) {
                    $auth->assign($role, $model->id);
                }
            }

            // Send email to new user
            if (!empty($model->email)) {
                Yii::$app->mailer->compose('newUser', [
                        'user' => $model,
                        'password' => $model->password, // the password entered
                    ])
                    ->setFrom(['boardportal79@gmail.com' => 'Service COPS Board Portal'])
                    ->setTo($model->email)
                    ->setSubject('Your Service COPS Account is Ready')
                    ->send();
            }

            // AUDIT LOG: User created by superadmin
            $this->logCrudOperation('CREATE', $model);

            Yii::$app->session->setFlash('success', 'User created successfully and email sent.');
            return $this->redirect(['all-users']);
        } else {
            // AUDIT LOG: User creation failed by superadmin
            $this->logFailedAction(
                \app\models\AuditLog::ACTION_CREATE,
                \app\models\AuditLog::ENTITY_USER,
                null,
                'New User (Superadmin): ' . ($model->username ?? 'unknown'),
                'Save failed: ' . json_encode($model->errors)
            );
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
        
        $oldAttributes = $model->oldAttributes;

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

                // Calculate changes for audit log
                $changes = [];
                foreach ($model->attributes as $key => $value) {
                    if (isset($oldAttributes[$key]) && $oldAttributes[$key] != $value) {
                        $changes[$key] = [
                            'old' => $oldAttributes[$key],
                            'new' => $value
                        ];
                    }
                }

                // AUDIT LOG: User updated
                $this->logCrudOperation('UPDATE', $model, $oldAttributes, $changes);
                
                Yii::$app->session->setFlash('success', 'User updated successfully!');
                return $this->redirect(['all-users']);
            } else {
                // AUDIT LOG: User update failed
                $this->logFailedAction(
                    \app\models\AuditLog::ACTION_UPDATE,
                    \app\models\AuditLog::ENTITY_USER,
                    $model->id,
                    $model->username,
                    'Update failed: ' . json_encode($model->errors)
                );
                
                Yii::$app->session->setFlash('error', print_r($model->getErrors(), true));
            }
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
        if (!UserComponent::isSuperAdmin() && $model->company_id != $currentUser->company_id) {
            throw new \yii\web\ForbiddenHttpException('You can only delete users in your company.');
        }

        // AUDIT LOG: User deletion (log before actual deletion)
        $this->logCrudOperation('DELETE', $model);
        
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'User deleted successfully.');
        } else {
            // AUDIT LOG: User deletion failed
            $this->logFailedAction(
                \app\models\AuditLog::ACTION_DELETE,
                \app\models\AuditLog::ENTITY_USER,
                $model->id,
                $model->username,
                'Deletion failed'
            );
            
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
        if (!UserComponent::isSuperAdmin() && $model->company_id != $currentUser->company_id) {
            throw new \yii\web\ForbiddenHttpException('You can only assign roles to users in your company.');
        }

        // Get old role before change
        $oldRoles = $auth->getRolesByUser($model->id);
        $oldRoleName = $oldRoles ? array_keys($oldRoles)[0] : null;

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

                    // AUDIT LOG: Role assignment
                    $this->logAction(
                        \app\models\AuditLog::ACTION_ASSIGN,
                        \app\models\AuditLog::ENTITY_USER,
                        $model->id,
                        $model->username,
                        $oldRoleName,
                        $selectedRole,
                        ['role' => ['old' => $oldRoleName, 'new' => $selectedRole]],
                        \app\models\AuditLog::STATUS_SUCCESS
                    );
                    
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

        if (!UserComponent::isSuperAdmin()) {
            // Company admins can only assign non-admin roles
            $restrictedRoles = ['superadmin'];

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
        
        $oldAttributes = $model->oldAttributes;

        /* ---------------------------------------
           LOAD ALLOWED COMPANIES (same as create)
        -----------------------------------------*/
        if (UserComponent::isSuperAdmin()) {
            $allowedCompanies = Company::find()
                ->select(['id', 'name'])
                ->indexBy('id')
                ->column();
        } else {
            $data = Company::find()
                ->select(['id', 'name'])
                ->where(['id' => $currentUser->company_id])
                ->orWhere(['parent_id' => $currentUser->company_id])
                ->asArray()
                ->all();

            $allowedCompanies = ArrayHelper::map($data, 'id', 'name');
        }

        /* ---------------------------------------
           SECURITY CHECK: Restrict access
        -----------------------------------------*/
        if (
            !UserComponent::isSuperAdmin() &&
            !array_key_exists($model->company_id, $allowedCompanies)
        ) {
            throw new \yii\web\ForbiddenHttpException(
                "You are not allowed to view or edit this user."
            );
        }

        /* ---------------------------------------
           LOAD GLOBAL ROLES (IMPORTANT FIX)
        -----------------------------------------*/
        $auth = Yii::$app->authManager;
        $roles = $auth->getRoles();   // ← FIXED (global roles)
        $assignedRoles = $auth->getRolesByUser($model->id);
        $model->role_name = $assignedRoles ? array_keys($assignedRoles)[0] : null;

        /* ---------------------------------------
           PROCESS FORM SUBMISSION
        -----------------------------------------*/
        if ($model->load(Yii::$app->request->post())) {
            // ensure user is not assigning outside allowed companies
            if (
                !UserComponent::isSuperAdmin() &&
                !array_key_exists($model->company_id, $allowedCompanies)
            ) {
                Yii::$app->session->setFlash('error', 'You cannot assign a user to that company.');
                return $this->redirect(['index']);
            }

            // password update
            if (!empty($model->new_password)) {
                $model->setPassword($model->new_password);
            }

            if ($model->save()) {
                // update RBAC role
                $auth->revokeAll($model->id);
                if (!empty($model->role_name)) {
                    $role = $auth->getRole($model->role_name);
                    if ($role) {
                        $auth->assign($role, $model->id);
                    }
                }

                // Calculate changes for audit log
                $changes = [];
                foreach ($model->attributes as $key => $value) {
                    if (isset($oldAttributes[$key]) && $oldAttributes[$key] != $value) {
                        $changes[$key] = [
                            'old' => $oldAttributes[$key],
                            'new' => $value
                        ];
                    }
                }

                // AUDIT LOG: User edited (company admin view)
                $this->logCrudOperation('UPDATE', $model, $oldAttributes, $changes);
                
                Yii::$app->session->setFlash('success', 'User updated successfully.');
                return $this->redirect(['index']);
            } else {
                // AUDIT LOG: User edit failed
                $this->logFailedAction(
                    \app\models\AuditLog::ACTION_UPDATE,
                    \app\models\AuditLog::ENTITY_USER,
                    $model->id,
                    $model->username,
                    'Edit failed: ' . json_encode($model->errors)
                );
                
                Yii::$app->session->setFlash('error', print_r($model->getErrors(), true));
            }
        }

        return $this->render('edit', [
            'model' => $model,
            'roles' => $roles,                   // ← FIX: roles now loads properly
            'allowedCompanies' => $allowedCompanies,
            'currentUser' => $currentUser,
        ]);
    }

    /**
     * Smart redirect based on user type
     */
    protected function redirectAfterAction()
    {
        $currentUser = Yii::$app->user->identity;
        if (UserComponent::isSuperAdmin()) {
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
    
    /**
     * Export users to CSV/Excel (if you add this feature)
     */
    public function actionExport($type = 'csv')
    {
        $currentUser = Yii::$app->user->identity;
        
        // AUDIT LOG: Users export
        $this->logExportAction(
            \app\models\AuditLog::ENTITY_USER,
            null,
            'Users Export (' . ucfirst($type) . ')'
        );
        
        // Your export logic here
        // ...
        
        Yii::$app->session->setFlash('success', 'Users exported successfully.');
        return $this->redirect(['index']);
    }
    
    /**
     * Bulk actions (if you add this feature)
     */
    public function actionBulkAction()
    {
        if (Yii::$app->request->isPost) {
            $action = Yii::$app->request->post('action');
            $userIds = Yii::$app->request->post('user_ids', []);
            
            if (!empty($userIds)) {
                // AUDIT LOG: Bulk action
                $this->logAction(
                    'BULK_' . strtoupper($action),
                    \app\models\AuditLog::ENTITY_USER,
                    null,
                    'Bulk action on ' . count($userIds) . ' users'
                );
                
                // Process bulk action
                // ...
            }
        }
        
        return $this->redirect(['index']);
    }
}