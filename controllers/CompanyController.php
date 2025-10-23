<?php
namespace app\controllers;

use Yii;
use app\models\Company;
use app\models\CompanySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\AccessControl;

class CompanyController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['add', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['add'],
                        'roles' => ['company.create'],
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
    $user = Yii::$app->user->identity;

    // If user can create or manage companies (adjust as needed)
    if (Yii::$app->user->can('admin')) {  
        // Assuming you have a company_id field in the User model
        $companies = Company::find()->where(['id' => $user->company_id])->all();
    } else {
        // Other users (super admins) see all companies
        $companies = Company::find()->all();
    }

    return $this->render('index', [
        'companies' => $companies,
    ]);
}

    


    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionAdd()
{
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
            // Safe redirect to index to avoid missing ID
            return $this->redirect(['view', 'id' => $model->id]);

        } else {
            Yii::$app->session->setFlash('error', 'Failed to create company. Check your input.');
        }
    }

    return $this->render('add', [
        'model' => $model
    ]);
}

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {
            $logoFile = UploadedFile::getInstance($model, 'logo');
            if ($logoFile) {
                $filePath = 'uploads/companies/' . time() . '_' . $logoFile->name;
                $logoFile->saveAs($filePath);
                $model->logo = $filePath;
            }
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Company::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested company does not exist.');
    }
    
public function actionDashboard()
{
    // Dummy company info
    $company = (object)[
        'id' => 2,
        'name' => 'ServiceCops Ltd'
    ];

    // Pass to dashboard view
    return $this->render('dashboard', [
        'company' => $company
    ]);
}


}
