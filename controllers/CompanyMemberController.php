<?php

namespace app\controllers;

use Yii;
use app\models\CompanyMember;
use app\models\Company;
use app\models\Users;
use app\models\AuthItem;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CompanyMemberController extends Controller
{
    /**
     * Lists all company members.
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => CompanyMember::find()->with(['company', 'user']),
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new company member and assigns a role.
     */
    public function actionCreate()
    {
        $model = new CompanyMember();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Assign role to the user if provided
            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id); // Remove previous roles
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }

            Yii::$app->session->setFlash('success', 'Company member added successfully.');
            return $this->redirect(['index']);
        }

        // Dropdown data
        $companies = Company::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        $users = Users::find()
            ->select(['username', 'id'])
            ->indexBy('id')
            ->column();

        $roles = AuthItem::find()
            ->where(['type' => 1])
            ->select(['name', 'name'])
            ->indexBy('name')
            ->column();

        return $this->render('create', [
            'model' => $model,
            'companies' => $companies,
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    /**
     * Displays details of a single company member.
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Updates an existing company member and reassigns their role.
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Update assigned role
            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }

            Yii::$app->session->setFlash('success', 'Company member updated successfully.');
            return $this->redirect(['index']);
        }

        // Dropdown data
        $companies = Company::find()
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        $users = Users::find()
            ->select(['username', 'id'])
            ->indexBy('id')
            ->column();

        $roles = AuthItem::find()
            ->where(['type' => 1])
            ->select(['name', 'name'])
            ->indexBy('name')
            ->column();

        return $this->render('update', [
            'model' => $model,
            'companies' => $companies,
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    /**
     * Deletes a company member.
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Company member deleted successfully.');
        return $this->redirect(['index']);
    }

    /**
     * Finds the CompanyMember model based on its primary key value.
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = CompanyMember::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested company member does not exist.');
    }
}
