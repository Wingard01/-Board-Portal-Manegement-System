<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Roles;

class RolesController extends Controller
{
    public function actionIndex()
    {
        $model = new Roles();

        // Check if form is submitted
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Data saved successfully
            Yii::$app->session->setFlash('success', 'Role saved successfully.');
            return $this->refresh(); // Or redirect to another page
        }

        // Render the form
        return $this->render('index', [
            'model' => $model,
        ]);
    }
}


