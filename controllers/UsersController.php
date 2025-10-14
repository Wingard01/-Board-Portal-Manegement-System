<?php
namespace app\controllers;

use Yii;
use app\models\Users;
use yii\web\Controller;
use yii\data\ActiveDataProvider;

class UsersController extends Controller
{
    public function actionAddUser()
    {
        $model = new Users();
        $auth = Yii::$app->authManager;
        $roles = $auth->getRoles(); // Get all available roles
    
        if ($model->load(Yii::$app->request->post())) {
            // Hash the password before saving
            if (!empty($model->password_hash)) {
                $model->password_hash = Yii::$app->security->generatePasswordHash($model->password_hash);
            }
    
            if ($model->save(false)) {
                // Get the selected role from the form
                $selectedRole = Yii::$app->request->post('role');
    
                if (!empty($selectedRole)) {
                    $role = $auth->getRole($selectedRole);
                    if ($role) {
                        $auth->assign($role, $model->id);
                        Yii::$app->session->setFlash('success', "User '{$model->username}' created and assigned role '{$selectedRole}' successfully.");
                    } else {
                        Yii::$app->session->setFlash('error', "Invalid role selected.");
                    }
                } else {
                    Yii::$app->session->setFlash('warning', "User created but no role was assigned.");
                }
    
                return $this->redirect(['users/view']);
            }
        }
    
        return $this->render('add-user', [
            'model' => $model,
            'roles' => $roles,
        ]);
    }
    
  public function actionView()
{
    // Fetch all users 
    $dataProvider = new ActiveDataProvider([
        'query' => Users::find(), // <-- use Users here
        'pagination' => [
            'pageSize' => 10,
        ],
        'sort' => [
            'defaultOrder' => [
                'id' => SORT_DESC,
            ]
        ]
    ]);

    return $this->render('view', [
        'dataProvider' => $dataProvider,
    ]);
}

public function actionUpdate($id)
{
    $model = $this->findModel($id);
    $auth = Yii::$app->authManager;

    if ($model->load(Yii::$app->request->post())) {

        // Handle password update
        if (!empty($model->password)) {
            $model->password_hash = Yii::$app->security->generatePasswordHash($model->password);
        } else {
            $model->password_hash = $model->getOldAttribute('password_hash');
        }

        if ($model->save()) {
            // Handle role update
            $newRoleName = Yii::$app->request->post('Users')['role'] ?? null;

            if ($newRoleName) {
                // Remove old roles
                $auth->revokeAll($model->id);

                // Assign the new role
                $newRole = $auth->getRole($newRoleName);
                if ($newRole) {
                    $auth->assign($newRole, $model->id);
                }
            }

            Yii::$app->session->setFlash('success', 'User updated successfully!');
            return $this->redirect(['view']);
        }
    }

    return $this->render('update', ['model' => $model]);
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
