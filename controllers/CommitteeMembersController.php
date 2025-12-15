<?php

namespace app\controllers;

use Yii;
use app\models\CommitteeMembers;
use app\models\Committees;
use app\models\Users;
use app\models\AuthItem;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;

class CommitteeMembersController extends Controller
{
    /**
     * List committee members
     */
    public function actionIndex($committee_id = null)
    {
        $user = Yii::$app->user->identity;

        $query = CommitteeMembers::find();

        // 🔒 Restrict by company for non-superadmins
        if (!$user->isSuperAdmin()) {
            $query->andWhere(['company_id' => $user->company_id]);
        }

        if ($committee_id) {
            $query->andWhere(['committee_id' => $committee_id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Add committee member
     */
    public function actionAdd($committee_id = null)
    {
        $model = new CommitteeMembers();
        $user = Yii::$app->user->identity;

        if ($committee_id) {
            $model->committee_id = $committee_id;
        }

        if ($model->load(Yii::$app->request->post())) {

            // 🔒 Force company_id
            if (!$user->isSuperAdmin()) {
                $model->company_id = $user->company_id;
            }

            /**
             * 🔐 SECURITY CHECKS
             */

            // Ensure committee belongs to same company
            if (!$user->isSuperAdmin()) {
                $validCommittee = Committees::find()
                    ->where([
                        'id' => $model->committee_id,
                        'company_id' => $user->company_id,
                    ])
                    ->exists();

                if (!$validCommittee) {
                    $model->addError('committee_id', 'Invalid committee selected.');
                }

                // Ensure user belongs to same company
                $validUser = Users::find()
                    ->where([
                        'id' => $model->user_id,
                        'company_id' => $user->company_id,
                    ])
                    ->exists();

                if (!$validUser) {
                    $model->addError('user_id', 'Invalid user selected.');
                }
            }

            // Prevent duplicate members
            $exists = CommitteeMembers::find()
                ->where([
                    'committee_id' => $model->committee_id,
                    'user_id' => $model->user_id,
                ])
                ->exists();

            if ($exists) {
                $model->addError('user_id', 'This user is already a member of this committee.');
            }

            if (!$model->hasErrors() && $model->save()) {

                // Assign RBAC role
                if ($model->role) {
                    Yii::$app->authManager->revokeAll($model->user_id);
                    $role = Yii::$app->authManager->getRole($model->role);
                    if ($role) {
                        Yii::$app->authManager->assign($role, $model->user_id);
                    }
                }

                Yii::$app->session->setFlash('success', 'Committee member added successfully.');
                return $this->redirect(['index', 'committee_id' => $model->committee_id]);
            }
        }

        /**
         * Dropdown data
         */
        if ($user->isSuperAdmin()) {

            $committees = Committees::find()
                ->select(['name', 'id'])
                ->indexBy('id')
                ->column();

            $users = Users::find()
                ->select(['username', 'id'])
                ->indexBy('id')
                ->column();

        } else {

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

    /**
     * Edit committee member
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        // 🔒 Prevent editing other companies
        if (!$user->isSuperAdmin() && $model->company_id != $user->company_id) {
            throw new NotFoundHttpException('Access denied.');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }

            return $this->redirect(['index', 'committee_id' => $model->committee_id]);
        }

        if ($user->isSuperAdmin()) {
            $committees = Committees::find()->select(['name', 'id'])->indexBy('id')->column();
            $users = Users::find()->select(['username', 'id'])->indexBy('id')->column();
        } else {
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

        return $this->render('edit', [
            'model' => $model,
            'committees' => $committees,
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    /**
     * Delete committee member
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        if (!$user->isSuperAdmin() && $model->company_id != $user->company_id) {
            throw new NotFoundHttpException('Access denied.');
        }

        $committee_id = $model->committee_id;
        $model->delete();

        return $this->redirect(['index', 'committee_id' => $committee_id]);
    }

    /**
     * Find model
     */
    protected function findModel($id)
    {
        if (($model = CommitteeMembers::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Committee member not found.');
    }
}
