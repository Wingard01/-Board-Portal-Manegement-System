<?php

namespace app\controllers;

use Yii;
use app\models\Resolutions;
use app\models\AgendaItems;
use app\models\Meetings;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ResolutionsController extends Controller
{
    /**
     * Lists all resolutions for a given meeting
     */
    public function actionIndex($meeting_id)
    {
        $meeting = Meetings::findOne($meeting_id);
        $resolutions = Resolutions::find()
            ->where(['meeting_id' => $meeting_id])
            ->all();

        return $this->render('index', [
            'meeting' => $meeting,
            'resolutions' => $resolutions,
        ]);
    }

    /**
     * Create a new resolution
     */
    public function actionCreate($meeting_id)
    {
        $model = new Resolutions();
        $model->meeting_id = $meeting_id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Resolution added successfully.');
            return $this->redirect(['index', 'meeting_id' => $meeting_id]);
        }

        $agendaItems = AgendaItems::find()
            ->where(['meeting_id' => $meeting_id])
            ->select(['title', 'id'])
            ->indexBy('id')
            ->column();

        return $this->render('create', [
            'model' => $model,
            'agendaItems' => $agendaItems,
        ]);
    }

    /**
     * Update a resolution
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $agendaItems = AgendaItems::find()
            ->where(['meeting_id' => $model->meeting_id])
            ->select(['title', 'id'])
            ->indexBy('id')
            ->column();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Resolution updated successfully.');
            return $this->redirect(['index', 'meeting_id' => $model->meeting_id]);
        }

        return $this->render('update', [
            'model' => $model,
            'agendaItems' => $agendaItems,
        ]);
    }

    /**
     * Delete a resolution
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $meetingId = $model->meeting_id;
        $model->delete();

        Yii::$app->session->setFlash('success', 'Resolution deleted successfully.');
        return $this->redirect(['index', 'meeting_id' => $meetingId]);
    }

    protected function findModel($id)
    {
        if (($model = Resolutions::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested resolution does not exist.');
    }
}
