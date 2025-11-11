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
                        'actions' => ['index', 'view', 'dashboard', 'add-choice', 
                        'add-subsidiary-company', 'add-branch', 'all-companies-menu'],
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

    //showing all single companies only
    public function actionIndex()
    {
        $searchModel = new CompanySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Only show companies not under any group
        $dataProvider->query->andWhere(['group_id' => null]);

        // Optional: filter for regular users to only see their company
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            $userCompanyId = Yii::$app->session->get('company_id');
            $dataProvider->query->andWhere($userCompanyId ? ['id' => $userCompanyId] : '1=0');
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionAllCompaniesMenu()
    {
        return $this->render('all-companies-menu');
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

    public function actionAdd($group_id = null)
    {
        $model = new Company();

        // Prefill group_id if coming from a group
        if ($group_id) {
            $model->group_id = $group_id;
        }

        if ($model->load(Yii::$app->request->post())) {
            // Handle logo upload
            $uploadedLogo = UploadedFile::getInstance($model, 'logo');
            if ($uploadedLogo) {
                $uploadPath = 'uploads/companies/' . time() . '_' . $uploadedLogo->name;
                if ($uploadedLogo->saveAs($uploadPath)) {
                    $model->logo = $uploadPath;
                }
            }

            if ($model->save()) {
                // Save members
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

                // Redirect to add branch/subsidiary (with skip option)
                return $this->redirect(['company/add-branch', 'company_id' => $model->id]);
            }
        }

        return $this->render('add', [
            'model' => $model,
            'disableGroupSelect' => $group_id !== null,
            'isSubsidiary' => false,
        ]);
    }

    //adding a branch of a subsidiarycompany
    public function actionAddBranch($company_id)
    {
        $parentCompany = Company::findOne($company_id);
        if (!$parentCompany) {
            throw new NotFoundHttpException('Parent company not found.');
        }

        $model = new Company();
        $model->parent_id = $parentCompany->id; // prefill parent
        $model->group_id = $parentCompany->group_id; // prefill group

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Branch added successfully.');

            $redirectUrl = $parentCompany->group_id
                ? ['group/index', 'group_id' => $parentCompany->group_id]
                : ['company/index'];

            return $this->redirect($redirectUrl);
        }


        return $this->render('add-branch', [
            'model' => $model,
            'parentCompany' => $parentCompany,
        ]);
    }


    // adding a subsidiary company
    public function actionAddSubsidiaryCompany($group_id)
    {
        $model = new Company();
        $model->group_id = $group_id; // prefill group automatically

        if ($model->load(Yii::$app->request->post())) {
            $model->logo = UploadedFile::getInstance($model, 'logo');

            if ($model->logo) {
                $filePath = 'uploads/companies/' . time() . '_' . $model->logo->name;
                if ($model->logo->saveAs($filePath)) {
                    $model->logo = $filePath;
                }
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Subsidiary company added successfully.');
                return $this->redirect(['company/add-branch', 'company_id' => $model->id]);
            }
        }

        return $this->render('add-subsidiary-company', [
            'model' => $model,
            'disableGroupSelect' => true, // disable group dropdown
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
                return $this->redirect(['index', 'id' => $model->id]);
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
