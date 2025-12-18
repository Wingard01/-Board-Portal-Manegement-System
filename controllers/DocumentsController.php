<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\Response;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\db\Expression;
use app\models\Documents;
use app\models\DocumentsSearch;
use app\models\DocumentAccess;
use app\models\DocumentAuditLog;
use app\models\AgendaItems;
use app\models\Company;
use app\models\Users;
use app\models\Boards;
use app\models\Committees;
use app\models\BoardMembers;
use app\models\Meetings;
use app\models\CommitteeMembers;
use app\components\NotificationService;

class DocumentsController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'archive' => ['POST'],
                    'publish' => ['POST'],
                    'approve' => ['POST'],
                    'reject' => ['POST'],
                    'grant-access' => ['POST'],
                    'revoke-access' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Documents list - filtered by access rights
     */
 public function actionIndex()
{
    $searchModel = new DocumentsSearch();
    $dataProvider = $searchModel->searchWithAccessControl(Yii::$app->request->queryParams);
    
    // Configure sort explicitly
    $dataProvider->sort->attributes = [
        'created_at' => [
            'asc' => ['documents.created_at' => SORT_ASC],
            'desc' => ['documents.created_at' => SORT_DESC],
        ],
        'document_number' => [
            'asc' => ['documents.document_number' => SORT_ASC],
            'desc' => ['documents.document_number' => SORT_DESC],
        ],
        'title' => [
            'asc' => ['documents.title' => SORT_ASC],
            'desc' => ['documents.title' => SORT_DESC],
        ],
        'status' => [
            'asc' => ['documents.status' => SORT_ASC],
            'desc' => ['documents.status' => SORT_DESC],
        ],
    ];
    
    // Get filter options for the view
    $filterOptions = DocumentsSearch::getFilterOptions();
    
    // Get meetings list directly
    $user = Yii::$app->user->identity;
    $meetingsQuery = Meetings::find()->orderBy(['start_time' => SORT_DESC]);
    
    if ($user && $user->company_id && $user->role !== 'superadmin') {
        $meetingsQuery->where(['company_id' => $user->company_id]);
    }
    
    $meetingsList = ArrayHelper::map(
        $meetingsQuery->all(),
        'id',
        function($model) {
            return $model->title . ' (' . date('d/m/Y', strtotime($model->start_time)) . ')';
        }
    );
    
    return $this->render('index', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
        'filterOptions' => $filterOptions,
        'meetingsList' => $meetingsList,
    ]);
}
    /**
     * View single document with access control
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        // Check access
        if (!$model->canAccess()) {
            throw new ForbiddenHttpException('You do not have permission to view this document.');
        }

        // Increment view count
        $model->incrementViewCount();

        // Get audit logs if user is admin/secretary
        $user = Yii::$app->user->identity;
        $auditLogs = null;
        if (in_array($user->role, ['superadmin', 'admin', 'secretary']) || $model->uploaded_by == $user->id) {
            $auditLogs = $model->getAuditLogs()->limit(20)->all();
        }

        return $this->render('view', [
            'model' => $model,
            'auditLogs' => $auditLogs,
        ]);
    }

    /**
     * Create a document
     */
    public function actionCreate()
    {
        $model = new Documents();
        $model->scenario = Documents::SCENARIO_CREATE;
        $user = Yii::$app->user->identity;

        // Set default values
        $model->uploaded_by = $user->id;
        $model->status = Documents::STATUS_DRAFT;
        $model->approval_status = Documents::APPROVAL_PENDING;
        $model->visibility = Documents::VISIBILITY_COMPANY;

        // Load dropdown data - MUST be loaded before any return statement
        $companyList = $this->getCompanyList($user);
        $boardList = $this->getBoardList($user);
        $committeeList = $this->getCommitteeList($user);
        $usersList = $this->getUsersList($user);
        $assignedUsers = []; // Empty for create

        // Get meetings list - CORRECTED VERSION
        $meetingList = $this->getMeetingList($user);

        if ($model->load(Yii::$app->request->post())) {
            // Auto-assign company for non-superadmin
            if ($user->role !== 'superadmin') {
                $model->company_id = $user->company_id;
            }

            // Handle file upload
            $model->file = UploadedFile::getInstance($model, 'file');
            
            if ($model->file && $this->uploadFile($model)) {
                if ($model->save()) {
                    // Handle specific user access if selected
                    if ($model->visibility === Documents::VISIBILITY_SPECIFIC_USERS) {
                        $selectedUsers = Yii::$app->request->post('selected_users', []);
                        $this->assignAccessToUsers($model->id, $selectedUsers);
                    }

                    $this->sendDocumentNotifications($model, 'created');
                    Yii::$app->session->setFlash('success', 'Document created successfully.');
                    
                    // Redirect based on context
                    if ($model->meeting_id) {
                        return $this->redirect(['meetings/view', 'id' => $model->meeting_id]);
                    }
                    return $this->redirect(['view', 'id' => $model->id]);
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to save document: ' . json_encode($model->errors));
                }
            } else {
                if (!$model->file) {
                    Yii::$app->session->setFlash('error', 'Please upload a file.');
                } else {
                    Yii::$app->session->setFlash('error', 'File upload failed.');
                }
            }
        }

        return $this->render('create', [
            'model' => $model,
            'companyList' => $companyList,
            'boardList' => $boardList,
            'committeeList' => $committeeList,
            'usersList' => $usersList,
            'assignedUsers' => $assignedUsers,
            'meetingList' => $meetingList,
        ]);
    }

    /**
     * UPLOAD DOCUMENT FOR SPECIFIC MEETING - SIMPLIFIED FORM
     */
    public function actionUploadForMeeting($meeting_id)
    {
        $meeting = Meetings::findOne($meeting_id);
        if (!$meeting) {
            throw new NotFoundHttpException('Meeting not found.');
        }

        $user = Yii::$app->user->identity;
        
        // Check if user has access to upload to this meeting
        //if (!$this->canUploadToMeeting($meeting, $user)) {
          //  throw new ForbiddenHttpException('You do not have permission to upload documents to this meeting.');
        //}

        $model = new Documents();
        $model->scenario = Documents::SCENARIO_CREATE;
        
        // Auto-fill meeting-related fields
        $model->meeting_id = $meeting_id;
        $model->company_id = $meeting->company_id;
        $model->title = "Document for " . $meeting->title;
        $model->category = 'Meeting Documents';
        $model->document_type = 'Meeting Related';
        $model->status = Documents::STATUS_DRAFT;
        $model->approval_status = Documents::APPROVAL_PENDING;
        $model->visibility = Documents::VISIBILITY_COMPANY;
        $model->uploaded_by = $user->id;

        if ($model->load(Yii::$app->request->post())) {
            // Ensure meeting association is preserved
            $model->meeting_id = $meeting_id;
            
            // Handle file upload
            $model->file = UploadedFile::getInstance($model, 'file');
            
            if ($model->file && $this->uploadFile($model)) {
                if ($model->save()) {
                    $this->sendDocumentNotifications($model, 'created');
                    Yii::$app->session->setFlash('success', 'Document uploaded successfully and linked to meeting.');
                    return $this->redirect(['meetings/view', 'id' => $meeting_id]);
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to save document: ' . json_encode($model->errors));
                }
            } else {
                if (!$model->file) {
                    Yii::$app->session->setFlash('error', 'Please upload a file.');
                } else {
                    Yii::$app->session->setFlash('error', 'File upload failed.');
                }
            }
        }

        return $this->render('upload-for-meeting', [
            'model' => $model,
            'meeting' => $meeting,
        ]);
    }

    /**
     * Update document
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->scenario = Documents::SCENARIO_UPDATE;
        $user = Yii::$app->user->identity;

        // Check permissions
        if (!$this->canModifyDocument($model, $user)) {
            throw new ForbiddenHttpException('You do not have permission to update this document.');
        }

        // Load dropdown data - MUST be loaded before any return statement
        $companyList = $this->getCompanyList($user);
        $boardList = $this->getBoardList($user);
        $committeeList = $this->getCommitteeList($user);
        $usersList = $this->getUsersList($user);
        $meetingList = $this->getMeetingList($user);

        // Get currently assigned users
        $assignedUsers = ArrayHelper::map($model->accessUsers, 'id', 'id');

        $oldFilePath = $model->file_path;

        if ($model->load(Yii::$app->request->post())) {
            // Handle file upload if new file selected
            $model->file = UploadedFile::getInstance($model, 'file');
            if ($model->file) {
                $this->uploadFile($model, $oldFilePath);
            }

            if ($model->save()) {
                // Update specific user access
                if ($model->visibility === Documents::VISIBILITY_SPECIFIC_USERS) {
                    $selectedUsers = Yii::$app->request->post('selected_users', []);
                    
                    // Remove old access
                    DocumentAccess::deleteAll(['document_id' => $model->id]);
                    
                    // Add new access
                    $this->assignAccessToUsers($model->id, $selectedUsers);
                }

                $this->sendDocumentNotifications($model, 'updated');
                Yii::$app->session->setFlash('success', 'Document updated successfully.');
                
                // Redirect based on context
                if ($model->meeting_id) {
                    return $this->redirect(['meetings/view', 'id' => $model->meeting_id]);
                }
                return $this->redirect(['view', 'id' => $model->id]);
            }

            Yii::$app->session->setFlash('error', 'Failed to update document.');
        }

        return $this->render('update', [
            'model' => $model,
            'companyList' => $companyList,
            'boardList' => $boardList,
            'committeeList' => $committeeList,
            'usersList' => $usersList,
            'assignedUsers' => $assignedUsers,
            'meetingList' => $meetingList,
        ]);
    }

    /**
     * Manage document access for specific users
     */
    public function actionManageAccess($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        // Only admins, secretary, and document owner can manage access
        if (!in_array($user->role, ['superadmin', 'admin', 'secretary']) && $model->uploaded_by != $user->id) {
            throw new ForbiddenHttpException('You do not have permission to manage access.');
        }

        // Get all users in the company
        $availableUsers = Users::find()
            ->where(['company_id' => $model->company_id])
            ->andWhere(['!=', 'id', $user->id]) // Exclude current user
            ->all();

        // Get currently assigned users
        $assignedUsers = $model->accessUsers;

        if (Yii::$app->request->isPost) {
            $selectedUsers = Yii::$app->request->post('users', []);
            
            // Clear existing access
            DocumentAccess::deleteAll(['document_id' => $model->id]);
            
            // Add new access
            foreach ($selectedUsers as $userId) {
                DocumentAccess::grantAccess($model->id, $userId, DocumentAccess::ACCESS_VIEW, $user->id);
            }

            DocumentAuditLog::log($model->id, 'access_updated', $user->id, [
                'user_count' => count($selectedUsers)
            ]);

            Yii::$app->session->setFlash('success', 'Access updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('manage-access', compact('model', 'availableUsers', 'assignedUsers'));
    }

    /**
     * Publish document
     */
    public function actionPublish($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        if (!$this->canPublishDocument($model, $user)) {
            throw new ForbiddenHttpException('You do not have permission to publish this document.');
        }

        if ($model->approval_status !== Documents::APPROVAL_APPROVED) {
            Yii::$app->session->setFlash('error', 'Document must be approved before publishing.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        if ($model->publish($user->id)) {
            $this->sendDocumentNotifications($model, 'published');
            Yii::$app->session->setFlash('success', 'Document published successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to publish document.');
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Approve document
     */
    public function actionApprove($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;
        $notes = Yii::$app->request->post('notes');

        if (!$this->canApproveDocument($model, $user)) {
            throw new ForbiddenHttpException('You do not have permission to approve this document.');
        }

        if ($model->approve($user->id, $notes)) {
            $this->sendDocumentNotifications($model, 'approved');
            Yii::$app->session->setFlash('success', 'Document approved successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to approve document.');
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Reject document
     */
    public function actionReject($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;
        $reason = Yii::$app->request->post('reason');

        if (!$this->canApproveDocument($model, $user)) {
            throw new ForbiddenHttpException('You do not have permission to reject this document.');
        }

        if (!$reason) {
            Yii::$app->session->setFlash('error', 'Please provide a rejection reason.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        if ($model->reject($user->id, $reason)) {
            $this->sendDocumentNotifications($model, 'rejected');
            Yii::$app->session->setFlash('success', 'Document rejected.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to reject document.');
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }


    public function actionDelete($id)
{
    try {
        $model = $this->findModel($id);
        
        // Optional: Store document info before deletion if needed for logging
        $documentName = $model->document_name ?? $model->name;
        
        // If documents are stored as files, delete the physical file
        if ($model->file_path && file_exists($model->file_path)) {
            unlink($model->file_path);
        }
        
        // Delete the database record
        $model->delete();

      
        Yii::$app->session->setFlash('success', 'Document deleted successfully.');
    } catch (NotFoundHttpException $e) {
        Yii::$app->session->setFlash('error', 'Document not found.');
    } catch (\Exception $e) {
        Yii::$app->session->setFlash('error', 'Error deleting document: ' . $e->getMessage());
    }

    return $this->redirect(['index']);
}

    /**
     * Download document with access check
     */
    public function actionDownload($id)
    {
        $model = $this->findModel($id);

        // Check access
        if (!$model->canAccess()) {
            throw new ForbiddenHttpException('You do not have permission to download this document.');
        }

        $filePath = Yii::getAlias('@webroot/uploads/documents/' . $model->file_path);

        if (!file_exists($filePath)) {
            Yii::$app->session->setFlash('error', 'File not found: ' . $model->file_name);
            return $this->redirect(['index']);
        }

        // Increment download count
        $model->incrementDownloadCount();

        $mimeType = @mime_content_type($filePath) ?: 'application/octet-stream';

        return Yii::$app->response->sendFile($filePath, $model->file_name, [
            'inline' => false,
            'mimeType' => $mimeType,
        ]);
    }

    /**
     * View audit log
     */
    public function actionAuditLog($id)
    {
        $model = $this->findModel($id);
        $user = Yii::$app->user->identity;

        // Only admins, secretary, and document owner can view audit log
        if (!in_array($user->role, ['superadmin', 'admin', 'secretary']) && $model->uploaded_by != $user->id) {
            throw new ForbiddenHttpException('You do not have permission to view the audit log.');
        }

        $dataProvider = new ActiveDataProvider([
            'query' => DocumentAuditLog::find()->where(['document_id' => $id])->orderBy(['created_at' => SORT_DESC]),
            'pagination' => ['pageSize' => 50],
        ]);

        return $this->render('audit-log', compact('model', 'dataProvider'));
    }

    /**
     * Helper: Upload file
     */
    protected function uploadFile($model, $oldFilePath = null)
    {
        $fileName = time() . '_' . Yii::$app->security->generateRandomString(8) . '_' . $model->file->name;
        $path = Yii::getAlias('@webroot/uploads/documents/' . $fileName);

        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0775, true);
        }

        if ($model->file->saveAs($path)) {
            $model->file_path = $fileName;
            $model->file_name = $model->file->name;
            $model->file_size = filesize($path);
            $model->file_type = $model->file->extension;
            $model->file_hash = hash_file('sha256', $path);

            // Delete old file if exists
            if ($oldFilePath) {
                $old = Yii::getAlias('@webroot/uploads/documents/' . $oldFilePath);
                if (file_exists($old)) unlink($old);
            }

            return true;
        }

        return false;
    }

    /**
     * Helper: Assign access to multiple users
     */
    protected function assignAccessToUsers($documentId, $userIds)
    {
        foreach ($userIds as $userId) {
            DocumentAccess::grantAccess($documentId, $userId);
        }
    }

    /**
     * Helper: Check if user can modify document
     */
    protected function canModifyDocument($model, $user)
    {
        // Super admin can do anything
        if ($user->role === 'superadmin') {
            return true;
        }

        // Admin and secretary can modify documents in their company
        if (in_array($user->role, ['admin', 'secretary']) && $model->company_id == $user->company_id) {
            return true;
        }

        // Document owner can modify
        if ($model->uploaded_by == $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Helper: Check if user can approve document
     */
    protected function canApproveDocument($model, $user)
    {
        return in_array($user->role, ['superadmin', 'admin', 'secretary', 'board_chair']);
    }

    /**
     * Helper: Check if user can publish document
     */
    protected function canPublishDocument($model, $user)
    {
        return in_array($user->role, ['superadmin', 'admin', 'secretary']);
    }

    /**
     * Helper: Check if user can upload to meeting
     */
    protected function canUploadToMeeting($meeting, $user)
    {
        // Super admin can do anything
        if ($user->role === 'superadmin') {
            return true;
        }

        // Check company access
        if ($meeting->company_id != $user->company_id) {
            return false;
        }

        // Admin, secretary, and board_chair can upload
        if (in_array($user->role, ['admin', 'secretary', 'board_chair'])) {
            return true;
        }

        // Check if user is a participant in the meeting
        $isParticipant = $meeting->getParticipants()
            ->where(['user_id' => $user->id])
            ->exists();

        return $isParticipant;
    }

    /**
     * Helper: Get company list for dropdown
     */
    protected function getCompanyList($user)
    {
        return ($user->role === 'superadmin')
            ? ArrayHelper::map(Company::find()->all(), 'id', 'name')
            : [];
    }

    /**
     * Helper: Get board list for dropdown
     */
    protected function getBoardList($user)
    {
        $query = Boards::find();
        
        if ($user->role !== 'superadmin') {
            $query->where(['company_id' => $user->company_id]);
        }
        
        return ArrayHelper::map($query->all(), 'id', 'name');
    }

    /**
     * Helper: Get committee list for dropdown
     */
    protected function getCommitteeList($user)
    {
        $query = Committees::find();
        
        if ($user->role !== 'superadmin') {
            $query->where(['company_id' => $user->company_id]);
        }
        
        return ArrayHelper::map($query->all(), 'id', 'name');
    }

    /**
     * Helper: Get users list for dropdown
     */
    protected function getUsersList($user)
    {
        $query = Users::find();
        
        if ($user->role !== 'superadmin') {
            $query->where(['company_id' => $user->company_id]);
        }
        
        return ArrayHelper::map($query->all(), 'id', 'name');
    }

    /**
     * Helper: Get meeting list for dropdown - CORRECTED VERSION
     */
    protected function getMeetingList($user)
    {
        $query = Meetings::find()->orderBy(['start_time' => SORT_DESC]);

        if ($user->role !== 'superadmin') {
            $query->where(['company_id' => $user->company_id]);
        }

        $meetings = $query->all();

        return ArrayHelper::map(
            $meetings,
            'id',
            function ($meeting) {
               return $meeting->title . ' (' . date('d M Y H:i', strtotime($meeting->start_time)) . ')';
            }
        );
    }

    /**
     * Helper: Send notifications
     */
    protected function sendDocumentNotifications($document, $action)
    {
        try {
            $userId = Yii::$app->user->id;

            if ($document->meeting_id) {
                $meeting = Meetings::findOne($document->meeting_id);
                if ($meeting) {
                    switch ($action) {
                        case 'created':
                            NotificationService::notifyPapersUploaded($meeting, $userId);
                            break;
                        case 'updated':
                            NotificationService::notifyPapersUpdated($meeting, $userId);
                            break;
                        case 'published':
                            NotificationService::notifyPapersPublished($meeting, $userId);
                            break;
                    }
                    return;
                }
            }

            // Standalone notifications
            $method = 'notifyDocument' . ucfirst($action);
            if (method_exists(NotificationService::class, $method)) {
                NotificationService::$method($document, $userId);
            }

        } catch (\Exception $e) {
            Yii::error('Notification error: ' . $e->getMessage());
        }
    }

    /**
     * Helper: Find model with basic access check
     */
    protected function findModel($id)
    {
        if ($model = Documents::findOne($id)) {
            return $model;
        }
        throw new NotFoundHttpException('Document not found.');
    }
}