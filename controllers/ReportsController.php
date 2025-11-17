<?php
namespace app\controllers;

use app\models\ActionItems;
use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\data\ArrayDataProvider;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;
use app\models\Company;
use app\models\Boards;
use app\models\Committees;
use app\models\Meetings;
use app\models\Resolutions;
use app\models\Task;
use app\models\StrategicPlan;
use app\models\Project;
use app\models\Departments;
use app\models\User;
use app\models\Documents;

class ReportsController extends Controller
{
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
        $companies = Company::find()
            ->where(['parent_id' => null])
            ->orderBy('name')
            ->all();

        return $this->render('index', [
            'companyId' => $company_id,
            'companies' => $companies,
        ]);
    }

    /**
     * Board Composition Report
     */
    public function actionBoards($company_id = null)
    {
        $companyId = $this->getCompanyId($company_id);
        
        $dataProvider = new ActiveDataProvider([
            'query' => Boards::find()
                ->joinWith(['boardMembers', 'company'])
                ->andFilterWhere(['boards.company_id' => $companyId]),
            'pagination' => ['pageSize' => 20],
            'sort' => ['attributes' => ['name', 'created_at']],
        ]);

        return $this->render('boards', [
            'dataProvider' => $dataProvider,
            'companyId' => $companyId,
        ]);
    }

    /**
     * Committee Performance Report
     */
    public function actionCommittees($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    
    $dataProvider = new ActiveDataProvider([
        'query' => Committees::find()
            ->joinWith(['members', 'company', 'department'])
            ->andFilterWhere(['committees.company_id' => $companyId]),
        'pagination' => ['pageSize' => 20],
        'sort' => ['attributes' => ['name', 'status', 'created_at']],
    ]);

    return $this->render('committees', [
        'dataProvider' => $dataProvider,
        'companyId' => $companyId,
    ]);
}
public function actionPrintCommittees($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    
    $query = Committees::find()
        ->joinWith(['members', 'company', 'department'])
        ->andFilterWhere(['committees.company_id' => $companyId]);

    $committees = $query->all();

    return $this->renderPartial('print-committees', [
        'committees' => $committees,
        'companyId' => $companyId,
    ]);
}
private function getCommitteesData($companyId = null)
{
    return Committees::find()
        ->joinWith(['members', 'company', 'department'])
        ->andFilterWhere(['committees.company_id' => $companyId])
        ->all();
}

    /**
     * Director Attendance Report
     */
    public function actionDirectorAttendance($company_id = null)
    {
        $companyId = $this->getCompanyId($company_id);
        
        $dataProvider = new ArrayDataProvider([
            'allModels' => $this->getDirectorAttendanceData($companyId),
            'pagination' => ['pageSize' => 20],
            'sort' => ['attributes' => ['director_name', 'attendance_rate', 'position']],
        ]);

        return $this->render('director-attendance', [
            'dataProvider' => $dataProvider,
            'companyId' => $companyId,
        ]);
    }

    /**
     * Meetings Report
     */
    /**
 * Meetings Report - FIXED
 */
public function actionMeetings($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    
    $dataProvider = new ActiveDataProvider([
        'query' => Meetings::find()
            ->joinWith(['participants', 'createdBy'])
            ->andFilterWhere(['meetings.company_id' => $companyId])
            ->orderBy(['start_time' => SORT_DESC]),
        'pagination' => ['pageSize' => 20],
        'sort' => ['attributes' => ['start_time', 'title', 'status']],
    ]);

    return $this->render('meetings', [
        'dataProvider' => $dataProvider,
        'companyId' => $companyId,
    ]);
}

/**
 * Get Meetings data for export - FIXED
 */
private function getMeetingsData($companyId = null)
{
    return Meetings::find()
        ->joinWith(['participants', 'createdBy'])
        ->andFilterWhere(['meetings.company_id' => $companyId])
        ->all();
}

/**
 * CSV Export for Meetings - FIXED
 */
