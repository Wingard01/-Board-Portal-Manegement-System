<?php

namespace app\controllers;

use Yii;
use app\models\CommitteeMembers;
use app\models\Committees;
use app\models\Users;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\AuthItem;
use yii\data\ActiveDataProvider;

class CommitteeMembersController extends CompanyBaseController
{public function actionIndex($committee_id = null)
{
    $query = CommitteeMembers::find();

    if ($committee_id) {
        $query->where(['committee_id' => $committee_id]);
    }

    // Use data provider for pagination and sorting
    $dataProvider = new ActiveDataProvider([
        'query' => $query,
        'pagination' => [
            'pageSize' => 10, // you can adjust
        ],
        'sort' => [
            'defaultOrder' => ['id' => SORT_DESC],
        ],
    ]);

    return $this->render('index', [
        'dataProvider' => $dataProvider,
    ]);
}

    public function actionAdd($committee_id = null)
{
    $model = new CommitteeMembers();
    $user = Yii::$app->user->identity;

    if ($committee_id) {
        $model->committee_id = $committee_id;
    }

    // Automatically set company_id for non-superadmins
    if (!$user->isSuperAdmin()) {
        $model->company_id = $user->company_id;
    }

    if ($model->load(Yii::$app->request->post())) {
        // Ensure company_id is set
        if (empty($model->company_id)) {
            $model->company_id = $user->company_id;
        }

        if ($model->save()) {
            // Assign role to the user
            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }

            Yii::$app->session->setFlash('success', 'Committee member added successfully.');
            return $this->redirect(['index', 'committee_id' => $model->committee_id]);
        } else {
            Yii::$app->session->setFlash('error', 'Failed to save member. Please check the form inputs.');
        }
    }

    // SuperAdmin can see all committees and users
    if ($user->isSuperAdmin()) {
        $committees = Committees::find()->select(['name', 'id'])->indexBy('id')->column();
        $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
    } else {
        // Regular users: show only committees and users from their company
        $committees = Committees::find()
            ->where(['company_id' => $user->company_id])
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        $users = Users::find()
            ->where(['company_id' => $user->company_id])
            ->select(['username', 'id'])
            ->indexBy('id')
            ->column();
    }

    $roles = AuthItem::find()
        ->where(['type' => 1])
        ->select(['name', 'name'])
        ->indexBy('name')
        ->column();

    return $this->render('add', [
        'model' => $model,
        'committees' => $committees,
        'users' => $users,
        'roles' => $roles,
    ]);
}


    public function actionEdit($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Update role
            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }
            return $this->redirect(['index', 'committee_id' => $model->committee_id]);
        }

        $committees = Committees::find()->select(['name', 'id'])->indexBy('id')->column();
        $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
        $roles = AuthItem::find()->where(['type' => 1])->select(['name', 'name'])->indexBy('name')->column();
        
        return $this->render('edit', [
            'model' => $model,
            'committees' => $committees,
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $committee_id = $model->committee_id;
        $model->delete();
        return $this->redirect(['index', 'committee_id' => $committee_id]);
    }

    protected function findModel($id)
    {
        if (($model = CommitteeMembers::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Committee member not found.');
    }
}
