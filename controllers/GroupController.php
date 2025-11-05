<?php
namespace app\controllers;
use app\models\Group;
use Yii;
class GroupController extends \yii\web\Controller
{
    // Add a new group
    public function actionAddGroup()
    {
        $model = new Group();
    
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Group created successfully.');
            return $this->redirect(['company/add', 'group_id' => $model->id]);
        }
    
        return $this->render('add-group', ['model' => $model]);
    }
    

    // Optional: list groups, edit, delete, etc.
}