public function actionExportMeetings($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $meetings = $this->getMeetingsData($companyId);

    if (empty($meetings)) {
        Yii::$app->session->setFlash('warning', 'No meeting data found to export.');
        return $this->redirect(['meetings', 'company_id' => $companyId]);
    }

    return $this->exportCsv($meetings, 'meetings_report', [
        'Title', 'Description', 'Start Time', 'End Time', 'Location', 'Status', 'Participants Count', 'Created By', 'Created Date'
    ], function($meeting) {
        return [
            $meeting->title ?? '',
            $meeting->description ?? '',
            Yii::$app->formatter->asDatetime($meeting->start_time),
            Yii::$app->formatter->asDatetime($meeting->end_time),
            $meeting->location ?? '',
            ucfirst($meeting->status),
            count($meeting->participants),
            $meeting->createdBy->username ?? 'N/A',
            Yii::$app->formatter->asDate($meeting->created_at)
        ];
    });
}

/**
 * Print View for Meetings - FIXED
 */
public function actionPrintMeetings($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $meetings = $this->getMeetingsData($companyId);

    return $this->renderPartial('print-meetings', [
        'meetings' => $meetings,
        'companyId' => $companyId,
    ]);
}

    /**
     * Resolutions Tracking Report
     */
/**
 * Resolutions Tracking Report - FIXED
 */
public function actionResolutions($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    
    $dataProvider = new ActiveDataProvider([
        'query' => Resolutions::find()
            ->joinWith(['meeting', 'createdBy', 'agendaItem'])
            ->andFilterWhere(['meetings.company_id' => $companyId])
            ->orderBy(['resolutions.created_at' => SORT_DESC]),
        'pagination' => ['pageSize' => 20],
        'sort' => ['attributes' => ['resolution_text', 'status', 'meeting.start_time', 'created_at']],
    ]);

    return $this->render('resolutions', [
        'dataProvider' => $dataProvider,
        'companyId' => $companyId,
    ]);
}

/**
 * Get Resolutions data for export - FIXED
 */
private function getResolutionsData($companyId = null)
{
    return Resolutions::find()
        ->joinWith(['meeting', 'createdBy', 'agendaItem'])
        ->andFilterWhere(['meetings.company_id' => $companyId])
        ->all();
}

/**
 * CSV Export for Resolutions - FIXED
 */
public function actionExportResolutions($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $resolutions = $this->getResolutionsData($companyId);

    if (empty($resolutions)) {
        Yii::$app->session->setFlash('warning', 'No resolution data found to export.');
        return $this->redirect(['resolutions', 'company_id' => $companyId]);
    }

    return $this->exportCsv($resolutions, 'resolutions_report', [
        'Resolution Text', 'Status', 'Priority', 'Meeting', 'Meeting Date', 'Agenda Item', 'Created By', 'Approved By', 'Created Date'
    ], function($resolution) {
        return [
            $resolution->resolution_text ?? '',
            ucfirst($resolution->status),
            $resolution->priority ?? 'N/A',
            $resolution->meeting->title ?? 'N/A',
            $resolution->meeting ? Yii::$app->formatter->asDate($resolution->meeting->start_time) : 'N/A',
            $resolution->agendaItem->title ?? 'N/A',
            $resolution->createdBy->username ?? 'N/A',
            $resolution->approvedBy->username ?? 'N/A',
            Yii::$app->formatter->asDate($resolution->created_at)
        ];
    });
}

/**
 * Print View for Resolutions - FIXED
 */
public function actionPrintResolutions($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $resolutions = $this->getResolutionsData($companyId);

    return $this->renderPartial('print-resolutions', [
        'resolutions' => $resolutions,
        'companyId' => $companyId,
    ]);
}

    /**
     * Action Items Report
     */
   /**
 * Action Items Report - FIXED
 */
public function actionActionItems($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    
    $dataProvider = new ActiveDataProvider([
        'query' => ActionItems::find()
            ->joinWith(['assignedTo', 'meeting', 'agendaItem'])
            ->andFilterWhere(['action_items.company_id' => $companyId])
            ->orderBy(['due_date' => SORT_ASC]),
        'pagination' => ['pageSize' => 20],
        'sort' => ['attributes' => ['description', 'status', 'due_date']],
    ]);

    return $this->render('action-items', [
        'dataProvider' => $dataProvider,
        'companyId' => $companyId,
    ]);
}

