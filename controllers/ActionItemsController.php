<?php

namespace app\controllers;

use Yii;
use app\models\ActionItems;
use app\models\Meetings;
use app\models\AgendaItems;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class ActionItemsController extends Controller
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

    /**
     * Lists all action items for a meeting
     */
    public function actionIndex($meeting_id)
    {
        $meeting = Meetings::findOne($meeting_id);
        if (!$meeting) throw new NotFoundHttpException('Meeting not found.');

        $actionItems = ActionItems::find()->where(['meeting_id' => $meeting_id])->all();

        return $this->render('index', [
            'meeting' => $meeting,
            'actionItems' => $actionItems
        ]);
    }

    /**
     * Creates a new action item
     */
   public function actionCreate($meeting_id)
{
    $meeting = Meetings::findOne($meeting_id);
    if (!$meeting) throw new NotFoundHttpException('Meeting not found.');

    $model = new ActionItems();
    $model->meeting_id = $meeting_id;
    $model->company_id = $meeting->company_id; // ← MUST assign, FK check

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Action item added successfully.');
        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }

    // Fetch agenda items for dropdown
    $agendaItems = \yii\helpers\ArrayHelper::map(
        AgendaItems::find()->where(['meeting_id' => $meeting_id])->all(),
        'id',
        'title'
    );

    return $this->render('create', [
        'model' => $model,
        'meeting' => $meeting,
        'agendaItems' => $agendaItems,
    ]);
}

    /**
     * Updates an action item
     */
    public function actionUpdate($id)
    {
        $model = ActionItems::findOne($id);
        if (!$model) throw new NotFoundHttpException('Action item not found.');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index', 'meeting_id' => $model->meeting_id]);
        }

        $agendaItems = AgendaItems::find()->where(['meeting_id' => $model->meeting_id])->all();

        return $this->render('update', [
            'model' => $model,
            'agendaItems' => $agendaItems,
        ]);
    }

    /**
     * Deletes an action item
     */
    public function actionDelete($id)
    {
        $model = ActionItems::findOne($id);
        if ($model) {
            $meeting_id = $model->meeting_id;
            $model->delete();
            return $this->redirect(['index', 'meeting_id' => $meeting_id]);
        }

        throw new NotFoundHttpException('Action item not found.');
    }
}
