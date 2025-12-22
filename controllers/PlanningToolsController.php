<?php
namespace app\controllers;

use Yii;
use app\models\PlanningTools;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;

class PlanningToolsController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    // Company Admin routes
                    [
                        'actions' => ['index', 'create', 'view', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['planning-tool.manage'], // Company admins have this
                    ],
                    // Super Admin routes (all tools)
                    [
                        'actions' => ['all-tools', 'add-tool' , 'index', 'create', 'view', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['superadmin','admin'],
                    ],
                ],
            ],
        ];
    }

    /**
     * ACTION FOR COMPANY ADMINS - Shows only their company planning tools
     */
    public function actionIndex()
    {
        $currentUser = Yii::$app->user->identity;
        $query = PlanningTools::find();

        // Filter by company for non-superadmins
        if (!$currentUser->isSuperAdmin()) {
            $query->andWhere(['company_id' => $currentUser->company_id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'currentUser' => $currentUser,
        ]);
    }

    /**
     * ACTION FOR COMPANY ADMINS - Create planning tools for their company
     */
    public function actionCreate()
    {
        $model = new PlanningTools();
        $currentUser = Yii::$app->user->identity;

        if ($model->load(Yii::$app->request->post())) {
            // Auto-set company for company admins
            if (!$currentUser->isSuperAdmin()) {
                $model->company_id = $currentUser->company_id;
            }

            $model->created_by = $currentUser->id;
            $model->updated_by = $currentUser->id;

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Planning tool created successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'currentUser' => $currentUser,
        ]);
    }

    /**
     * ACTION FOR SUPER ADMINS - View all planning tools across companies
     */
    public function actionAllTools()
    {
        $query = PlanningTools::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('all-tools', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * ACTION FOR SUPER ADMINS - Add planning tools with company selection
     */
    public function actionAddTool()
    {
        $model = new PlanningTools();
        $currentUser = Yii::$app->user->identity;

        if ($model->load(Yii::$app->request->post())) {
            $model->created_by = $currentUser->id;
            $model->updated_by = $currentUser->id;

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Planning tool created successfully.');
                return $this->redirect(['all-tools']);
            }
        }

        return $this->render('add-tool', [
            'model' => $model,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $currentUser = Yii::$app->user->identity;

        // Security check: Company admins can only view their company tools
        if (!$currentUser->isSuperAdmin() && $model->company_id != $currentUser->company_id) {
            throw new \yii\web\ForbiddenHttpException('You can only view planning tools in your company.');
        }

        return $this->render('view', [
            'model' => $model,
            'currentUser' => $currentUser,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $currentUser = Yii::$app->user->identity;

        // Security check: Company admins can only update their company tools
        if (!$currentUser->isSuperAdmin() && $model->company_id != $currentUser->company_id) {
            throw new \yii\web\ForbiddenHttpException('You can only update planning tools in your company.');
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->updated_by = Yii::$app->user->id;
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Planning tool updated successfully.');
                
                // Redirect based on user type
                if ($currentUser->isSuperAdmin()) {
                    return $this->redirect(['all-tools']);
                } else {
                    return $this->redirect(['index']);
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
            'currentUser' => $currentUser,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $currentUser = Yii::$app->user->identity;

        // Security check: Company admins can only delete their company tools
        if (!$currentUser->isSuperAdmin() && $model->company_id != $currentUser->company_id) {
            throw new \yii\web\ForbiddenHttpException('You can only delete planning tools in your company.');
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Planning tool deleted successfully.');
        
        // Redirect based on user type
        if ($currentUser->isSuperAdmin()) {
            return $this->redirect(['all-tools']);
        } else {
            return $this->redirect(['index']);
        }
    }

    protected function findModel($id)
    {
        if (($model = PlanningTools::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }
}