/**
 * Get Action Items data for export - FIXED
 */
private function getActionItemsData($companyId = null)
{
    return ActionItems::find()
        ->joinWith(['assignedTo', 'meeting', 'agendaItem'])
        ->andFilterWhere(['action_items.company_id' => $companyId])
        ->all();
}

/**
 * CSV Export for Action Items - FIXED
 */
public function actionExportActionItems($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $actionItems = $this->getActionItemsData($companyId);

    if (empty($actionItems)) {
        Yii::$app->session->setFlash('warning', 'No action items found to export.');
        return $this->redirect(['action-items', 'company_id' => $companyId]);
    }

    return $this->exportCsv($actionItems, 'action_items_report', [
        'Description', 'Status', 'Due Date', 'Assigned To', 'Meeting', 'Agenda Item', 'Created Date'
    ], function($actionItem) {
        return [
            $actionItem->description ?? '',
            ucfirst($actionItem->status),
            Yii::$app->formatter->asDate($actionItem->due_date),
            $actionItem->assignedTo->username ?? 'N/A',
            $actionItem->meeting->title ?? 'N/A',
            $actionItem->agendaItem->title ?? 'N/A',
            Yii::$app->formatter->asDate($actionItem->created_at)
        ];
    });
}

/**
 * Print View for Action Items - FIXED
 */
public function actionPrintActionItems($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $actionItems = $this->getActionItemsData($companyId);

    return $this->renderPartial('print-action-items', [
        'actionItems' => $actionItems,
        'companyId' => $companyId,
    ]);
}

    /**
     * Strategic Plans Report
     */
    public function actionStrategicPlans($company_id = null)
    {
        $companyId = $this->getCompanyId($company_id);
        
        $dataProvider = new ActiveDataProvider([
            'query' => StrategicPlan::find()
                ->andFilterWhere(['company_id' => $companyId])
                ->orderBy(['year' => SORT_DESC, 'created_at' => SORT_DESC]),
            'pagination' => ['pageSize' => 20],
            'sort' => ['attributes' => ['title', 'year', 'status', 'created_at']],
        ]);

        return $this->render('strategic-plans', [
            'dataProvider' => $dataProvider,
            'companyId' => $companyId,
        ]);
    }

    /**
     * Projects Report
     */
    public function actionProjects($company_id = null)
    {
        $companyId = $this->getCompanyId($company_id);
        
        $dataProvider = new ActiveDataProvider([
            'query' => Project::find()
                ->joinWith(['department', 'manager'])
                ->andFilterWhere(['company_id' => $companyId])
                ->orderBy(['start_date' => SORT_DESC]),
            'pagination' => ['pageSize' => 20],
            'sort' => ['attributes' => ['name', 'status', 'start_date', 'end_date']],
        ]);

        return $this->render('projects', [
            'dataProvider' => $dataProvider,
            'companyId' => $companyId,
        ]);
    }

    /**
     * Department Performance Report
     */
    /**
 * Department Performance Report - FIXED
 */
/**
 * Department Performance Report - FIXED
 */
public function actionDepartmentPerformance($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    
    $query = Departments::find()
        ->joinWith(['departmentHead', 'members', 'company'])
        ->andFilterWhere(['departments.company_id' => $companyId])
        ->orderBy(['departments.name' => SORT_ASC]);

    $departments = $query->all();
    
    // Pre-calculate performance data
    $performanceData = [];
    foreach ($departments as $department) {
        $performanceData[$department->id] = [
            'score' => $this->calculateDepartmentPerformance($department),
            'color' => $this->getPerformanceColor($this->calculateDepartmentPerformance($department))
        ];
    }

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
        'pagination' => ['pageSize' => 20],
    ]);

    return $this->render('department-performance', [
        'dataProvider' => $dataProvider,
        'companyId' => $companyId,
        'performanceData' => $performanceData,
    ]);
}

/**
 * Calculate department performance score
 */
private function calculateDepartmentPerformance($department)
{
    // This is a sample calculation - replace with your actual performance metrics
    $score = 75; // Base score
    
    // For now, return a sample score based on member count
    $memberCount = count($department->members);
    if ($memberCount > 0) {
        $score = min(100, 70 + ($memberCount * 2));
    }
    
    return $score;
}

