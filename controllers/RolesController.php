<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Roles;

class RolesController extends Controller
{

    public function actionAddRole()
    {
        $model = new Roles();

        // If the form is submitted and valid, save the role
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Role created successfully!');
            return $this->redirect(['roles/add-role']); // redirect after save
        }

        // Otherwise just show the form
        return $this->render('add-role', [

            'model' => $model,
        ]);
    }
}

