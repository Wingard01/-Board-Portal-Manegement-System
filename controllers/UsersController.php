<?php
namespace app\controllers;

use Yii;
use app\models\Users;
use yii\web\Controller;

class UsersController extends Controller
{
    public function actionAddUser()
    {
        $model = new Users();

        if ($model->load(Yii::$app->request->post())) {
            // Hash the password before saving
            $model->password_hash = Yii::$app->security->generatePasswordHash($model->password);

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'User created successfully!');
                return $this->redirect(['users/add-user']);
            }
        }

        return $this->render('add-user', [
            'model' => $model,
        ]);
    }
}
