<?php

namespace app\controllers;

use Yii;
use app\models\MeetingParticipants;
use app\models\Meetings;
use app\models\Users;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class MeetingParticipantsController extends Controller
{
    /**
     * Lists participants for a meeting
     */
    public function actionIndex($meeting_id)
    {
        $meeting = Meetings::findOne($meeting_id);
        if (!$meeting) throw new NotFoundHttpException("Meeting not found.");

        $participants = $meeting->participants; // via relation in Meetings model

        return $this->render('index', [
            'meeting' => $meeting,
            'participants' => $participants
        ]);
    }

    /**
     * Add a participant to a meeting
     */
    public function actionCreate($meeting_id)
    {
        $meeting = Meetings::findOne($meeting_id);
        if (!$meeting) throw new NotFoundHttpException("Meeting not found.");

        $model = new MeetingParticipants();
        $model->meeting_id = $meeting_id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Participant added.');
            return $this->redirect(['index', 'meeting_id' => $meeting_id]);
        }

        $users = Users::find()->all(); // list of users to choose from
        return $this->render('create', [
            'model' => $model,
            'meeting' => $meeting,
            'users' => $users
        ]);
    }

    /**
     * Delete a participant
     */
    public function actionDelete($id)
    {
        $model = MeetingParticipants::findOne($id);
        if ($model) {
            $meeting_id = $model->meeting_id;
            $model->delete();
            Yii::$app->session->setFlash('success', 'Participant removed.');
            return $this->redirect(['index', 'meeting_id' => $meeting_id]);
        }
        throw new NotFoundHttpException("Participant not found.");
    }
}
