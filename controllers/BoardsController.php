<?php

namespace app\controllers;

use Yii;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;
use app\models\Boards;
use app\models\Company;
use app\controllers\CompanyBaseController;
use yii\helpers\ArrayHelper;

class BoardsController extends CompanyBaseController
{
    /**
     * CREATE PAGE (form wrapper)
     */
    public function actionCreate()
    {
        return $this->render('create');
    }

    /**
     * ADD BOARD (create & save)
     */
    public function actionAdd()
{
    $model = new Boards();

    // Fetch all companies where user has board.create permission
    $userId = Yii::$app->user->id;

    // Example: using a helper method to get allowed companies
    $allowedCompanies = Company::getUserAllowedCompanies($userId, 'board.create');

    // Prepare dropdown data
    $companyList = ArrayHelper::map($allowedCompanies, 'id', 'name');

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Board created successfully.');
        
        // Always pass 'next' => 'committee' to continue the workflow
        return $this->redirect([
            'board-members/add',
            'board_id' => $model->id,
            'next' => 'committee'  // This tells board-members to continue to committee
        ]);
    }

    return $this->render('add', [
        'model' => $model,
        'companyList' => $companyList,
    ]);
}
    public function actionNextStep($board_id)
    {
        $board = Boards::findOne($board_id);
        if (!$board) {
            Yii::$app->session->setFlash('error', 'Board not found.');
            return $this->redirect(['index']);
        }

        return $this->render('next-step', [
            'board' => $board
        ]);
    }

    /**
     * UPDATE BOARD
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has permission to edit this board
        $userId = Yii::$app->user->id;
        
        // Get accessible companies for the user
        $allowedCompanies = Company::getUserAllowedCompanies($userId, 'board.update');
        
        // Prepare dropdown data
        $companyList = ArrayHelper::map($allowedCompanies, 'id', 'name');

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Board updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('edit', [
            'model' => $model,
            'companyList' => $companyList,
        ]);
    }

    /**
     * LIST BOARDS (company-based + parent-child logic)
     */
    public function actionIndex()
    {
        $currentUser = Yii::$app->user->identity;

        if ($currentUser->isSuperAdmin()) {
            // Superadmin sees all boards
            $query = Boards::find();
        } else {
            $companyId = Yii::$app->session->get('company_id');
            if (!$companyId) {
                Yii::$app->session->setFlash('error', 'No company selected.');
                return $this->redirect(['site/index']);
            }

            // Fetch parent + child company IDs
            $childCompanyIds = Company::find()
                ->select('id')
                ->where(['parent_id' => $companyId])
                ->column();

            $allowedCompanies = array_merge([$companyId], $childCompanyIds);

            // Filter boards by allowed companies
            $query = Boards::find()->where(['company_id' => $allowedCompanies]);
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
     * SUPERADMIN - VIEW ALL BOARDS FROM ALL COMPANIES
     */
    public function actionAllBoards()
    {
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            Yii::$app->session->setFlash('error', 'Access denied.');
            return $this->redirect(['index']);
        }

        $query = Boards::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('all-boards', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * DELETE BOARD
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();

        Yii::$app->session->setFlash('success', 'Board deleted.');
        return $this->redirect(['index']);
    }

    /**
     * FIND MODEL
     */
    protected function findModel($id)
    {
        if (($model = Boards::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested board does not exist.');
    }

    public function actionView($id)
{
    $model = Boards::findOne($id);

    if (!$model) {
        throw new NotFoundHttpException('Board not found.');
    }

    return $this->render('view', [
        'model' => $model,
    ]);
}

}
