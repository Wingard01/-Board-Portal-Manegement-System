<?php

namespace app\controllers;

use app\models\Boards;
use Yii;
use yii\web\NotFoundHttpException;

class BoardsController extends \yii\web\Controller
{
    public function actionCreate()
    {
        return $this->render('create');
    }

    public function actionAdd()
{
    $model = new Boards();

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Board created successfully.');
        return $this->redirect(['index']);
    }

    return $this->render('add', ['model' => $model]);
}


    public function actionEdit($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Board updated successfully.');
            return $this->redirect(['boards/index', 'id' => $model->id]);
        }

        return $this->render('edit', [
            'model' => $model,
        ]);
    }

    // Duplicate findModel method removed.


    public function actionIndex()
    {
        $boards = Boards::find()->all();
        return $this->render('index', ['boards' => $boards]);
    }
   
   
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // Delete the board
        $model->delete();

        // Redirect to the index page
        return $this->redirect(['index']);
    }

    /**
     * Finds the Boards model based on its primary key value.
     * @param integer $id
     * @return Boards the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Boards::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested board does not exist.');
    }
}
