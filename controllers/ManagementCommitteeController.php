<?php

namespace app\controllers;

use Yii;
use app\models\ManagementCommittee;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ManagementCommitteeController extends Controller
{
    /**
     * Lists all management committees
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => ManagementCommittee::find(),
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single committee
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new committee
     */
    public function actionCreate()
    {
        $model = new ManagementCommittee();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing committee
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes a committee
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    /**
     * Finds a committee model based on ID
     */
    protected function findModel($id)
    {
        if (($model = ManagementCommittee::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested committee does not exist.');
    }
}
