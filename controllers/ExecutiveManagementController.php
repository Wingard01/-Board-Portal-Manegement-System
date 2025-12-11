<?php

namespace app\controllers;

use Yii;
use app\models\ExecutiveManagement;
use app\models\ExecutiveManagementSearch;
use app\models\Users;
use app\models\Departments;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;

class ExecutiveManagementController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update', 'delete', 'get-users', 'get-departments'],
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new ExecutiveManagementSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $model = new ExecutiveManagement();
        $model->is_active = true;

        $usersList = $this->getUsersList();
        $departmentsList = $this->getDepartmentsList();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Executive created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'usersList' => $usersList,
            'departmentsList' => $departmentsList,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $usersList = $this->getUsersList();
        $departmentsList = $this->getDepartmentsList();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Executive updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'usersList' => $usersList,
            'departmentsList' => $departmentsList,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->is_active = false;
        $model->end_date = date('Y-m-d');
        $model->save(false);

        Yii::$app->session->setFlash('success', 'Executive removed successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = ExecutiveManagement::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested executive does not exist.');
    }

    // Helper methods

    protected function getUsersList()
    {
        return ArrayHelper::map(
            Users::find()->orderBy(['first_name' => SORT_ASC])->all(),
            'id',
            function($user) {
                $fullName = trim($user->first_name . ' ' . $user->last_name);
                return !empty($fullName) ? $fullName : $user->username;
            }
        );
    }

    protected function getDepartmentsList()
    {
        return ArrayHelper::map(
            Departments::find()->orderBy(['name' => SORT_ASC])->all(),
            'id',
            'name'
        );
    }
}
