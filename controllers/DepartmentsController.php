<?php

namespace app\controllers;

use Yii;
use app\models\Departments;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class DepartmentsController extends Controller
{
    /**
     * Creates a new Department.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * Otherwise, it will render the create form again.
     */

       
   public function behaviors()
{
    return [
        'access' => [
            'class' => \yii\filters\AccessControl::class,
            'only' => ['all-departments', 'add-department', 'update', 'delete'],
            'rules' => [
                [
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => function ($rule, $action) {
                        return Yii::$app->user->can('department.view') || Yii::$app->user->can('superadmin');
                    },
                ],
            ],
            'denyCallback' => function ($rule, $action) {
                return Yii::$app->response->redirect(['site/index']);
            },
        ],
    ];
}



    public function actionAddDepartment()
    {
        $model = new Departments();

        // Set default audit values
        $model->created_by = Yii::$app->user->id ?? null;
        $model->updated_by = Yii::$app->user->id ?? null;
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Department created successfully.');
            return $this->redirect(['departments/all-departments', 'id' => $model->id]);
        }

        return $this->render('add-department', [
            'model' => $model,
        ]);
    }

    public function actionAllDepartments()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Departments::find(),
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ]
            ],
        ]);

        return $this->render('all-departments', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionUpdateDepartment($id)
    {
        $model = $this->findModel($id);
        $model->updated_by = Yii::$app->user->id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Department updated successfully!');
            return $this->redirect(['departments/all-departments']);
        }

        return $this->render('update-department', [
            'model' => $model,
        ]);
    }


    // Delete Department
    public function actionDeleteDepartment($id)
    {
        $model = $this->findModel($id);

        // Option 1: Hard delete
        $model->delete();

        // Option 2: Soft delete (optional)
        // $model->status = 'Inactive';
        // $model->save(false);

        return $this->redirect(['departments/all-departments']);
    }

    // Helper function to find a department or throw 404
    protected function findModel($id)
    {
        if (($model = Departments::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested department does not exist.');
    }
}
