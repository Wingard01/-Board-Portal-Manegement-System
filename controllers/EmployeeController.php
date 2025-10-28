<?php

namespace app\controllers;

use Yii;
use app\models\Employee;
use app\models\Departments;
use app\models\Users;
use app\models\Companies;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * EmployeeController handles CRUD for Employee model.
 */
class EmployeeController extends Controller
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

    /** 🔹 List all employees */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Employee::find()->with(['department', 'user', 'company']),
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /** 🔹 View a single employee */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /** 🔹 Create new employee */
    public function actionCreate()
    {
        $model = new Employee();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Employee created successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'departments' => Departments::find()->select(['name', 'id'])->indexBy('id')->column(),
            'users' => Users::find()->select(['username', 'id'])->indexBy('id')->column(),
            'companies' => Companies::find()->select(['name', 'id'])->indexBy('id')->column(),
        ]);
    }

    /** 🔹 Update existing employee */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Employee updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'departments' => Departments::find()->select(['name', 'id'])->indexBy('id')->column(),
            'users' => Users::find()->select(['username', 'id'])->indexBy('id')->column(),
            'companies' => Companies::find()->select(['name', 'id'])->indexBy('id')->column(),
        ]);
    }

    /** 🔹 Delete an employee */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('info', 'Employee deleted.');
        return $this->redirect(['index']);
    }

    /** 🔹 Helper: find model */
    protected function findModel($id)
    {
        if (($model = Employee::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested employee does not exist.');
    }
}
