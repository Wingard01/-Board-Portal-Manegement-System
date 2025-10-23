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
        // Only super admin should be able to add companies
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Only system administrators can create new companies.');
        }

        $model = new Company();

        if ($model->load(Yii::$app->request->post())) {
            $model->logo = UploadedFile::getInstance($model, 'logo');
            if ($model->logo) {
                $filePath = 'uploads/companies/' . time() . '_' . $model->logo->name;
                if ($model->logo->saveAs($filePath)) {
                    $model->logo = $filePath;
                } else {
                    Yii::$app->session->setFlash('error', 'Logo upload failed.');
                }
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Company created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to create company. Check your input.');
            }
        }

        return $this->render('add', [
            'model' => $model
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
        // If no ID provided and user is not super admin, use their company
        if ($id === null && !Yii::$app->user->identity->isSuperAdmin()) {
            $id = Yii::$app->session->get('company_id');
        }
        
        // If still no ID, redirect to company list
        if ($id === null) {
            Yii::$app->session->setFlash('error', 'Please select a company to view its dashboard.');
            return $this->redirect(['index']);
        }

        $company = $this->findModel($id);
        
        // Check if user has access to this company's dashboard
        $this->checkCompanyAccess($company->id);

        return $this->render('dashboard', [
            'company' => $company
        ]);
    }
}