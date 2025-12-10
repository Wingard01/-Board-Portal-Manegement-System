<?php

namespace app\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;

use app\models\Committees;
use app\models\Boards;
use app\models\Company;

class CommitteesController extends CompanyBaseController
{
    /**
     * LIST COMMITTEES (Parent sees child committees)
     */
    public function actionIndex()
    {
        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);

        $query = Committees::find()
            ->joinWith(['board b'])
            ->where(['b.company_id' => $companyIds])
            ->orderBy(['committees.id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * VIEW COMMITTEE
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);

        if (!in_array($model->board->company_id, $companyIds)) {
            throw new ForbiddenHttpException('You are not allowed to view this committee.');
        }

        return $this->render('view', ['model' => $model]);
    }

    /**
     * CREATE COMMITTEE (Only boards in accessible companies)
     */
    public function actionCreate($board_id = null, $next = null)
    {
        $model = new Committees();
        $model->board_id = $board_id;

        // Company info
        $company_id = Yii::$app->session->get('company_id');
        $companyName = Yii::$app->session->get('company_name');
        $isSuperAdmin = Yii::$app->user->identity->isSuperAdmin();

        $model->company_id = $company_id;

        // Boards of this company + child companies
        $accessibleCompanyIds = $this->getAccessibleCompanyIds($company_id);
        $boards = Boards::find()
            ->where(['company_id' => $accessibleCompanyIds])
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

            $companyList = Company::find()
            ->where(['id' => $accessibleCompanyIds]) // parent + self + children
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();

        // Save
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Committee created successfully.');

            if ($next === 'committee-members') {
                return $this->redirect([
                    'committee-members/add',
                    'committee_id' => $model->id,
                    'next' => 'finish'
                ]);
            }

            return $this->redirect(['committee-members/add']);
        }

        return $this->render('create', [
            'model' => $model,
            'boards' => $boards,
            'company_id' => $company_id,
            'companyName' => $companyName,
            'isSuperAdmin' => $isSuperAdmin,
            'next' => $next,
            'companyList' => $companyList,
        ]);
    }

    /**
     * UPDATE COMMITTEE (Only accessible boards)
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);

        if (!in_array($model->board->company_id, $companyIds)) {
            throw new ForbiddenHttpException('You cannot edit this committee.');
        }

        // Boards to select from (in tree)
        $boards = Boards::find()
            ->where(['company_id' => $companyIds])
            ->select(['name', 'id'])
            ->indexBy('id')
            ->column();




        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Committee updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'boards' => $boards,

        ]);
    }

    /**
     * DELETE COMMITTEE
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        $companyId = Yii::$app->session->get('company_id');
        $companyIds = $this->getAccessibleCompanyIds($companyId);

        if (!in_array($model->board->company_id, $companyIds)) {
            throw new ForbiddenHttpException('You cannot delete this committee.');
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Committee deleted successfully.');
        return $this->redirect(['index']);
    }

    /**
     * FIND MODEL
     */
    protected function findModel($id)
    {
        if (($model = Committees::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Committee not found.');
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
