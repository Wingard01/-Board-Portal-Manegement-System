<?php

namespace app\controllers;

use Yii;
use app\models\AuditLog;
use app\models\AuditLogSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\data\ActiveDataProvider;

/**
 * AuditController implements the CRUD actions for AuditLog model.
 */
class AuditController extends CompanyBaseController
{
    /**
     * {@inheritdoc}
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
                        'matchCallback' => function ($rule, $action) {
                            // Check if user has permission to view audit logs
                            return Yii::$app->user->can('audit.view') || 
                                   (Yii::$app->user->identity && Yii::$app->user->identity->isSuperAdmin());
                        }
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all AuditLog models for the current company.
     * @return mixed
     */
   public function actionIndex()
{
    $companyId = Yii::$app->request->get('company_id');
    $currentUser = Yii::$app->user->identity;
    
    // If user is super admin and company_id is provided, use it
    // Otherwise, use the user's company
    if (!$companyId || !$currentUser->isSuperAdmin()) {
        $companyId = $currentUser->company_id;
    }
    
    $searchModel = new AuditLogSearch();
    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    
    // Debug: Check what filters are being applied
    Yii::debug('Search params: ' . print_r(Yii::$app->request->queryParams, true), 'audit');
    Yii::debug('Company ID: ' . $companyId, 'audit');
    Yii::debug('SQL Query: ' . $dataProvider->query->createCommand()->rawSql, 'audit');
    
    // Filter by company
    $dataProvider->query->andWhere(['company_id' => $companyId]);
    
    // Order by latest first
    $dataProvider->sort->defaultOrder = ['created_at' => SORT_DESC];
    
    // Get filter data
    $actions = AuditLog::getActionLabels();
    $entityTypes = AuditLog::getEntityTypeLabels();
    
    // Get unique users for this company
    $users = AuditLog::find()
        ->select(['user_id', 'user_name'])
        ->where(['company_id' => $companyId])
        ->distinct()
        ->indexBy('user_id')
        ->column();
    
    return $this->render('index', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
        'companyId' => $companyId,
        'actions' => $actions,
        'entityTypes' => $entityTypes,
        'users' => $users,
    ]);
}

    /**
     * Displays a single AuditLog model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Check if user has access to this company's logs
        if (!$this->hasAccess($model->company_id)) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing AuditLog model.
     * Only super admins can delete logs
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Only super admins can delete audit logs
        if (!Yii::$app->user->identity->isSuperAdmin()) {
            Yii::$app->session->setFlash('error', 'You do not have permission to delete audit logs.');
            return $this->redirect(['index']);
        }
        
        $model->delete();
        
        // Log the deletion
        AuditLog::log(
            AuditLog::ACTION_DELETE,
            AuditLog::ENTITY_USER,
            $id,
            'Audit Log',
            null,
            null,
            null,
            AuditLog::STATUS_SUCCESS
        );
        
        Yii::$app->session->setFlash('success', 'Audit log deleted successfully.');
        return $this->redirect(['index']);
    }

    /**
     * Export audit logs to CSV
     */
    public function actionExport()
    {
        $companyId = Yii::$app->user->identity->company_id;
        
        $query = AuditLog::find()
            ->where(['company_id' => $companyId])
            ->orderBy(['created_at' => SORT_DESC]);
        
        // Log the export action
        AuditLog::log(
            AuditLog::ACTION_EXPORT,
            AuditLog::ENTITY_REPORT,
            null,
            'Audit Logs Export',
            null,
            null,
            null,
            AuditLog::STATUS_SUCCESS
        );
        
        $filename = 'audit-logs-' . date('Y-m-d') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Header
        fputcsv($output, [
            'Date & Time',
            'User',
            'Role',
            'Action',
            'Entity Type',
            'Entity Name',
            'IP Address',
            'Status'
        ]);
        
        // Data
        foreach ($query->each() as $log) {
            fputcsv($output, [
                $log->created_at,
                $log->user_name,
                $log->user_role,
                $log->action,
                $log->entity_type,
                $log->entity_name,
                $log->ip_address,
                $log->status
            ]);
        }
        
        fclose($output);
        exit;
    }

    /**
     * Finds the AuditLog model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return AuditLog the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = AuditLog::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
    
    /**
     * Check if user has access to company's audit logs
     */
    protected function hasAccess($companyId)
    {
        $user = Yii::$app->user->identity;
        
        // Super admins have access to all companies
        if ($user->isSuperAdmin()) {
            return true;
        }
        
        // Regular users can only access their own company's logs
        return $user->company_id == $companyId;
    }

    public function actionDebug()
{
    $companyId = Yii::$app->user->identity->company_id;
    
    echo "<h3>Debug Information</h3>";
    
    // Check total logs
    $total = AuditLog::find()->where(['company_id' => $companyId])->count();
    echo "Total logs for company $companyId: $total<br><br>";
    
    // Check recent logs
    $recent = AuditLog::find()
        ->where(['company_id' => $companyId])
        ->orderBy(['created_at' => SORT_DESC])
        ->limit(5)
        ->all();
    
    echo "Recent logs:<br>";
    foreach ($recent as $log) {
        echo "{$log->created_at} - {$log->user_name} - {$log->action} - {$log->entity_type} - {$log->entity_name}<br>";
    }
    
    echo "<br><hr><br>";
    
    // Test search model
    $searchModel = new AuditLogSearch();
    $params = Yii::$app->request->queryParams;
    
    echo "Search params: " . print_r($params, true) . "<br><br>";
    
    $dataProvider = $searchModel->search($params);
    $dataProvider->query->andWhere(['company_id' => $companyId]);
    
    echo "SQL Query: " . $dataProvider->query->createCommand()->rawSql . "<br><br>";
    echo "Total after search: " . $dataProvider->getTotalCount() . "<br>";
    
    die();
}
}