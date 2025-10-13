<?php

namespace app\controllers;

use Yii;
use app\models\CommitteeMembers;
use app\models\Committees;
use app\models\Users;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\AuthItem;

class CommitteeMembersController extends Controller
{
    public function actionIndex($committee_id = null)
    {
        $query = CommitteeMembers::find();
        if ($committee_id) {
            $query->where(['committee_id' => $committee_id]);
        }
        $members = $query->all();

        return $this->render('index', [
            'members' => $members,
        ]);
    }

    public function actionAdd($committee_id = null)
    {
        $model = new CommitteeMembers();

        if ($committee_id) {
            $model->committee_id = $committee_id;
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Assign role to the user
            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id); // Remove old roles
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
