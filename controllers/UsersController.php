<?php
namespace app\controllers;

use app\models\Company;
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

        // 🔹 Filter roles for non-superadmin users
        if (Yii::$app->user->can('admin') && !Yii::$app->user->can('superadmin')) {
            foreach ($roles as $key => $role) {
                if (in_array($role->name, ['superadmin', 'admin'])) {
                    unset($roles[$key]);
                }
            }
        }

        // 🔹 Load form data
        if ($model->load(Yii::$app->request->post())) {
            // Hash password if provided
            if (!empty($model->password_hash)) {
                $model->password_hash = Yii::$app->security->generatePasswordHash($model->password_hash);
            }

            // Assign company automatically for normal admin users
            if (Yii::$app->user->can('admin') && !Yii::$app->user->can('superadmin')) {
                $model->company_id = Yii::$app->user->identity->company_id;
            }

            $model->created_at = date('Y-m-d H:i:s');

            if ($model->save(false)) {
                // Use model attribute for role
                $selectedRole = $model->role_name;
                $model->role_level = $model->getRoleLevel($selectedRole);
                $model->group_id = $model->getGroupIdForRole($selectedRole);


                if (!empty($selectedRole)) {
                    $role = $auth->getRole($selectedRole);
                    if ($role) {
                        $auth->assign($role, $model->id);

                        // Auto-assign all companies for GroupCEO
                        if ($selectedRole === Users::ROLE_GROUP_CEO) {
                            $this->assignAllCompaniesToGroupCeo($model->id);
                            $model->company_id = null; // optional, GroupCEO has all companies
                            $model->save(false);
                        }
                    }
                }

                Yii::$app->session->setFlash('success', 'User created successfully.');
                return $this->redirect(['view']);
            }
        }

        // Render form (GET or failed validation)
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


    // Helper method must also be inside the class
    protected function assignAllCompaniesToGroupCeo($userId)
    {
        $user = Users::findOne($userId);
        if ($user) {
            $companies = Company::find()->all();
            foreach ($companies as $company) {
                Yii::$app->db->createCommand()
                    ->insert('user_companies', [
                        'user_id' => $user->id,
                        'company_id' => $company->id,
                    ])->execute();
            }
        }
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        // 🔹 Company admins can only edit users in their own company
        if (Yii::$app->user->can('admin') && $model->company_id != Yii::$app->user->identity->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to edit this user.');
        }

        $auth = Yii::$app->authManager;
        $allRoles = $auth->getRoles();

        // 🔹 Filter out restricted roles for non-superadmins
        if (!Yii::$app->user->can('superadmin')) {
            foreach ($allRoles as $key => $role) {
                if ($role->name === 'superadmin' || $role->name === Users::ROLE_GROUP_CEO) {
                    unset($allRoles[$key]);
                }
            }
        }

        // 🔹 Get user's company for readonly display in the view
        $modelCompany = $model->company_id ? \app\models\Company::findOne($model->company_id) : null;

        if ($model->load(Yii::$app->request->post())) {
            // 🔹 Hash password only if changed
            if (!empty($model->password)) {
                $model->password_hash = Yii::$app->security->generatePasswordHash($model->password);
            } else {
                $model->password_hash = $model->getOldAttribute('password_hash');
            }

            // 🔹 Non-superadmins cannot change company
            if (!Yii::$app->user->can('superadmin')) {
                $model->company_id = Yii::$app->user->identity->company_id;
            }

            if ($model->save(false)) {
                // 🔹 Role reassignment using the same logic as AddUser
                $selectedRole = $model->role_name; // Use role_name as in AddUser
                if ($selectedRole) {
                    $auth->revokeAll($model->id); // remove old roles

                    $role = $auth->getRole($selectedRole);
                    if ($role) {
                        $auth->assign($role, $model->id);

                        // Update role_level and group_id
                        $model->role_level = $model->getRoleLevel($selectedRole);
                        $model->group_id = $model->getGroupIdForRole($selectedRole);


                        // 🔹 Auto-assign all companies if GroupCEO
                        if ($selectedRole === Users::ROLE_GROUP_CEO) {
                            $this->assignAllCompaniesToGroupCeo($model->id);
                            $model->company_id = null; // optional
                        }

                        $model->save(false);
                    }
                }

                Yii::$app->session->setFlash('success', 'User updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'roles' => $allRoles,
            'modelCompany' => $modelCompany,
        ]);
    }



    protected function findModel($id)
    {
        if (($model = Users::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested user does not exist.');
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
            throw new NotFoundHttpException("User not found.");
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
