<?php

namespace app\controllers;

use app\models\ActionItems;
use app\models\Boards;
use app\models\Committees;
use app\models\Departments;
use app\models\Documents;
use app\models\Meetings;
use app\models\Resolutions;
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

public function actionDashboard($id = null)
{
    // Get company ID from session if not provided
    $companyId = $id ?? Yii::$app->session->get('company_id');
    
    if (!$companyId) {
        Yii::$app->session->setFlash('error', 'No company selected.');
        return $this->redirect(['/company/select']);
    }
    
    // Load the company
    $company = Company::findOne($companyId);
    
    if (!$company) {
        Yii::$app->session->setFlash('error', 'Company not found.');
        return $this->redirect(['/company/select']);
    }
    
    // Store in session for future use
    Yii::$app->session->set('company_id', $companyId);
    Yii::$app->session->set('company_name', $company->name);
    
    // Get current user
    $user = Yii::$app->user->identity;
    $userRole = $user ? $user->role : 'User';
    
    // 1. Calculate meeting statistics
    $meetingStats = $this->getMeetingStatistics($companyId);
    
    // 2. Get resolution statistics
    $resolutionStats = $this->getResolutionStatistics($companyId);
    
    // 3. Get recent resolutions
    $recentResolutions = $this->getRecentResolutions($companyId, 5);
    
    // 4. Get task statistics
    $taskStats = $this->getTaskStatistics($companyId);
    
    // 5. Get committee statistics
    $committeeStats = $this->getCommitteeStatistics($companyId);
    
    // 6. Get department statistics
    $departmentStats = $this->getDepartmentStatistics($companyId);
    
    // 7. Get upcoming meetings
    $upcomingMeetings = $this->getUpcomingMeetings($companyId, 5);
    
    // 8. Get all meetings for the calendar
    $meetings = $this->getMonthlyMeetings($companyId);
    
    // 9. Get pending actions
    $pendingActions = $this->getPendingActions($companyId, 5);
    
    // 10. Get recent documents
    $recentDocuments = $this->getRecentDocuments($companyId, 5);
    
    // 11. Get committee performance
    $committeePerformance = $this->getCommitteePerformance($companyId);
    
    // 12. Get resolution trends for chart
    $resolutionTrends = $this->getResolutionTrends($companyId);
    
    // Combine proposed + pending for dashboard card display
    $combinedProposed = ($resolutionStats['proposed'] ?? 0) + ($resolutionStats['pending'] ?? 0);
    $resolutionStats['combined_proposed'] = $combinedProposed;
    
    // Pass all data to view
    return $this->render('dashboard', [
        'company' => $company,
        'companyId' => $companyId,
        'userRole' => $userRole,
        'meetingStats' => $meetingStats,
        'resolutionStats' => $resolutionStats,
        'recentResolutions' => $recentResolutions,
        'taskStats' => $taskStats,
        'committeeStats' => $committeeStats,
        'departmentStats' => $departmentStats,
        'upcomingMeetings' => $upcomingMeetings,
        'meetings' => $meetings,
        'pendingActions' => $pendingActions,
        'recentDocuments' => $recentDocuments,
        'committeePerformance' => $committeePerformance,
        'resolutionTrends' => $resolutionTrends,
    ]);
}

/**
 * Calculate committee performance based on their action items
 */
private function getCommitteePerformance($companyId)
{
    // Get all active committees for this company
    $committees = Committees::find()
        ->where(['company_id' => $companyId])
        ->andWhere(['status' => 'active'])
        ->all();
    
    $performanceData = [];
    
    foreach ($committees as $committee) {
        // Get all action items assigned to this committee
        $totalActions = ActionItems::find()
            ->where(['committee_id' => $committee->id])
            ->count();
        
        if ($totalActions > 0) {
            $completedActions = ActionItems::find()
                ->where(['committee_id' => $committee->id])
                ->andWhere(['status' => 'completed'])
                ->count();
            
            $completionRate = round(($completedActions / $totalActions) * 100);
        } else {
            $completionRate = 0;
        }
        
        // Calculate meeting attendance rate (if meetings are linked to committees)
        $totalMeetings = Meetings::find()
            ->where(['committee_id' => $committee->id])
            ->andWhere(['>=', 'start_time', date('Y-m-01', strtotime('-6 months'))])
            ->count();
        
        if ($totalMeetings > 0) {
            // Assuming you have meeting_attendance table
            // This is a simplified calculation - adjust based on your actual schema
            $attendanceRate = 75; // Default or calculate from attendance records
        } else {
            $attendanceRate = 0;
        }
        
        // Overall performance score (weighted average)
        $overallScore = ($completionRate * 0.7) + ($attendanceRate * 0.3);
        
        $performanceData[] = (object)[
            'name' => $committee->name,
            'completion_rate' => $completionRate,
            'attendance_rate' => $attendanceRate,
            'overall_score' => $overallScore,
            'total_actions' => $totalActions,
            'completed_actions' => $completedActions ?? 0,
            'committee' => $committee, // Include full committee object if needed
        ];
    }
    
    // Sort by overall score descending
    usort($performanceData, function($a, $b) {
        return $b->overall_score <=> $a->overall_score;
    });
    
    return $performanceData;
}