/**
 * Get performance color based on score
 */
private function getPerformanceColor($score)
{
    return $score >= 80 ? 'success' : ($score >= 60 ? 'warning' : 'danger');
}

/**
 * Get Departments data for export - FIXED
 */
private function getDepartmentsData($companyId = null)
{
    return Departments::find()
        ->joinWith(['departmentHead', 'members', 'company'])
        ->andFilterWhere(['departments.company_id' => $companyId])
        ->all();
}

/**
 * CSV Export for Department Performance - FIXED
 */
public function actionExportDepartmentPerformance($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $departments = $this->getDepartmentsData($companyId);

    if (empty($departments)) {
        Yii::$app->session->setFlash('warning', 'No department data found to export.');
        return $this->redirect(['department-performance', 'company_id' => $companyId]);
    }

    return $this->exportCsv($departments, 'department_performance_report', [
        'Department Name', 'Description', 'Company', 'Department Head', 'Members Count', 'Created Date'
    ], function($department) {
        return [
            $department->name ?? '',
            $department->description ?? '',
            $department->company->name ?? 'N/A',
            $department->departmentHead->username ?? 'N/A',
            count($department->members),
            Yii::$app->formatter->asDate($department->created_at)
        ];
    });
}

/**
 * Print View for Department Performance - FIXED
 */
public function actionPrintDepartmentPerformance($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $departments = $this->getDepartmentsData($companyId);

    return $this->renderPartial('print-department-performance', [
        'departments' => $departments,
        'companyId' => $companyId,
    ]);
}

    /**
     * Documents Report
     */
   /**
 * Documents Report - FIXED
 */
public function actionDocuments($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    
    $dataProvider = new ActiveDataProvider([
        'query' => Documents::find()
            ->joinWith(['uploader', 'meeting', 'agendaItem'])
            ->andFilterWhere(['documents.company_id' => $companyId])
            ->orderBy(['documents.created_at' => SORT_DESC]),
        'pagination' => ['pageSize' => 20],
        'sort' => ['attributes' => ['file_name', 'document_type', 'created_at']],
    ]);

    return $this->render('documents', [
        'dataProvider' => $dataProvider,
        'companyId' => $companyId,
    ]);
}

/**
 * Get Documents data for export - FIXED
 */
private function getDocumentsData($companyId = null)
{
    return Documents::find()
        ->joinWith(['uploader', 'meeting', 'agendaItem'])
        ->andFilterWhere(['documents.company_id' => $companyId])
        ->all();
}

/**
 * CSV Export for Documents - FIXED
 */
public function actionExportDocuments($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $documents = $this->getDocumentsData($companyId);

    if (empty($documents)) {
        Yii::$app->session->setFlash('warning', 'No document data found to export.');
        return $this->redirect(['documents', 'company_id' => $companyId]);
    }

    return $this->exportCsv($documents, 'documents_report', [
        'File Name', 'Document Type', 'File Type', 'File Size', 'Uploaded By', 'Meeting', 'Agenda Item', 'Status', 'Created Date'
    ], function($document) {
        return [
            $document->file_name ?? '',
            $document->document_type ?? '',
            $document->file_type ?? '',
            Yii::$app->formatter->asShortSize($document->file_size ?? 0),
            $document->uploader->username ?? 'N/A',
            $document->meeting->title ?? 'N/A',
            $document->agendaItem->title ?? 'N/A',
            ucfirst($document->status),
            Yii::$app->formatter->asDate($document->created_at)
        ];
    });
}

/**
 * Print View for Documents - FIXED
 */
public function actionPrintDocuments($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $documents = $this->getDocumentsData($companyId);

    return $this->renderPartial('print-documents', [
        'documents' => $documents,
        'companyId' => $companyId,
    ]);
}

    /**
     * Users Report
     */
  /**
 * Users Report - FIXED
 */
