<?php

namespace app\controllers;

use app\models\Company;
use app\models\User;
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
     * Displays a single ActionItems model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to this action item (based on company)
        $user = Yii::$app->user->identity;
        if ($model->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to view this action item.');
        }
        
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new action item
     */
    public function actionCreate($meeting_id = null)
    {
        $user = Yii::$app->user->identity;

        $model = new ActionItems();
        $model->company_id = $user->company_id;   // auto-fill
        $model->created_by = $user->id;

        // Restrict everything to the logged-in user's company
        $companies = Company::find()
            ->where(['id' => $user->company_id])
            ->all();

        $meetings = Meetings::find()
            ->where(['company_id' => $user->company_id])
            ->all();

        $users = User::find()
            ->where(['company_id' => $user->company_id])
            ->all();

        $agendaItems = AgendaItems::find()
            ->where([
                'company_id' => $user->company_id,
                'meeting_id' => $meeting_id
            ])
            ->all();

        // Force: meeting must belong to this company
        $meeting = Meetings::find()
            ->where([
                'id' => $meeting_id,
                'company_id' => $user->company_id
            ])
            ->one();

        if (!$meeting) {
            throw new \yii\web\ForbiddenHttpException('Unauthorized access');
        }

        // Set default meeting_id
        $model->meeting_id = $meeting_id;

        // Save data
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Action Item created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'companies' => $companies,
            'meetings' => $meetings,
            'users' => $users,
            'agendaItems' => $agendaItems,
            'meeting' => $meeting,
        ]);
    }

public function actionUpdate($id)
{
    $model = $this->findModel($id);
    
    // Check if user has access to this action item (based on company)
    $user = Yii::$app->user->identity;
    if ($model->company_id != $user->company_id) {
        throw new \yii\web\ForbiddenHttpException('You are not authorized to update this action item.');
    }

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Action Item updated successfully.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    // Get related data for the form
    $companies = Company::find()
        ->where(['id' => $user->company_id])
        ->all();

    $meetings = Meetings::find()
        ->where(['company_id' => $user->company_id])
        ->all();

    $users = User::find()
        ->where(['company_id' => $user->company_id])
        ->all();

    $agendaItems = AgendaItems::find()
        ->where(['meeting_id' => $model->meeting_id])
        ->all();

    return $this->render('update', [
        'model' => $model,
        'companies' => $companies,
        'meetings' => $meetings,
        'users' => $users,
        'agendaItems' => $agendaItems,
    ]);
}

    /**
     * Deletes an action item
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to this action item (based on company)
        $user = Yii::$app->user->identity;
        if ($model->company_id != $user->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not authorized to delete this action item.');
        }
        
        $meeting_id = $model->meeting_id;
        $model->delete();
        Yii::$app->session->setFlash('success', 'Action Item deleted successfully.');
        return $this->redirect(['index', 'meeting_id' => $meeting_id]);
    }
    
    /**
     * Finds the ActionItems model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ActionItems the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ActionItems::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested action item does not exist.');
    }
    
}