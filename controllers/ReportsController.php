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
use app\models\CompanyReportSearch;
use yii\web\ForbiddenHttpException;
use yii\data\Pagination;

/**
 * ReportsController handles all report-related actions
 */
class ReportsController extends CompanyBaseController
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

    // Log report dashboard view
    $this->logAction(
        \app\models\AuditLog::ACTION_VIEW,
        \app\models\AuditLog::ENTITY_DASHBOARD,
        null,
        'Reports Dashboard'
    );

    // Query for recent submissions
    $query = CompanyReport::find()
        ->where(['company_id' => $companyId])
        ->orderBy(['upload_date' => SORT_DESC]);

    // Create pagination
    $pagination = new Pagination([
        'totalCount' => $query->count(),
        'pageSize' => 10,
        'pageParam' => 'page', // optional
    ]);

    // Get reports for current page
    $recentReports = $query->offset($pagination->offset)
        ->limit($pagination->limit)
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
        'pagination' => $pagination, // pass pagination to view
    ]);}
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
                    // LOG: Report submitted
                    $this->logCompanyCrudOperation('CREATE', $model);
                    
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
            $departments = \app\models\Departments::find()
                ->where(['company_id' => $model->company_id])
                ->all();
        }
        
        // Check if Committee model exists
        if (class_exists('app\models\Committee')) {
            $committees = \app\models\Committees::find()
                ->where(['company_id' => $model->company_id])
                ->all();
        }
        
        // Check if Board model exists
        if (class_exists('app\models\Board')) {
            $boards = \app\models\Boards::find()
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
        
        // Log report submissions view
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_REPORT,
            null,
            'All Report Submissions'
        );

        $searchModel = new CompanyReportSearch();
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
        
        // LOG: Report viewed
        $this->logCompanyViewAction($model);
        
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
            // LOG: Report downloaded
            $this->logCompanyDownloadAction($model);
            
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
        
        $oldAttributes = $model->oldAttributes;
        
        if ($model->load(Yii::$app->request->post())) {
            $model->reviewed_by = Yii::$app->user->id;
            $model->reviewed_at = date('Y-m-d H:i:s');
            
            if ($model->save()) {
                // Calculate changes
                $changes = [];
                foreach ($model->attributes as $key => $value) {
                    if (isset($oldAttributes[$key]) && $oldAttributes[$key] != $value) {
                        $changes[$key] = [
                            'old' => $oldAttributes[$key],
                            'new' => $value
                        ];
                    }
                }
                
                // LOG: Report status updated
                $this->logCompanyCrudOperation('UPDATE', $model, $oldAttributes, $changes);
                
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
            
            // LOG: Attendance report generated
            $this->logAction(
                \app\models\AuditLog::ACTION_VIEW,
                \app\models\AuditLog::ENTITY_REPORT,
                null,
                'Attendance Report'
            );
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
            
            // LOG: Performance report generated
            $this->logAction(
                \app\models\AuditLog::ACTION_VIEW,
                \app\models\AuditLog::ENTITY_REPORT,
                null,
                'Performance Report'
            );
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
            
            // LOG: Resolutions report generated
            $this->logAction(
                \app\models\AuditLog::ACTION_VIEW,
                \app\models\AuditLog::ENTITY_REPORT,
                null,
                'Resolutions Report'
            );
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
        
        // LOG before deletion
        $this->logCompanyCrudOperation('DELETE', $model);
        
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
    
    public function actionAll()
    {
        // LOG: View all reports (super admin view)
        $this->logAction(
            \app\models\AuditLog::ACTION_VIEW,
            \app\models\AuditLog::ENTITY_REPORT,
            null,
            'All Companies Reports'
        );
        
        $searchModel = new \app\models\CompanyReportSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('all', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionViewallReports($id)
    {
        $model = \app\models\CompanyReport::find()
            ->with(['company', 'uploader', 'reviewer'])
            ->where(['id' => $id])
            ->one();

        if (!$model) {
            throw new \yii\web\NotFoundHttpException("Report not found.");
        }
        
        // LOG: View report from all companies view
        $this->logCompanyViewAction($model);

        return $this->render('viewall-reports', [
            'model' => $model,
        ]);
    }
    
    /**
     * Export reports to CSV/Excel
     */
    public function actionExport($type = 'csv', $company_id = null)
    {
        $companyId = $company_id ?: Yii::$app->user->identity->company_id;
        
        // LOG: Report export
        $this->logExportAction(
            \app\models\AuditLog::ENTITY_REPORT,
            null,
            ucfirst($type) . ' Export'
        );
        
        // Your export logic here
        // ...
    }
    
    /**
     * Print report
     */
    public function actionPrint($id)
    {
        $model = CompanyReport::findOne($id);
        
        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Report not found.');
        }
        
        // LOG: Report print
        $this->logAction(
            \app\models\AuditLog::ACTION_PRINT,
            \app\models\AuditLog::ENTITY_REPORT,
            $model->id,
            $model->report_name
        );
        
        // Your print logic here
        // ...
        
        return $this->render('print', [
            'model' => $model,
        ]);
    }
}