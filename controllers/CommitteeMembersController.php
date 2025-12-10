<?php

namespace app\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\models\CommitteeMembers;
use app\models\Committees;
use app\models\Boards;
use app\models\Users;
use app\models\AuthItem;
use app\models\Company;

class CommitteeMembersController extends CompanyBaseController
{
    /**
     * LIST COMMITTEE MEMBERS
     */
    public function actionIndex($committee_id = null)
    {
        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);

        $query = CommitteeMembers::find()
            ->joinWith(['committee c', 'committee.board b'])
            ->andWhere(['b.company_id' => $companyIds]);

        if ($committee_id) {
            $query->andWhere(['committee_id' => $committee_id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['joined_at' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'committee_id' => $committee_id,
        ]);
    }

    /**
     * ADD COMMITTEE MEMBER
     */
    public function actionAdd($committee_id = null, $next = null)
    {
        $model = new CommitteeMembers();
        $model->committee_id = $committee_id;

        $companyId = Yii::$app->session->get('company_id');

        /** Committees List */
        if ($committee_id) {
            $committee = Committees::findOne($committee_id);
            $committees = $committee ? [$committee_id => $committee->name] : [];
        } else {
            $committees = Committees::find()
                ->joinWith('board b')
                ->where(['b.company_id' => $companyId])
                ->select(['committees.name', 'committees.id'])
                ->indexBy('id')
                ->column();
        }

        /** Users List */
        $users = Users::find()
            ->where(['company_id' => $companyId])
            ->select(['username', 'id'])
            ->indexBy('id')
            ->column();

        /** RBAC Roles */
        $roles = AuthItem::find()
            ->where(['type' => 1])
            ->select(['name', 'name'])
            ->indexBy('name')
            ->column();

        /** SAVE */
        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) Yii::$app->authManager->assign($role, $model->user_id);
            }

            Yii::$app->session->setFlash('success', 'Committee member added successfully.');

            if ($next === 'finish') {
                return $this->redirect(['boards/index']);
            }

            return $this->refresh();
        }

        return $this->render('add', [
            'model'       => $model,
            'committees'  => $committees,
            'users'       => $users,
            'roles'       => $roles,
            'next'        => $next,
        ]);
    }


    /**
     * EDIT COMMITTEE MEMBER
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);
        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);

        if (!in_array($model->committee->board->company_id, $companyIds)) {
            throw new ForbiddenHttpException('You are not allowed to edit this member.');
        }

        $committees = Committees::find()
            ->joinWith('board b')
            ->where(['b.company_id' => $companyIds])
            ->select(['committees.name', 'committees.id'])
            ->indexBy('id')
            ->column();

        $users = Users::find()
            ->where(['company_id' => $companyIds])
            ->select(['username', 'id'])
            ->indexBy('id')
            ->column();

        $roles = AuthItem::find()
            ->where(['type' => 1])
            ->select(['name', 'name'])
            ->indexBy('name')
            ->column();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            if ($model->role) {
                Yii::$app->authManager->revokeAll($model->user_id);
                $role = Yii::$app->authManager->getRole($model->role);
                if ($role) {
                    Yii::$app->authManager->assign($role, $model->user_id);
                }
            }

            Yii::$app->session->setFlash('success', 'Committee member updated successfully.');
            return $this->redirect(['index', 'committee_id' => $model->committee_id]);
        }

        return $this->render('edit', [
            'model'      => $model,
            'committees' => $committees,
            'users'      => $users,
            'roles'      => $roles,
        ]);
    }


    /**
     * DELETE COMMITTEE MEMBER
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $committee_id = $model->committee_id;

        $model->delete();
        Yii::$app->session->setFlash('success', 'Committee member deleted successfully.');

        return $this->redirect(['index', 'committee_id' => $committee_id]);
    }


    /**
     * FIND MODEL
     */
    protected function findModel($id)
    {
        if (($model = CommitteeMembers::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Committee member not found.');
    }


    /**
     * ACCESSIBLE COMPANY TREE
     */
    protected function getAccessibleCompanyIds($companyId)
    {
        $ids = [$companyId];

        $children = Company::find()
            ->where(['parent_id' => $companyId])
            ->select('id')
            ->column();

        if ($children) {
            $ids = array_merge($ids, $children);
        }

        return $ids;
    }
}
