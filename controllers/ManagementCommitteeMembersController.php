<?php

namespace app\controllers;

use Yii;
use app\models\ManagementCommitteeMembers;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class ManagementCommitteeMembersController extends   Controller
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
     * Lists all members for the current company
     */
    public function actionIndex()
    {
        $companyId = Yii::$app->session->get('company_id');

        $dataProvider = new ActiveDataProvider([
            'query' => ManagementCommitteeMembers::find()
                ->with(['committee', 'user'])
                ->where(['company_id' => $companyId]),
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single member
     */
    public function actionView($id) 
    {
        $model = $this->findModel($id);

        // Ensure the member belongs to current company
        $this->checkCompany($model);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new member and assigns it to current company
     */
  public function actionCreate()
{
    $model = new ManagementCommitteeMembers();
    $companyId = Yii::$app->session->get('company_id');

    // Get only users of this company
    $users = \yii\helpers\ArrayHelper::map(
    \app\models\User::find()
        ->where(['company_id' => $companyId]) // only users of this company
        ->all(),
    'id',
    'fullname'
);


    // Get only committees of this company
    $committees = \yii\helpers\ArrayHelper::map(
        \app\models\ManagementCommittee::find()->where(['company_id' => $companyId])->all(),
        'id',
        'name'
    );

    if ($model->load(Yii::$app->request->post())) {
        $model->company_id = $companyId; // assign current company
        if ($model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }
    }

    return $this->render('create', [
        'model' => $model,
        'users' => $users,
        'committees' => $committees,
    ]);
}

    /**
     * Updates a member
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $this->checkCompany($model);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes a member
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->checkCompany($model);

        $model->delete();
        return $this->redirect(['index']);
    }

    /**
     * Finds a member by ID
     */
    protected function findModel($id)
    {
        if (($model = ManagementCommitteeMembers::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException("Record not found.");
    }

    /**
     * Checks if the model belongs to the current company
     */
    protected function checkCompany($model)
    {
        $companyId = Yii::$app->session->get('company_id');
        if ($model->company_id != $companyId) {
            throw new NotFoundHttpException("You do not have access to this record.");
        }
    }
}