public function actionUsers($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    
    $dataProvider = new ActiveDataProvider([
        'query' => User::find()
            ->joinWith(['company'])
            ->andFilterWhere(['users.company_id' => $companyId])
            ->orderBy(['users.username' => SORT_ASC]),
        'pagination' => ['pageSize' => 20],
        'sort' => ['attributes' => ['username', 'email', 'role_name', 'created_at']],
    ]);

    return $this->render('users', [
        'dataProvider' => $dataProvider,
        'companyId' => $companyId,
    ]);
}

/**
 * Get Users data for export - FIXED
 */
private function getUsersData($companyId = null)
{
    return User::find()
        ->joinWith(['company'])
        ->andFilterWhere(['users.company_id' => $companyId])
        ->all();
}

/**
 * CSV Export for Users - FIXED
 */
public function actionExportUsers($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $users = $this->getUsersData($companyId);

    if (empty($users)) {
        Yii::$app->session->setFlash('warning', 'No user data found to export.');
        return $this->redirect(['users', 'company_id' => $companyId]);
    }

    return $this->exportCsv($users, 'users_report', [
        'Username', 'Email', 'Full Name', 'Role Name', 'Role Level', 'Company', 'Phone', 'Created Date'
    ], function($user) {
        return [
            $user->username ?? '',
            $user->email ?? '',
            $user->getFullName(),
            $user->role_name ?? 'N/A',
            $user->role_level ?? 'N/A',
            $user->company->name ?? 'N/A',
            $user->phone ?? 'N/A',
            Yii::$app->formatter->asDate($user->created_at)
        ];
    });
}

/**
 * Print View for Users - FIXED
 */
