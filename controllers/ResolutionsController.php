<?php

namespace app\controllers;

use Yii;
use app\models\Resolutions;
use app\models\Meetings;
use app\models\AgendaItems;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\helpers\ArrayHelper;

class ResolutionsController extends Controller
{
    public function actionCreate($meeting_id)
    {
        $meeting = Meetings::findOne($meeting_id);
        if (!$meeting) {
            throw new NotFoundHttpException('Meeting not found.');
        }

        $model = new Resolutions();
        $model->meeting_id = $meeting_id;
        $model->created_by = Yii::$app->user->id;

        // Load agenda items for dropdown
        $agendaItems = ArrayHelper::map(
            AgendaItems::find()->where(['meeting_id' => $meeting_id])->all(),
            'id',
            'title'
        );

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Resolution saved successfully.');
            return $this->redirect(['meetings/view', 'id' => $meeting_id]);
        }

        return $this->render('create', [
            'model' => $model,
            'agendaItems' => $agendaItems,
            'meeting' => $meeting,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = Resolutions::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Resolution not found.');
        }

        $agendaItems = ArrayHelper::map(
            AgendaItems::find()->where(['meeting_id' => $model->meeting_id])->all(),
            'id',
            'title'
        );

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Resolution updated successfully.');
            return $this->redirect(['meetings/view', 'id' => $model->meeting_id]);
        }

        return $this->render('update', [
            'model' => $model,
            'agendaItems' => $agendaItems,
        ]);
    }

    public function actionDelete($id)
    {
        $model = Resolutions::findOne($id);
        if ($model) {
            $meetingId = $model->meeting_id;
            $model->delete();
            Yii::$app->session->setFlash('success', 'Resolution deleted successfully.');
            return $this->redirect(['meetings/view', 'id' => $meetingId]);
        }
        throw new NotFoundHttpException('Resolution not found.');
    }
}
