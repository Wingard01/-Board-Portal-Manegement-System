<?php

namespace app\controllers;

use app\models\ActionItems;
use app\models\AgendaItems;
use app\models\MeetingParticipants;
use app\models\Meetings;
use app\models\Minutes;
use app\models\Resolutions;
use Yii;
use yii\web\NotFoundHttpException;

class MeetingsController extends \yii\web\Controller
{

 public function actionIndex()
{
    // Fetch all meetings, order by start_time descending
    $meetings = Meetings::find()->orderBy(['start_time' => SORT_DESC])->all();

    // Render the index view
    return $this->render('index', [
        'meetings' => $meetings,
    ]);
}



    public function actionView($id)
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
            'participants' => $model->participants,
            'agendaItems' => $model->agendaItems,
            'minutes' => $model->minutes,
            'resolutions' => $model->resolutions,
            'actionItems' => $model->actionItems
        ]);
    }

   public function actionCreate()
{
    $model = new Meetings();

    if ($model->load(Yii::$app->request->post())) {
        $model->created_by = Yii::$app->user->id;
        $model->updated_by = Yii::$app->user->id;
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Meeting created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
    }

    return $this->render('create', [
        'model' => $model,
    ]);
}
        protected function findModel($id)
{
    if (($model = \app\models\Meetings::findOne($id)) !== null) {
        return $model;
    }
    throw new NotFoundHttpException('The requested meeting does not exist.');
}

    

public function actionLoadTab($tab, $meeting_id)
{
    // Find the meeting by ID
    $meeting = Meetings::findOne($meeting_id);

    if (!$meeting) {
        throw new \yii\web\NotFoundHttpException('Meeting not found.');
    }

    switch ($tab) {
        case 'details':
            // Details tab
            return $this->renderPartial('_details', [
                'meeting' => $meeting
            ]);

        case 'participants':
            // Participants tab
            $participants = MeetingParticipants::find()->where(['meeting_id' => $meeting->id])->all();
            return $this->renderPartial('_participants', [
                'meeting' => $meeting,
                'participants' => $participants
            ]);

        case 'agenda':
            // Agenda tab
            $agendaItems = AgendaItems::find()->where(['meeting_id' => $meeting->id])->all();
            return $this->renderPartial('_agenda', [
                'meeting' => $meeting,
                'agendaItems' => $agendaItems
            ]);

        case 'minutes':
            // Minutes tab
            $minutes = Minutes::find()->where(['meeting_id' => $meeting->id])->all();
            return $this->renderPartial('_minutes', [
                'meeting' => $meeting,
                'minutes' => $minutes
            ]);

        case 'resolutions':
            // Resolutions tab
            $resolutions = Resolutions::find()->where(['meeting_id' => $meeting->id])->all();
            return $this->renderPartial('_resolutions', [
                'meeting' => $meeting,
                'resolutions' => $resolutions
            ]);

        case 'actions':
            // Action items tab
            $actions = ActionItems::find()->where(['meeting_id' => $meeting->id])->all();
            return $this->renderPartial('_actions', [
                'meeting' => $meeting,
                'actions' => $actions
            ]);

        default:
            throw new \yii\web\BadRequestHttpException('Invalid tab requested.');
    }
}


// Update a meeting
public function actionUpdate($id)
{
    $model = $this->findModel($id);

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Meeting updated successfully.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    return $this->render('update', [
        'model' => $model,
    ]);
}

// Delete a meeting
public function actionDelete($id)
{
    $this->findModel($id)->delete();
    Yii::$app->session->setFlash('success', 'Meeting deleted successfully.');
    return $this->redirect(['index']);
}



}
