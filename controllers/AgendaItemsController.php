<?php

namespace app\controllers;

use Yii;
use app\models\AgendaItems;
use app\models\Meetings;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class AgendaItemsController extends Controller
{
    /**
     * List all agenda items for a meeting
     */
    public function actionIndex($meeting_id)
    {
        $meeting = Meetings::findOne($meeting_id);
        if (!$meeting) {
            throw new NotFoundHttpException("Meeting not found.");
        }

        $agendaItems = AgendaItems::find()->where(['meeting_id' => $meeting_id])->all();

        return $this->render('index', [
            'meeting' => $meeting,
            'agendaItems' => $agendaItems,
        ]);
    }

    /**
     * Create a new agenda item for a meeting
     */
    public function actionCreate($meeting_id)
    {
        $meeting = Meetings::findOne($meeting_id);
        if (!$meeting) {
            throw new NotFoundHttpException("Meeting not found.");
        }

        $model = new AgendaItems();
        $model->meeting_id = $meeting_id;
        $model->created_by = Yii::$app->user->id ?? null;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Agenda item added successfully.');
            return $this->redirect(['index', 'meeting_id' => $meeting_id]);
        }

        return $this->render('create', [
            'model' => $model,
            'meeting' => $meeting,
        ]);
    }

    /**
     * Edit an agenda item
     */
    public function actionEdit($id)
    {
        $model = AgendaItems::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException("Agenda item not found.");
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Agenda item updated.');
            return $this->redirect(['index', 'meeting_id' => $model->meeting_id]);
        }

        return $this->render('edit', [
            'model' => $model,
        ]);
    }

    /**
     * Delete an agenda item
     */
    public function actionDelete($id)
    {
        $model = AgendaItems::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException("Agenda item not found.");
        }

        $meeting_id = $model->meeting_id;
        $model->delete();
        Yii::$app->session->setFlash('success', 'Agenda item deleted.');

        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }
}
