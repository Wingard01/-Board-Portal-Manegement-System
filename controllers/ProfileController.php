<?php
namespace app\controllers;

use Yii;
use app\models\User;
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
        $model->scenario = 'profileUpdate';

        if ($model->load(Yii::$app->request->post())) {
            // Store only the status value (company is read-only, likely a relation)
            $currentStatus = $model->status;
            
            $profilePicture = UploadedFile::getInstance($model, 'profile_picture');
            
            if ($profilePicture) {
                // Generate unique filename
                $fileName = Yii::$app->security->generateRandomString(10) . '.' . $profilePicture->extension;
                $uploadPath = Yii::getAlias('@webroot/uploads/profile-pictures/');
                
                // Create directory if it doesn't exist
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                
                // Save file
                if ($profilePicture->saveAs($uploadPath . $fileName)) {
                    // Delete old profile picture if exists
                    if ($model->profile_picture && $model->profile_picture !== 'avatar.png') {
                        $oldFile = $uploadPath . $model->profile_picture;
                        if (file_exists($oldFile)) {
                            unlink($oldFile);
                        }
                    }
                    $model->profile_picture = $fileName;
                }
            }
            
            // Restore only the status value (skip company since it's read-only)
            $model->status = $currentStatus;
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Profile updated successfully.');
                return $this->refresh();
            } else {
                Yii::$app->session->setFlash('error', 'There was an error updating your profile: ' . implode(', ', $model->getFirstErrors()));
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

    if ($model->load(Yii::$app->request->post()) && $model->validate()) {
        // Hash the new password correctly
        $model->setPassword($model->new_password);

        // Regenerate auth key
        $model->generateAuthKey();

        if ($model->save(false)) {
            Yii::$app->session->setFlash('success', 'Password changed successfully.');
            return $this->redirect(['index']);
        } else {
            Yii::$app->session->setFlash('error', 'Failed to change password.');
        }
    }

    return $this->render('change-password', [
        'model' => $model,
    ]);
}



// Make sure your findModel method is present
protected function findModel($id)
{
    if (($model = User::findOne($id)) !== null) {
        return $model;
    }
    throw new NotFoundHttpException('The requested page does not exist.');
}

}