public function actionPrintUsers($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $users = $this->getUsersData($companyId);

    return $this->renderPartial('print-users', [
        'users' => $users,
        'companyId' => $companyId,
    ]);
}
    // ==================== EXPORT METHODS ====================

    /**
     * CSV Export for Boards
     */
    public function actionExportBoards($company_id = null)
    {
        $companyId = $this->getCompanyId($company_id);
        $boards = $this->getBoardsData($companyId);

        if (empty($boards)) {
            Yii::$app->session->setFlash('warning', 'No board data found to export.');
            return $this->redirect(['boards', 'company_id' => $companyId]);
        }

        return $this->exportCsv($boards, 'boards_report', [
            'Board Name', 'Description', 'Company', 'Members Count', 'Created Date'
        ], function($board) {
            return [
                $board->name ?? '',
                $board->description ?? '',
                $board->company->name ?? 'N/A',
                count($board->boardMembers),
                Yii::$app->formatter->asDate($board->created_at)
            ];
        });
    }

    /**
     * Print View for Boards
     */
    public function actionPrintBoards($company_id = null)
    {
        $companyId = $this->getCompanyId($company_id);
        $boards = $this->getBoardsData($companyId);

        return $this->renderPartial('print-boards', [
            'boards' => $boards,
            'companyId' => $companyId,
        ]);
    }

    
    /**
     * Export All Reports
     */
    // public function actionExportAll($company_id = null)
    // {
    //     $companyId = $this->getCompanyId($company_id);
        
    //     Yii::$app->session->setFlash('info', 'Bulk export feature will be implemented soon.');
    //     return $this->redirect(['index', 'company_id' => $companyId]);
    // }

    // ==================== AJAX METHODS ====================

    public function actionGetExecutiveSummary($company_id = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $companyId = $this->getCompanyId($company_id);
        
        return [
            'totalCompanies' => $this->getTotalCompanies($companyId),
            'activeBoards' => $this->getActiveBoards($companyId),
            'upcomingMeetings' => $this->getUpcomingMeetings($companyId),
            'pendingResolutions' => $this->getPendingResolutions($companyId),
            'overdueTasks' => $this->getOverdueTasks($companyId),
            'totalUsers' => $this->getTotalUsers($companyId),
        ];
    }

    public function actionGetEntityPath($company_id)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $company = Company::findOne($company_id);
        return ['path' => $company ? $this->getCompanyHierarchyPath($company) : 'All Entities'];
    }

    // ==================== HELPER METHODS ====================

    /**
     * Get company ID with fallback
     */
    private function getCompanyId($company_id = null)
    {
        return $company_id ?: Yii::$app->user->identity->company_id;
    }

    /**
     * Generic CSV export method
     */
    private function exportCsv($data, $filename, $headers, $rowCallback)
    {
        try {
            Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '_' . date('Y-m-d') . '.csv"');
            header('Pragma: no-cache');
            header('Expires: 0');

            $output = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fputs($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
            
            // Add headers
            fputcsv($output, $headers, ',', '"');
            
            // Add data rows
            foreach ($data as $item) {
                fputcsv($output, $rowCallback($item), ',', '"');
            }
            
            fclose($output);
            Yii::$app->end();
            
        } catch (\Exception $e) {
            Yii::error('CSV Export Error: ' . $e->getMessage());
            Yii::$app->session->setFlash('error', 'Error generating CSV export: ' . $e->getMessage());
            return $this->redirect(Yii::$app->request->referrer ?: ['index']);
        }
    }

    /**
     * Data providers for exports
     */
    private function getBoardsData($companyId = null)
    {
        return Boards::find()
            ->joinWith(['boardMembers', 'company'])
            ->andFilterWhere(['boards.company_id' => $companyId])
            ->all();
    }

    

    private function getDirectorAttendanceData($companyId = null)
    {
        // Sample data - replace with actual implementation
        return [
            [
                'director_name' => 'John Smith',
                'position' => 'Chairman',
                'total_meetings' => 12,
                'attended' => 10,
                'attendance_rate' => '83%',
                'last_meeting' => '2024-01-15'
            ],
            [
                'director_name' => 'Sarah Johnson',
                'position' => 'CEO',
                'total_meetings' => 12,
                'attended' => 11,
                'attendance_rate' => '92%',
                'last_meeting' => '2024-01-15'
            ],
        ];
    }

    /**
     * Executive summary helpers
     */
    private function getTotalCompanies($companyId)
    {
        return $companyId ? 1 : Company::find()->count();
    }

    private function getActiveBoards($companyId)
    {
        $query = Boards::find()->where(['status' => 'active']);
        return $companyId ? $query->andWhere(['company_id' => $companyId])->count() : $query->count();
    }

    private function getUpcomingMeetings($companyId)
    {
        $query = Meetings::find()
            ->where(['>=', 'meeting_date', date('Y-m-d')])
            ->andWhere(['status' => 'scheduled']);
            
        return $companyId ? $query->andWhere(['company_id' => $companyId])->count() : $query->count();
    }

    private function getPendingResolutions($companyId)
    {
        $query = Resolutions::find()->where(['status' => 'pending']);
        return $companyId ? $query->andWhere(['company_id' => $companyId])->count() : $query->count();
    }

    private function getOverdueTasks($companyId)
    {
        $query = Task::find()
            ->where(['<', 'due_date', date('Y-m-d')])
            ->andWhere(['status' => 'pending']);
            
        return $companyId ? $query->andWhere(['company_id' => $companyId])->count() : $query->count();
    }

    private function getTotalUsers($companyId)
    {
        $query = User::find()->where(['status' => 'active']);
        return $companyId ? $query->andWhere(['company_id' => $companyId])->count() : $query->count();
    }

    private function getCompanyHierarchyPath(Company $company)
    {
        $path = [$company->name];
        $parent = $company->parent;
        
        while ($parent) {
            array_unshift($path, $parent->name);
            $parent = $parent->parent;
        }
        
        return implode(' → ', $path);
    }
    public function actionExportCommittees($company_id = null)
{
    $companyId = $this->getCompanyId($company_id);
    $committees = $this->getCommitteesData($companyId);

    if (empty($committees)) {
        Yii::$app->session->setFlash('warning', 'No committee data found to export.');
        return $this->redirect(['committees', 'company_id' => $companyId]);
    }

    return $this->exportCsv($committees, 'committees_report', [
        'Committee Name', 'Description', 'Company', 'Department', 'Members Count', 'Status', 'Created Date'
    ], function($committee) {
        return [
            $committee->name ?? '',
            $committee->description ?? '',
            $committee->company->name ?? 'N/A',
            $committee->department->name ?? 'N/A',
            count($committee->members),
            ucfirst($committee->status),
            Yii::$app->formatter->asDate($committee->created_at)
        ];
    });
}

}