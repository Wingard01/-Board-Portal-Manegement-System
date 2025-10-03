<?php
namespace app\controllers;

use Yii;
use app\models\Users;
use app\models\User;
use yii\web\Controller;
use yii\data\ActiveDataProvider;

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
  public function actionView()
{
    // Fetch all users along with their roles
    $dataProvider = new ActiveDataProvider([
        'query' => Users::find()->with('role'), // <-- use Users here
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

    if ($model->load(Yii::$app->request->post())) {
        if (!empty($model->password)) {
            $model->password_hash = Yii::$app->getSecurity()->generatePasswordHash($model->password);
        } else {
            $model->password_hash = $model->getOldAttribute('password_hash');
        }

        if ($model->save()) {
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


}
