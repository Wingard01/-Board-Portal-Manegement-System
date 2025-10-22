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
                        'roles' => ['superadmin','admin'], // only superadmin can access user management
                    ],
                ],
            ],
        ];
    }

    public function actionAddUser()
    {
        $model = new Users();
        $auth = Yii::$app->authManager;
        $roles = $auth->getRoles();

        if ($model->load(Yii::$app->request->post())) {

            // Hash the password
            if (!empty($model->password_hash)) {
                $model->password_hash = Yii::$app->security->generatePasswordHash($model->password_hash);
            }

            $model->auth_key = Yii::$app->security->generateRandomString(); // important for login sessions
            $model->created_at = date('Y-m-d H:i:s');
            $model->updated_at = date('Y-m-d H:i:s');

            if ($model->save(false)) {

                // Assign role
                $selectedRole = Yii::$app->request->post('role');
                if (!empty($selectedRole)) {
                    $role = $auth->getRole($selectedRole);
                    if ($role) {
                        $auth->assign($role, $model->id);
                        Yii::$app->session->setFlash('success', "✅ User '{$model->username}' created and assigned role '{$selectedRole}'.");
                    }
                }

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
        $dataProvider = new ActiveDataProvider([
            'query' => Users::find(),
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]]
        ]);

        return $this->render('view', ['dataProvider' => $dataProvider]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $auth = Yii::$app->authManager;

        if ($model->load(Yii::$app->request->post())) {

            if (!empty($model->password_hash)) {
                $model->password_hash = Yii::$app->security->generatePasswordHash($model->password_hash);
            }

            if ($model->save(false)) {
                $selectedRole = Yii::$app->request->post('role');
                if ($selectedRole) {
                    $auth->revokeAll($model->id);
                    $auth->assign($auth->getRole($selectedRole), $model->id);
                }
                Yii::$app->session->setFlash('success', '✅ User updated successfully.');
                return $this->redirect(['view']);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model) {
            $auth = Yii::$app->authManager;
            $auth->revokeAll($model->id); // Remove role before delete
            $model->delete();
            Yii::$app->session->setFlash('success', ' User deleted successfully.');
        }

        return $this->redirect(['view']);
    }

    protected function findModel($id)
    {
        if (($model = Users::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('User not found.');
    }
}
