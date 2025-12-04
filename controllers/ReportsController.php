<?php
// controllers/ReportsController.php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\UploadedFile;
use app\models\AttendanceReport;
use app\models\ResolutionsReport;
use app\models\PerformanceReport;
use app\models\CompanyReport;
use app\models\Company;

/**
 * ReportsController handles all report-related actions
 */
class ReportsController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Reports Dashboard
     */
    public function actionIndex($company_id = null)
    {
        $companyId = $company_id ?: Yii::$app->user->identity->company_id;
        
        // Get recent submissions
        $recentReports = CompanyReport::find()
            ->where(['company_id' => $companyId])
            ->orderBy(['upload_date' => SORT_DESC])
            ->limit(10)
            ->all();
        
        // Get report counts by type
        $reportCounts = CompanyReport::find()
            ->select(['report_type', 'COUNT(*) as count'])
            ->where(['company_id' => $companyId])
            ->groupBy(['report_type'])
            ->asArray()
            ->all();
        
        return $this->render('index', [
            'companyId' => $companyId,
            'recentReports' => $recentReports,
            'reportCounts' => $reportCounts,
        ]);
    }

    /**
     * Submit a new report
     */
    public function actionSubmit($company_id = null)
    {
        $model = new CompanyReport();
        $model->company_id = $company_id ?: Yii::$app->user->identity->company_id;
        $model->uploaded_by = Yii::$app->user->id;
        
        if ($model->load(Yii::$app->request->post())) {
            $model->file = UploadedFile::getInstance($model, 'file');
            
            if ($model->file && $model->upload()) {
                if ($model->save(false)) {
                    Yii::$app->session->setFlash('success', 'Report submitted successfully!');
                    return $this->redirect(['submissions', 'company_id' => $model->company_id]);
                }
            } elseif (!$model->file) {
                Yii::$app->session->setFlash('error', 'Please select a file to upload.');
            }
        }
        
        // Get data for dropdowns with fallbacks
        $departments = [];
        $committees = [];
        $boards = [];
        
        // Check if Department model exists
        if (class_exists('app\models\Department')) {
            $departments = \app\models\Department::find()
                ->where(['company_id' => $model->company_id])
                ->all();
        }
        
        // Check if Committee model exists
        if (class_exists('app\models\Committee')) {
            $committees = \app\models\Committee::find()
                ->where(['company_id' => $model->company_id])
                ->all();
        }
        
        // Check if Board model exists
        if (class_exists('app\models\Board')) {
            $boards = \app\models\Board::find()
                ->where(['company_id' => $model->company_id])
                ->all();
        }
        
        return $this->render('submit', [
            'model' => $model,
            'companyId' => $model->company_id,
            'departments' => $departments,
            'committees' => $committees,
            'boards' => $boards,
        ]);
    }

    /**
     * View all report submissions
     */
    public function actionSubmissions($company_id = null)
    {
        $companyId = $company_id ?: Yii::$app->user->identity->company_id;
        
        $searchModel = new CompanyReport();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $companyId);
        
        return $this->render('submissions', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'companyId' => $companyId,
        ]);
    }

    /**
     * View a specific report
     */
    public function actionView($id)
    {
        $model = CompanyReport::findOne($id);
        
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('The requested report does not exist.');
        }
        
        // Check permission
        if (!Yii::$app->user->can('manageCompany') && 
            $model->company_id != Yii::$app->user->identity->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to view this report.');
        }
        
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Download report file
     */
    public function actionDownload($id)
    {
        $model = CompanyReport::findOne($id);
        
        if (!$model || !$model->file_path) {
            throw new \yii\web\NotFoundHttpException('File not found.');
        }
        
        $filePath = Yii::getAlias('@webroot') . $model->file_path;
        
        if (file_exists($filePath)) {
            return Yii::$app->response->sendFile($filePath, $model->original_filename);
        }
        
        throw new \yii\web\NotFoundHttpException('File not found.');
    }

    /**
     * Update submission status
     */
    public function actionUpdateStatus($id)
    {
        $model = CompanyReport::findOne($id);
        
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('The requested report does not exist.');
        }
        
        if ($model->load(Yii::$app->request->post())) {
            $model->reviewed_by = Yii::$app->user->id;
            $model->reviewed_at = date('Y-m-d H:i:s');
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Report status updated successfully!');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }
        
        return $this->render('update-status', [
            'model' => $model,
        ]);
    }

    /**
     * Your existing attendance report action
     */
    public function actionAttendance($company_id = null)
    {
        $model = new AttendanceReport();
        $model->company_id = $company_id ?: Yii::$app->user->identity->company_id;

        // Default to current month
        if (empty($model->start_date)) {
            $model->start_date = date('Y-m-01');
        }
        if (empty($model->end_date)) {
            $model->end_date = date('Y-m-t');
        }

        $dataProvider = null;
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $dataProvider = $model->generateReport();
        }

        return $this->render('attendance', [
            'model'     => $model,
            'dataProvider' => $dataProvider,
            'companyId' => $model->company_id,
        ]);
    }

    /**
     * Your existing performance report action
     */
    public function actionPerformance($company_id = null)
    {
        $model = new PerformanceReport();
        $model->company_id = $company_id ?: Yii::$app->user->identity->company_id;
        $model->year = date('Y');

        $dataProvider = null;
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $dataProvider = $model->generateReport();
        }

        return $this->render('performance', [
            'model'        => $model,
            'dataProvider' => $dataProvider,
            'companyId'    => $model->company_id,
        ]);
    }

    /**
     * Your existing resolutions report action
     */
    public function actionResolutions($company_id = null)
    {
        $model = new ResolutionsReport();
        $model->company_id = $company_id ?: Yii::$app->user->identity->company_id;

        // Default date range
        if (empty($model->start_date)) {
            $model->start_date = date('Y-m-01', strtotime('-1 month'));
        }
        if (empty($model->end_date)) {
            $model->end_date = date('Y-m-t');
        }

        $reportData = null;
        if ($model->load(Yii::$app->request->get()) && $model->validate()) {
            $reportData = $model->generateReport();
        }

        return $this->render('resolutions', [
            'model'        => $model,
            'dataProvider' => $reportData['dataProvider'] ?? null,
            'summary'      => $reportData['summary'] ?? null,
            'companyId'    => $model->company_id,
        ]);
    }

    /**
     * Delete a report (if user has permission)
     */
    public function actionDelete($id)
    {
        $model = CompanyReport::findOne($id);
        
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('The requested report does not exist.');
        }
        
        // Check permission
        if (!Yii::$app->user->can('manageCompany') && 
            $model->company_id != Yii::$app->user->identity->company_id) {
            throw new \yii\web\ForbiddenHttpException('You are not allowed to delete this report.');
        }
        
        // Delete the file if it exists
        if ($model->file_path) {
            $filePath = Yii::getAlias('@webroot') . $model->file_path;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Report deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Error deleting report.');
        }
        
        return $this->redirect(['submissions', 'company_id' => $model->company_id]);
    }
}