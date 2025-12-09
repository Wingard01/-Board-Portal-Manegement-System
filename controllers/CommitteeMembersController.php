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
        $ctx = $this->context;

        $companyIds = $this->getAccessibleCompanyIds($ctx['id']);

        $query = CommitteeMembers::find()->joinWith(['committee c', 'committee.board b']);

        // Filter by company tree
        $query->andWhere(['b.company_id' => $companyIds]);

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
    $model->company_id = Yii::$app->session->get('company_id');

    $users = Users::find()
        ->where(['company_id' => $model->company_id])
        ->select(['username', 'id'])
        ->indexBy('id')
        ->column();

    $roles = AuthItem::find()->where(['type' => 1])->select(['name', 'name'])->indexBy('name')->column();

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        if ($model->role) {
            Yii::$app->authManager->revokeAll($model->user_id);
            $role = Yii::$app->authManager->getRole($model->role);
            if ($role) Yii::$app->authManager->assign($role, $model->user_id);
        }

        Yii::$app->session->setFlash('success', 'Committee member added successfully.');

        // Final step: redirect to boards index
        return $this->redirect(['boards/index']);
    }

    return $this->render('add', [
        'model' => $model,
        'users' => $users,
        'roles' => $roles,
    ]);
}


    /**
     * EDIT COMMITTEE MEMBER
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);
        $ctx = $this->context;
        $companyIds = $this->getAccessibleCompanyIds($ctx['id']);

        // Block access if outside company tree
        if (!in_array($model->committee->board->company_id, $companyIds)) {
            throw new ForbiddenHttpException('You are not allowed to edit this member.');
        }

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

        return $this->render('edit', [
            'model' => $model,
            'committees' => $committees,
            'users' => $users,
            'roles' => $roles,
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
     * Get all accessible company IDs (self + children)
     */
    protected function getAccessibleCompanyIds($companyId)
    {
        $ids = [$companyId];
        $children = Company::find()->where(['parent_id' => $companyId])->select('id')->column();
        if ($children) {
            $ids = array_merge($ids, $children);
        }
        return $ids;
    }
}
