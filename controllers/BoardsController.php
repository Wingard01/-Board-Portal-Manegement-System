<?php
namespace app\controllers;
use Yii;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;
use app\models\Boards;
use app\models\Company;
use app\controllers\CompanyBaseController;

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
    
        // Current company context
        $companyId = Yii::$app->session->get('company_id');
        if (!$companyId) {
            Yii::$app->session->setFlash('error', 'No company selected.');
            return $this->redirect(['index']);
        }
    
        $model->company_id = $companyId;
    
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Board created successfully.');
    
            // Go to add board members
            return $this->redirect(['board-members/add', 'board_id' => $model->id, 'next' => 'committee']);
        }
    
        return $this->render('add', ['model' => $model]);
    }
    

    /**
     * UPDATE BOARD
     */
    public function actionEdit($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Board updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('edit', [
            'model' => $model,
        ]);
    }

    /**
     * LIST BOARDS (company-based + parent-child logic)
     */
    public function actionIndex()
    {
        // Superadmin → sees ALL boards
        if (Yii::$app->user->identity->isSuperAdmin()) {
            $query = Boards::find();
        } else {
            $companyId = Yii::$app->session->get('company_id');

            if (!$companyId) {
                Yii::$app->session->setFlash('error', 'No company selected.');
                return $this->redirect(['site/index']);
            }

            // Get parent + child companies recursively
            $companyIds = Company::getAllChildCompanyIds($companyId);

            // User sees boards for ALL allowed companies
            $query = Boards::find()->where(['company_id' => $companyIds]);
        }

        // Prepare data provider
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
}
