<?php

namespace app\controllers;

use Yii;
use app\models\Votes;
use app\models\AgendaItems;
use app\models\Meetings;
use app\models\Users;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class VotesController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    // List votes
    public function actionIndex($meeting_id)
    {
        $votes = Votes::find()->where(['meeting_id' => $meeting_id])->all();
        $meeting = Meetings::findOne($meeting_id);

        return $this->render('index', [
            'votes' => $votes,
            'meeting' => $meeting,
        ]);
    }

    // Create vote
    public function actionCreate($meeting_id)
    {
        $model = new Votes();
        $model->meeting_id = $meeting_id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index', 'meeting_id' => $meeting_id]);
        }

        $agendaItems = AgendaItems::find()->where(['meeting_id' => $meeting_id])->all();
        $users = Users::find()->all();

        return $this->render('create', [
            'model' => $model,
            'agendaItems' => $agendaItems,
            'users' => $users,
        ]);
    }

    // Update vote
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index', 'meeting_id' => $model->meeting_id]);
        }

        $agendaItems = AgendaItems::find()->where(['meeting_id' => $model->meeting_id])->all();
        $users = Users::find()->all();

        return $this->render('update', [
            'model' => $model,
            'agendaItems' => $agendaItems,
            'users' => $users,
        ]);
    }

    // Delete vote
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $meeting_id = $model->meeting_id;
        $model->delete();
        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }

    protected function findModel($id)
    {
        if (($model = Votes::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested vote does not exist.');
    }
}
