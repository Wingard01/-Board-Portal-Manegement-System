<?php
namespace app\controllers;

use Yii;
use app\models\User; // Changed from Users to User
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;

class ProfileController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $model = $this->findModel(Yii::$app->user->id);

        if ($model->load(Yii::$app->request->post())) {
            $profilePicture = UploadedFile::getInstance($model, 'profile_picture');
            
            if ($profilePicture) {
                $model->uploadProfilePicture($profilePicture);
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Profile updated successfully.');
                return $this->refresh();
            } else {
                Yii::$app->session->setFlash('error', 'There was an error updating your profile.');
            }
        }

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    public function actionChangePassword()
    {
        $model = $this->findModel(Yii::$app->user->id);
        $model->scenario = 'changePassword';

        if ($model->load(Yii::$app->request->post())) {
            if ($model->validate()) {
                $model->setPassword($model->new_password);
                if ($model->save(false)) {
                    Yii::$app->session->setFlash('success', 'Password changed successfully.');
                    return $this->redirect(['index']);
                }
            }
        }

        return $this->render('change-password', [
            'model' => $model,
        ]);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) { // Changed from Users to User
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}