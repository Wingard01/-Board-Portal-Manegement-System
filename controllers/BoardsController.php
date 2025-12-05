<?php

namespace app\controllers;

use app\models\Boards;
use Yii;
use yii\web\NotFoundHttpException;
use app\controllers\CompanyBaseController;

class BoardsController extends CompanyBaseController
{
    public function actionCreate()
    {
        return $this->render('create');
    }

    public function actionAdd()
{
    $model = new Boards();

    // Determine user context
    $context = \app\components\UserContextHelper::getCurrentContext();

    // Branches cannot create boards
    if ($context['type'] === 'branch') {
        Yii::$app->session->setFlash('error', 'Branches cannot create boards.');
        return $this->redirect(['index']);
    }

    // Check if a board already exists for this company or group
    if ($context['type'] === 'company') {
        $exists = Boards::find()->where(['company_id' => $context['id']])->exists();
        if ($exists) {
            Yii::$app->session->setFlash('warning', 'This company already has a board.');
            return $this->redirect(['index']);
        }
        $model->company_id = $context['id'];
    }

    if ($context['type'] === 'group') {
        $exists = Boards::find()->where(['group_id' => $context['id']])->exists();
        if ($exists) {
            Yii::$app->session->setFlash('warning', 'This group already has a board.');
            return $this->redirect(['index']);
        }
        $model->group_id = $context['id'];
    }

    // Load post data
    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Board created successfully.');
        return $this->redirect(['index']);
    }

    return $this->render('add', [
        'model' => $model,
    ]);
}

    


    public function actionEdit($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Board updated successfully.');
            return $this->redirect(['boards/index', 'id' => $model->id]);
        }

        return $this->render('edit', [
            'model' => $model,
        ]);
    }

    // Duplicate findModel method removed.


    public function actionIndex()
    {
        $query = null;
    
        if (Yii::$app->user->identity->isSuperAdmin()) {
            // Superadmin sees all boards
            $query = \app\models\Boards::find();
        } else {
            // Regular user → only their company boards
            $companyId = Yii::$app->session->get('company_id');
    
            if (!$companyId) {
                Yii::$app->session->setFlash('error', 'No company associated with your account.');
                return $this->redirect(['site/index']);
            }
    
            $query = \app\models\Boards::find()->where(['company_id' => $companyId]);
        }
    
        // ✅ Convert query into data provider for GridView
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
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
    
    public function actionAllBoards()
{
    // Only allow superadmin / global user
    if (!Yii::$app->user->identity->isSuperAdmin()) {
        Yii::$app->session->setFlash('error', 'You do not have permission to access all boards.');
        return $this->redirect(['index']);
    }

    // Global user → sees ALL boards from all companies
    $query = \app\models\Boards::find();

    $dataProvider = new \yii\data\ActiveDataProvider([
        'query' => $query,
        'pagination' => [
            'pageSize' => 10,
        ],
        'sort' => [
            'defaultOrder' => ['id' => SORT_DESC],
        ],
    ]);

    return $this->render('all-boards', [
        'dataProvider' => $dataProvider,
    ]);
}

   
   
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        // Delete the board
        $model->delete();

        // Redirect to the index page
        return $this->redirect(['index']);
    }

    /**
     * Finds the Boards model based on its primary key value.
     * @param integer $id
     * @return Boards the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Boards::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested board does not exist.');
    }
}