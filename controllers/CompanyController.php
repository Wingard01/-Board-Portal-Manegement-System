<?php

namespace app\controllers;

use Yii;
use app\models\Company;
use app\models\CompanySearch;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;

class CompanyController extends CompanyBaseController
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'dashboard', 'subsidiaries'],
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['add', 'update', 'edit'],
                        'roles' => ['company.create', 'company.update'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['delete'],
                        'roles' => ['company.delete'],
                    ],
                ],
            ],
        ];
    }

    // List all companies (parent + child)
    public function actionIndex()
    {
        $searchModel = new CompanySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $userCompanyId = Yii::$app->session->get('company_id');
            $dataProvider->query->andWhere($userCompanyId ? ['id' => $userCompanyId] : '1=0');
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    // View single company
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->checkCompanyAccess($model->id);

        return $this->render('view', ['model' => $model]);
    }


    // Add a company (parent or child)
    public function actionAdd($parent_id = null)
    {
        $model = new Company();
        $model->parent_id = $parent_id;
        

        if ($model->load(Yii::$app->request->post())) {
            $this->handleCompanyLogo($model);

            if ($model->save()) {
                $this->saveCompanyMembers($model);
                Yii::$app->session->setFlash('success', 'Company added successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('add', [
            'model' => $model,
            'isSubCompany' => $parent_id !== null,
        ]);
    }

    // Update company
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            $this->handleCompanyLogo($model);

            if ($model->save()) {
                $this->saveCompanyMembers($model);
                Yii::$app->session->setFlash('success', 'Company updated successfully.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    /**
     * Handle logo upload for a company
     */
    protected function handleCompanyLogo(Company $model)
    {
        $logo = UploadedFile::getInstance($model, 'logo');
        if ($logo) {
            $filePath = 'uploads/companies/' . time() . '_' . $logo->name;
            if ($logo->saveAs($filePath)) {
                $model->logo = $filePath;
            }
        }
    }

    /**
     * Save company members from memberIds array
     */
    protected function saveCompanyMembers(Company $model)
    {
        \app\models\CompanyMember::deleteAll(['company_id' => $model->id]);

        if (!empty($model->memberIds)) {
            foreach ($model->memberIds as $userId) {
                $cm = new \app\models\CompanyMember([
                    'company_id' => $model->id,
                    'user_id' => $userId,
                ]);
                $cm->save();
            }
        }
    }

    // Edit alias
    public function actionEdit($id)
    {
        return $this->actionUpdate($id);
    }

    // Delete company
    public function actionDelete($id)
    {
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Only system administrators can delete companies.');
        }

        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Company deleted successfully.');
        return $this->redirect(['index']);
    }

    // Dashboard (original code preserved)
    public function actionDashboard($id = null)
    {
        if ($id === null && !Yii::$app->user->identity->isSuperAdmin()) {
            $id = Yii::$app->session->get('company_id');
        }

        if ($id === null) {
            Yii::$app->session->setFlash('error', 'Please select a company to view its dashboard.');
            return $this->redirect(['index']);
        }

        $company = $this->findModel($id);

        $meetingStats = [
            'total' => \app\models\Meetings::find()->where(['company_id' => $company->id])->count(),
            'monthly' => \app\models\Meetings::find()
                ->where(['company_id' => $company->id])
                ->andWhere(['>=', 'start_time', date('Y-m-01')])
                ->count(),
        ];

        $resolutionStats = [
            'pending' => 5,
            'urgent' => 2,
            'approved' => 10,
            'rejected' => 1,
        ];

        $taskStats = [
            'active' => 12,
            'completion_rate' => 75,
        ];

        $committeeStats = [
            'total' => 8,
            'active' => 6,
        ];

        $upcomingMeetings = \app\models\Meetings::find()
            ->where(['company_id' => $company->id])
            ->andWhere(['>=', 'start_time', date('Y-m-d H:i:s')])
            ->orderBy(['start_time' => SORT_ASC])
            ->all();

        $pendingActions = [];
        $recentDocuments = [];
        $committeePerformance = [];

        return $this->render('dashboard', [
            'company' => $company,
            'meetingStats' => $meetingStats,
            'resolutionStats' => $resolutionStats,
            'taskStats' => $taskStats,
            'committeeStats' => $committeeStats,
            'upcomingMeetings' => $upcomingMeetings,
            'pendingActions' => $pendingActions,
            'recentDocuments' => $recentDocuments,
            'committeePerformance' => $committeePerformance,
        ]);
    }

    // Find model with access check
    protected function findModel($id)
    {
        $model = Company::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('The requested company does not exist.');
        }

        $user = Yii::$app->user->identity;
        $userCompanyId = Yii::$app->session->get('company_id');

        // SuperAdmin can view all
        if ($user->isSuperAdmin()) {
            return $model;
        }

        // Accessible companies: own company + parent + children
        $accessibleIds = [$userCompanyId];

        $userCompany = Company::findOne($userCompanyId);
        if ($userCompany) {
            // Add parent if exists
            if ($userCompany->parent_id) {
                $accessibleIds[] = $userCompany->parent_id;
            }
            // Add children
            foreach ($userCompany->subsidiaries as $child) {
                $accessibleIds[] = $child->id;
            }
        }

        if (!in_array($model->id, $accessibleIds)) {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to access this company data.');
        }

        return $model;
    }

    
    public function actionSubsidiaries($id)
    {
        $company = $this->findModel($id); // already handles permissions

        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $company->getSubsidiaries(),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('subsidiaries', [
            'company' => $company,
            'dataProvider' => $dataProvider,
        ]);
    }
}