/**
 * Calculate task completion rate
 */
private function calculateTaskCompletionRate($companyId)
{
    $totalTasks = ActionItems::find()
        ->where(['company_id' => $companyId])
        ->count();
    
    $completedTasks = ActionItems::find()
        ->where(['company_id' => $companyId])
        ->andWhere(['status' => 'completed'])
        ->count();
    
    if ($totalTasks > 0) {
        return round(($completedTasks / $totalTasks) * 100);
    }
    
    return 0;
}

/**
 * Alternative method using raw SQL for committee performance (more efficient)
 */
private function getCommitteePerformanceRaw($companyId)
{
    // Using raw SQL for better performance
    $sql = "
        SELECT 
            c.id,
            c.name,
            c.description,
            COUNT(DISTINCT ai.id) as total_actions,
            SUM(CASE WHEN ai.status = 'completed' THEN 1 ELSE 0 END) as completed_actions,
            CASE 
                WHEN COUNT(DISTINCT ai.id) > 0 
                THEN ROUND((SUM(CASE WHEN ai.status = 'completed' THEN 1 ELSE 0 END) * 100.0) / COUNT(DISTINCT ai.id), 2)
                ELSE 0 
            END as completion_rate
        FROM committees c
        LEFT JOIN action_items ai ON ai.committee_id = c.id
        WHERE c.company_id = :companyId 
        AND c.status = 'active'
        GROUP BY c.id, c.name, c.description
        ORDER BY completion_rate DESC
        LIMIT 6
    ";
    
    return Yii::$app->db->createCommand($sql, [':companyId' => $companyId])->queryAll();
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
        /**
     * Get resolution statistics
     */
  
        /**
     * Get recent resolutions
     */
    private function getRecentResolutions($companyId, $limit = 5)
    {
        try {
            $query = Resolutions::find()
                ->with(['agendaItem.meeting'])
                ->orderBy(['created_at' => SORT_DESC])
                ->limit($limit);
            
            if ($this->hasCompanyIdField('resolutions') && $companyId) {
                $query->where(['company_id' => $companyId]);
            }
            
            return $query->all();
            
        } catch (\Exception $e) {
            Yii::error("Error getting recent resolutions: " . $e->getMessage());
            return [];
        }
    }
/**
 * Get resolution trends for chart
 */
private function getResolutionTrends($companyId)
{
    try {
        // Get last 6 months of data
        $sixMonthsAgo = date('Y-m-01', strtotime('-5 months'));
        
        $query = Resolutions::find()
            ->select([
                "DATE_FORMAT(created_at, '%Y-%m') as month",
                'COUNT(*) as count',
                "SUM(CASE WHEN status IN ('approved', 'passed') THEN 1 ELSE 0 END) as approved",
                "SUM(CASE WHEN status IN ('rejected', 'failed') THEN 1 ELSE 0 END) as rejected"
            ])
            ->where(['>=', 'created_at', $sixMonthsAgo])
            ->groupBy(['month'])
            ->orderBy(['month' => SORT_ASC]);
        
        if ($this->hasCompanyIdField('resolutions') && $companyId) {
            $query->andWhere(['company_id' => $companyId]);
        }
        
        $trends = $query->asArray()->all();
        
        // Format for chart
        $labels = [];
        $totalData = [];
        $approvedData = [];
        $rejectedData = [];
        
        // Create all months from the last 6 months
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $labels[] = $month;
            $totalData[] = 0;
            $approvedData[] = 0;
            $rejectedData[] = 0;
        }
        
        // Fill in actual data
        foreach ($trends as $trend) {
            $index = array_search($trend['month'], $labels);
            if ($index !== false) {
                $totalData[$index] = (int)$trend['count'];
                $approvedData[$index] = (int)$trend['approved'];
                $rejectedData[$index] = (int)$trend['rejected'];
            }
        }
        
        return [
            'labels' => $labels,
            'total' => $totalData,
            'approved' => $approvedData,
            'rejected' => $rejectedData,
        ];
        
    } catch (\Exception $e) {
        Yii::error("Error getting resolution trends: " . $e->getMessage());
        // Return empty data but with labels
        $labels = [];
        for ($i = 5; $i >= 0; $i--) {
            $labels[] = date('Y-m', strtotime("-$i months"));
        }
        return [
            'labels' => $labels,
            'total' => array_fill(0, 6, 0),
            'approved' => array_fill(0, 6, 0),
            'rejected' => array_fill(0, 6, 0),
        ];
    }
}

