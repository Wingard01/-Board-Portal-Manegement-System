<?php
namespace app\controllers;

use Yii;
use app\models\Company;
use app\models\CompanySearch;
// Remove: use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;

class CompanyController extends CompanyBaseController  // ← Extend CompanyBaseController instead of Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'dashboard'],
                        'roles' => ['@'], // Any authenticated user
                    ],
                    [
                        'allow' => true,
                        'actions' => ['add', 'create'],
                        'roles' => ['company.create'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update', 'edit'],
                        'roles' => ['company.update'],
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

    public function actionIndex()
    {
        // Use the company-filtered query from CompanyBaseController
        $searchModel = new CompanySearch();
        
        // For regular users, they should only see their own company
        // For super admin, they see all companies
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        // Apply company filter for regular users
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $userCompanyId = Yii::$app->session->get('company_id');
            if ($userCompanyId) {
                $dataProvider->query->andWhere(['id' => $userCompanyId]);
            } else {
                // If regular user has no company, show empty result
                $dataProvider->query->andWhere('1=0');
            }
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to this company
        $this->checkCompanyAccess($model->id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionAdd()
    {
        // Only super admin can add companies
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Only system administrators can create new companies.');
        }
    
        $model = new \app\models\Company();
    
        // Prepare members array for the form
        $members = Yii::$app->request->post('Company')['memberIds'] ?? [];
    
        if ($model->load(Yii::$app->request->post())) {
    
            // Handle logo upload
            $model->logo = \yii\web\UploadedFile::getInstance($model, 'logo');
            if ($model->logo) {
                $filePath = 'uploads/companies/' . time() . '_' . $model->logo->name;
                if ($model->logo->saveAs($filePath)) {
                    $model->logo = $filePath;
                } else {
                    Yii::$app->session->setFlash('error', 'Logo upload failed.');
                }
            }
    
            if ($model->save()) {
                // Sync members
                \app\models\CompanyMember::deleteAll(['company_id' => $model->id]);
    
                if (!empty($model->memberIds)) {
                    foreach ($model->memberIds as $userId) {
                        $cm = new \app\models\CompanyMember();
                        $cm->company_id = $model->id;
                        $cm->user_id = $userId;
                        $cm->created_by = Yii::$app->user->id;
                        $cm->save();
                    }
                }
    
                Yii::$app->session->setFlash('success', 'Company created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to create company. Check your input.');
            }
        }
    
        // Render form
        return $this->render('add', [
            'model' => $model,
        ]);
    }
    
    // Alternative action name (common in Yii2)
    public function actionCreate()
    {
        return $this->actionAdd();
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to update this company
        $this->checkCompanyAccess($model->id);

        // Regular users can only update their own company
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $userCompanyId = Yii::$app->session->get('company_id');
            if ($model->id != $userCompanyId) {
                throw new \yii\web\ForbiddenHttpException('You can only update your own company.');
            }
        }

        if ($model->load(Yii::$app->request->post())) {
            $logoFile = UploadedFile::getInstance($model, 'logo');
            if ($logoFile) {
                $filePath = 'uploads/companies/' . time() . '_' . $logoFile->name;
                if ($logoFile->saveAs($filePath)) {
                    $model->logo = $filePath;
                }
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Company updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    // Alternative action name
    public function actionEdit($id)
    {
        return $this->actionUpdate($id);
    }

    public function actionDelete($id)
    {
        // Only super admin should be able to delete companies
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Only system administrators can delete companies.');
        }

        $model = $this->findModel($id);
        $model->delete();
        
        Yii::$app->session->setFlash('success', 'Company deleted successfully.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        $model = Company::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('The requested company does not exist.');
        }
        
        // For regular users, ensure they can only access their own company
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $userCompanyId = Yii::$app->session->get('company_id');
            if ($model->id != $userCompanyId) {
                throw new NotFoundHttpException('The requested company does not exist.');
            }
        }
        
        return $model;
    }
    
   public function actionDashboard($id = null)
{
    // Determine company ID
    if ($id === null && !Yii::$app->user->identity->isSuperAdmin()) {
        $id = Yii::$app->session->get('company_id');
    }

    if ($id === null) {
        Yii::$app->session->setFlash('error', 'Please select a company to view its dashboard.');
        return $this->redirect(['index']);
    }

    $company = $this->findModel($id);

    // Example stats (replace with real queries)
    $meetingStats = [
        'total' => \app\models\Meetings::find()->where(['company_id' => $company->id])->count(),
        'monthly' => \app\models\Meetings::find()
            ->where(['company_id' => $company->id])
            ->andWhere(['>=', 'start_time', date('Y-m-01')])
            ->count(),
    ];

    $resolutionStats = [
        'pending' => 5,   // fetch from Resolutions model
        'urgent' => 2,
        'approved' => 10,
        'rejected' => 1,
    ];

    $taskStats = [
        'active' => 12,          // fetch from ActionItems model
        'completion_rate' => 75, // calculate based on completed tasks
    ];

    $committeeStats = [
        'total' => 8,  // fetch from Committees model
        'active' => 6,
    ];

    $upcomingMeetings = \app\models\Meetings::find()
        ->where(['company_id' => $company->id])
        ->andWhere(['>=', 'start_time', date('Y-m-d H:i:s')])
        ->orderBy(['start_time' => SORT_ASC])
        ->all();

    $pendingActions = [];      // fetch from ActionItems
    $recentDocuments = [];     // fetch from Documents
    $committeePerformance = []; // fetch from Committees + performance data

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

//choosing between group and single company
public function actionAddChoice()
{
    return $this->render('add-choice');
}


}