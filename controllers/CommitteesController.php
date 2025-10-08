<?php

namespace app\controllers;

use Yii;
use app\models\Committees;
use app\models\CommitteeMembers;
use app\models\Companies;
use app\models\Company;
use app\models\Departments;
use app\models\Users;
use app\models\Roles;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CommitteesController extends Controller
{
    /**
     * List all committees
     */
    public function actionIndex()
    {
        $committees = Committees::find()->all();
        return $this->render('index', ['committees' => $committees]);
    }

    /**
     * Add a new committee
     */
    public function actionAdd()
    {
        $model = new Committees();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        $companies = Company::find()->select(['name', 'id'])->indexBy('id')->column();
        $departments = Departments::find()->select(['name', 'id'])->indexBy('id')->column();

        return $this->render('add', [
            'model' => $model,
            'companies' => $companies,
            'departments' => $departments,
        ]);
    }

    /**
     * Edit a committee
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        $companies = Company::find()->select(['name', 'id'])->indexBy('id')->column();
        $departments = Departments::find()->select(['name', 'id'])->indexBy('id')->column();

        return $this->render('edit', [
            'model' => $model,
            'companies' => $companies,
            'departments' => $departments,
        ]);
    }

    /**
     * Delete a committee
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    /**
     * Helper to find a committee
     */
    protected function findModel($id)
    {
        if (($model = Committees::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Committee not found.');
    }
}