/**
 * Check if a table has company_id field
 */
private function hasCompanyIdField($tableName)
{
    try {
        $schema = Yii::$app->db->schema->getTableSchema($tableName);
        return isset($schema->columns['company_id']);
    } catch (\Exception $e) {
        return false;
    }
}
/**
 * Get meeting statistics
 */
private function getMeetingStatistics($companyId)
{
    try {
        $query = Meetings::find();
        if ($this->hasCompanyIdField('meetings')) {
            $query->where(['company_id' => $companyId]);
        }
        
        return [
            'total' => $query->count(),
            'monthly' => $query
                ->andWhere(['>=', 'start_time', date('Y-m-01')])
                ->andWhere(['<=', 'start_time', date('Y-m-t 23:59:59')])
                ->count(),
        ];
    } catch (\Exception $e) {
        Yii::error("Error getting meeting stats: " . $e->getMessage());
        return ['total' => 0, 'monthly' => 0];
    }
}

/**
 * Get resolution statistics from database
 */
private function getResolutionStatistics($companyId)
{
    try {
        // Get total count first
        $query = Resolutions::find();
        if ($this->hasCompanyIdField('resolutions')) {
            $query->where(['company_id' => $companyId]);
        }
        
        $totalResolutions = $query->count();
        
        // Count by status
        $proposed = Resolutions::find()
            ->where($this->hasCompanyIdField('resolutions') ? ['company_id' => $companyId] : [])
            ->andWhere(['status' => 'proposed'])
            ->count();
            
        $pending = Resolutions::find()
            ->where($this->hasCompanyIdField('resolutions') ? ['company_id' => $companyId] : [])
            ->andWhere(['status' => 'pending'])
            ->count();
            
        $approved = Resolutions::find()
            ->where($this->hasCompanyIdField('resolutions') ? ['company_id' => $companyId] : [])
            ->andWhere(['status' => 'approved'])
            ->count();
            
        $rejected = Resolutions::find()
            ->where($this->hasCompanyIdField('resolutions') ? ['company_id' => $companyId] : [])
            ->andWhere(['status' => 'rejected'])
            ->count();
            
        $urgent = Resolutions::find()
            ->where($this->hasCompanyIdField('resolutions') ? ['company_id' => $companyId] : [])
            ->andWhere(['status' => ['proposed', 'pending']])
            ->andWhere(['priority' => 'high'])
            ->count();
        
        return [
            'total' => $totalResolutions,
            'proposed' => $proposed,
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
            'urgent' => $urgent,
        ];
        
    } catch (\Exception $e) {
        Yii::error("Error getting resolution stats: " . $e->getMessage());
        return [
            'total' => 0,
            'proposed' => 0,
            'pending' => 0,
            'approved' => 0,
            'rejected' => 0,
            'urgent' => 0,
        ];
    }
}

/**
 * Get task statistics
 */
private function getTaskStatistics($companyId)
{
    try {
        $query = ActionItems::find();
        if ($this->hasCompanyIdField('action_items')) {
            $query->where(['company_id' => $companyId]);
        }
        
        $total = $query->count();
        
        $completed = ActionItems::find()
            ->where($this->hasCompanyIdField('action_items') ? ['company_id' => $companyId] : [])
            ->andWhere(['status' => 'completed'])
            ->count();
            
        $active = ActionItems::find()
            ->where($this->hasCompanyIdField('action_items') ? ['company_id' => $companyId] : [])
            ->andWhere(['status' => 'pending'])
            ->count();
        
        $completionRate = $total > 0 ? round(($completed / $total) * 100) : 0;
        
        return [
            'active' => $active,
            'completion_rate' => $completionRate,
            'total' => $total,
            'completed' => $completed,
        ];
        
    } catch (\Exception $e) {
        Yii::error("Error getting task stats: " . $e->getMessage());
        return ['active' => 0, 'completion_rate' => 0, 'total' => 0, 'completed' => 0];
    }
}

/**
 * Get committee statistics
 */
private function getCommitteeStatistics($companyId)
{
    try {
        $query = Committees::find();
        if ($this->hasCompanyIdField('committees')) {
            $query->where(['company_id' => $companyId]);
        }
        
        $total = $query->count();
        
        $active = Committees::find()
            ->where($this->hasCompanyIdField('committees') ? ['company_id' => $companyId] : [])
            ->andWhere(['status' => 'active'])
            ->count();
        
        return [
            'total' => $total,
            'active' => $active,
        ];
        
    } catch (\Exception $e) {
        Yii::error("Error getting committee stats: " . $e->getMessage());
        return ['total' => 0, 'active' => 0];
    }
}

/**
 * Get department statistics
 */
private function getDepartmentStatistics($companyId)
{
    try {
        $query = Departments::find();
        if ($this->hasCompanyIdField('departments')) {
            $query->where(['company_id' => $companyId]);
        }
        
        $total = $query->count();
        
        $active = Departments::find()
            ->where($this->hasCompanyIdField('departments') ? ['company_id' => $companyId] : [])
            ->andWhere(['status' => 'active'])
            ->count();
        
        return [
            'total' => $total,
            'active' => $active,
        ];
        
    } catch (\Exception $e) {
        Yii::error("Error getting department stats: " . $e->getMessage());
        return ['total' => 0, 'active' => 0];
    }
}

/**
 * Get upcoming meetings
 */
private function getUpcomingMeetings($companyId, $limit = 5)
{
    try {
        $query = Meetings::find()
            ->where(['>=', 'start_time', date('Y-m-d H:i:s')])
            ->orderBy(['start_time' => SORT_ASC])
            ->limit($limit);
            
        if ($this->hasCompanyIdField('meetings')) {
            $query->andWhere(['company_id' => $companyId]);
        }
        
        return $query->all();
        
    } catch (\Exception $e) {
        Yii::error("Error getting upcoming meetings: " . $e->getMessage());
        return [];
    }
}

/**
 * Get monthly meetings for calendar
 */
private function getMonthlyMeetings($companyId)
{
    try {
        $query = Meetings::find()
            ->where(['>=', 'start_time', date('Y-m-01')])
            ->andWhere(['<=', 'start_time', date('Y-m-t 23:59:59')])
            ->orderBy(['start_time' => SORT_ASC]);
            
        if ($this->hasCompanyIdField('meetings')) {
            $query->andWhere(['company_id' => $companyId]);
        }
        
        return $query->all();
        
    } catch (\Exception $e) {
        Yii::error("Error getting monthly meetings: " . $e->getMessage());
        return [];
    }
}

/**
 * Get pending actions
 */
private function getPendingActions($companyId, $limit = 5)
{
    try {
        $query = ActionItems::find()
            ->where(['status' => 'pending'])
            ->orderBy(['due_date' => SORT_ASC])
            ->limit($limit);
            
        if ($this->hasCompanyIdField('action_items')) {
            $query->andWhere(['company_id' => $companyId]);
        }
        
        return $query->all();
        
    } catch (\Exception $e) {
        Yii::error("Error getting pending actions: " . $e->getMessage());
        return [];
    }
}

/**
 * Get recent documents
 */
private function getRecentDocuments($companyId, $limit = 5)
{
    try {
        $query = Documents::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit);
            
        if ($this->hasCompanyIdField('documents')) {
            $query->where(['company_id' => $companyId]);
        }
        
        return $query->all();
        
    } catch (\Exception $e) {
        Yii::error("Error getting recent documents: " . $e->getMessage());
        return [];
    }
}

}
