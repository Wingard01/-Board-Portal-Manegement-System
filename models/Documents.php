<?php
namespace app\models;

use Yii;
use yii\web\UploadedFile;
use yii\db\Expression;

/**
 * Enhanced Documents Model with Access Control
 */
class Documents extends \yii\db\ActiveRecord
{
    public $file; // For file uploads

    // Visibility constants
    const VISIBILITY_COMPANY = 'company';
    const VISIBILITY_BOARD = 'board';
    const VISIBILITY_COMMITTEE = 'committee';
    const VISIBILITY_SPECIFIC_USERS = 'specific_users';

    // Confidentiality levels
    const CONFIDENTIALITY_PUBLIC = 'public';
    const CONFIDENTIALITY_CONFIDENTIAL = 'confidential';
    const CONFIDENTIALITY_RESTRICTED = 'restricted';
    const CONFIDENTIALITY_TOP_SECRET = 'top_secret';

    // Status constants
    const STATUS_DRAFT = 'draft';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_APPROVED = 'approved';
    const STATUS_PUBLISHED = 'published';
    const STATUS_ARCHIVED = 'archived';

    // Approval status
    const APPROVAL_PENDING = 'pending';
    const APPROVAL_APPROVED = 'approved';
    const APPROVAL_REJECTED = 'rejected';

    // Scenarios
    const SCENARIO_CREATE = 'create';
    const SCENARIO_UPDATE = 'update';
    const SCENARIO_CREATE_VERSION = 'create_version';

    public static function tableName()
    {
        return 'documents';
    }

    public function rules()
    {
        return [
            [['title', 'category', 'uploaded_by', 'visibility'], 'required'],
            [['file_name', 'file_path'], 'required', 'on' => [self::SCENARIO_UPDATE]],
            
            ['file', 'required', 'on' => [self::SCENARIO_CREATE, self::SCENARIO_CREATE_VERSION]],
            ['file', 'file', 
                'skipOnEmpty' => true,
                'extensions' => 'pdf, doc, docx, xlsx, xls, ppt, pptx, jpg, png, jpeg',
                'checkExtensionByMimeType' => false,
                'maxSize' => 100 * 1024 * 1024,
                'on' => [self::SCENARIO_CREATE, self::SCENARIO_UPDATE, self::SCENARIO_CREATE_VERSION]
            ],
            
            [['meeting_id', 'agenda_item_id', 'company_id', 'file_size', 'uploaded_by', 
              'parent_document_id', 'published_by', 'approved_by', 'archived_by', 
              'view_count', 'download_count', 'board_id', 'committee_id'], 'integer'],
            
            [['is_latest_version', 'is_published', 'is_archived'], 'boolean'],
            [['description', 'version_notes', 'rejection_reason'], 'string'],
            
            [['published_at', 'approved_at', 'archived_at', 
              'last_accessed_at', 'created_at', 'updated_at'], 'safe'],
            
            [['title', 'file_name'], 'string', 'max' => 255],
            [['document_number'], 'string', 'max' => 100],
            [['category', 'sub_category', 'document_type'], 'string', 'max' => 100],
            [['file_path'], 'string', 'max' => 500],
            [['file_type', 'confidentiality_level', 'status', 'approval_status', 'visibility', 'access_mode'], 'string', 'max' => 50],
            [['file_hash'], 'string', 'max' => 64],
            [['version'], 'string', 'max' => 20],
            
            [['document_number'], 'unique'],
            
            [['visibility'], 'in', 'range' => [
                self::VISIBILITY_COMPANY,
                self::VISIBILITY_BOARD,
                self::VISIBILITY_COMMITTEE,
                self::VISIBILITY_SPECIFIC_USERS
            ]],
            
            [['confidentiality_level'], 'default', 'value' => self::CONFIDENTIALITY_CONFIDENTIAL],
            [['status'], 'default', 'value' => self::STATUS_DRAFT],
            [['approval_status'], 'default', 'value' => self::APPROVAL_PENDING],
            [['visibility'], 'default', 'value' => self::VISIBILITY_COMPANY],
            [['version'], 'default', 'value' => '1.0'],
            [['is_latest_version'], 'default', 'value' => true],
            [['is_published'], 'default', 'value' => false],
            [['is_archived'], 'default', 'value' => false],
            [['view_count', 'download_count'], 'default', 'value' => 0],
            
            // Validate board_id required when visibility = board
            ['board_id', 'required', 'when' => function($model) {
                return $model->visibility === self::VISIBILITY_BOARD;
            }, 'message' => 'Board is required when visibility is set to Board'],
            
            // Validate committee_id required when visibility = committee
            ['committee_id', 'required', 'when' => function($model) {
                return $model->visibility === self::VISIBILITY_COMMITTEE;
            }, 'message' => 'Committee is required when visibility is set to Committee'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'description' => 'Description',
            'document_number' => 'Document Number',
            'category' => 'Category',
            'sub_category' => 'Sub Category',
            'document_type' => 'Document Type',
            'file_name' => 'File Name',
            'file_path' => 'File Path',
            'file_type' => 'File Type',
            'file_size' => 'File Size',
            'file_hash' => 'File Hash',
            'version' => 'Version',
            'parent_document_id' => 'Parent Document',
            'is_latest_version' => 'Is Latest Version',
            'version_notes' => 'Version Notes',
            'meeting_id' => 'Meeting',
            'agenda_item_id' => 'Agenda Item',
            'company_id' => 'Company/Branch',
            'board_id' => 'Board',
            'committee_id' => 'Committee',
            'visibility' => 'Visibility',
            'access_mode' => 'Access Mode',
            'confidentiality_level' => 'Confidentiality Level',
            'status' => 'Status',
            'is_published' => 'Published',
            'published_at' => 'Published At',
            'published_by' => 'Published By',
            'approval_status' => 'Approval Status',
            'approved_by' => 'Approved By',
            'approved_at' => 'Approved At',
            'rejection_reason' => 'Rejection Reason',
            'is_archived' => 'Archived',
            'archived_at' => 'Archived At',
            'archived_by' => 'Archived By',
            'uploaded_by' => 'Uploaded By',
            'view_count' => 'View Count',
            'download_count' => 'Download Count',
            'last_accessed_at' => 'Last Accessed At',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'file' => 'Upload File',
        ];
    }

    // Relations
    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }

    public function getAgendaItem()
    {
        return $this->hasOne(AgendaItems::class, ['id' => 'agenda_item_id']);
    }

    public function getBoard()
    {
        return $this->hasOne(Boards::class, ['id' => 'board_id']);
    }

    public function getCommittee()
    {
        return $this->hasOne(Committees::class, ['id' => 'committee_id']);
    }

    public function getUploader()
    {
        return $this->hasOne(Users::class, ['id' => 'uploaded_by']);
    }

    public function getPublisher()
    {
        return $this->hasOne(Users::class, ['id' => 'published_by']);
    }

    public function getApprover()
    {
        return $this->hasOne(Users::class, ['id' => 'approved_by']);
    }

    public function getArchiver()
    {
        return $this->hasOne(Users::class, ['id' => 'archived_by']);
    }

    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    public function getParentDocument()
    {
        return $this->hasOne(Documents::class, ['id' => 'parent_document_id']);
    }

    public function getVersions()
    {
        return $this->hasMany(Documents::class, ['parent_document_id' => 'id'])
                    ->orderBy(['version' => SORT_DESC]);
    }

    public function getDocumentAccess()
    {
        return $this->hasMany(DocumentAccess::class, ['document_id' => 'id']);
    }

    public function getAccessUsers()
    {
        return $this->hasMany(Users::class, ['id' => 'user_id'])
                    ->viaTable('document_access', ['document_id' => 'id']);
    }

    public function getAuditLogs()
    {
        return $this->hasMany(DocumentAuditLog::class, ['document_id' => 'id'])
                    ->orderBy(['created_at' => SORT_DESC]);
    }

    // Static methods for dropdown options
    public static function getVisibilityOptions()
    {
        return [
            self::VISIBILITY_COMPANY => 'Company-wide',
            self::VISIBILITY_BOARD => 'Board Members Only',
            self::VISIBILITY_COMMITTEE => 'Committee Members Only',
            self::VISIBILITY_SPECIFIC_USERS => 'Specific Users',
        ];
    }

    public static function getConfidentialityLevels()
    {
        return [
            self::CONFIDENTIALITY_PUBLIC => 'Public',
            self::CONFIDENTIALITY_CONFIDENTIAL => 'Confidential',
            self::CONFIDENTIALITY_RESTRICTED => 'Restricted',
            self::CONFIDENTIALITY_TOP_SECRET => 'Top Secret',
        ];
    }

    public static function getStatuses()
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_UNDER_REVIEW => 'Under Review',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_PUBLISHED => 'Published',
            self::STATUS_ARCHIVED => 'Archived',
        ];
    }

    public static function getApprovalStatuses()
    {
        return [
            self::APPROVAL_PENDING => 'Pending',
            self::APPROVAL_APPROVED => 'Approved',
            self::APPROVAL_REJECTED => 'Rejected',
        ];
    }

    /**
     * Get confidentiality level label
     */
    public function getConfidentialityLevelLabel()
    {
        $levels = self::getConfidentialityLevels();
        return $levels[$this->confidentiality_level] ?? $this->confidentiality_level;
    }

    /**
     * Get status label
     */
    public function getStatusLabel()
    {
        $statuses = self::getStatuses();
        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Get approval status label
     */
    public function getApprovalStatusLabel()
    {
        $statuses = self::getApprovalStatuses();
        return $statuses[$this->approval_status] ?? $this->approval_status;
    }

    /**
     * Get visibility label
     */
    public function getVisibilityLabel()
    {
        $options = self::getVisibilityOptions();
        return $options[$this->visibility] ?? $this->visibility;
    }

    /**
     * Check if current user can access this document
     */
    public function canAccess($userId = null)
    {
        if ($userId === null) {
            $userId = Yii::$app->user->id;
        }

        $user = Users::findOne($userId);
        if (!$user) {
            return false;
        }

        // Super admin can access everything
        if ($user->role === 'superadmin') {
            return true;
        }

        // Check if document is published (draft documents only accessible by creator and admins)
        if (!$this->is_published && $this->uploaded_by != $userId && !in_array($user->role, ['admin', 'secretary'])) {
            return false;
        }

        // Check visibility rules
        switch ($this->visibility) {
            case self::VISIBILITY_COMPANY:
                return $user->company_id == $this->company_id;

            case self::VISIBILITY_BOARD:
                if (!$this->board_id) return false;
                return BoardMembers::find()
                    ->where(['board_id' => $this->board_id, 'user_id' => $userId])
                    ->exists();

            case self::VISIBILITY_COMMITTEE:
                if (!$this->committee_id) return false;
                return CommitteeMembers::find()
                    ->where(['committee_id' => $this->committee_id, 'user_id' => $userId])
                    ->exists();

            case self::VISIBILITY_SPECIFIC_USERS:
                return DocumentAccess::find()
                    ->where(['document_id' => $this->id, 'user_id' => $userId])
                    ->exists();

            default:
                return false;
        }
    }

    /**
     * Log document action
     */
    public function logAction($action, $details = null, $userId = null)
    {
        if ($userId === null) {
            $userId = Yii::$app->user->id;
        }

        $log = new DocumentAuditLog();
        $log->document_id = $this->id;
        $log->user_id = $userId;
        $log->action = $action;
        $log->details = $details ? json_encode($details) : null;
        $log->ip_address = Yii::$app->request->userIP;
        $log->user_agent = Yii::$app->request->userAgent;
        $log->save(false);
    }

    /**
     * Increment view count with audit log
     */
    public function incrementViewCount()
    {
        $this->updateCounters(['view_count' => 1]);
        $this->updateAttributes(['last_accessed_at' => new Expression('NOW()')]);
        $this->logAction('viewed');
    }

    /**
     * Increment download count with audit log
     */
    public function incrementDownloadCount()
    {
        $this->updateCounters(['download_count' => 1]);
        $this->updateAttributes(['last_accessed_at' => new Expression('NOW()')]);
        $this->logAction('downloaded');
    }

    /**
     * Publish document
     */
    public function publish($userId)
    {
        $this->is_published = true;
        $this->published_at = new Expression('NOW()');
        $this->published_by = $userId;
        $this->status = self::STATUS_PUBLISHED;
        
        if ($this->save(false)) {
            $this->logAction('published', ['published_by' => $userId], $userId);
            return true;
        }
        return false;
    }

    /**
     * Approve document
     */
    public function approve($userId, $notes = null)
    {
        $this->approval_status = self::APPROVAL_APPROVED;
        $this->approved_by = $userId;
        $this->approved_at = new Expression('NOW()');
        $this->status = self::STATUS_APPROVED;
        if ($notes) {
            $this->version_notes = $notes;
        }
        
        if ($this->save(false)) {
            $this->logAction('approved', ['notes' => $notes], $userId);
            return true;
        }
        return false;
    }

    /**
     * Reject document
     */
    public function reject($userId, $reason)
    {
        $this->approval_status = self::APPROVAL_REJECTED;
        $this->approved_by = $userId;
        $this->approved_at = new Expression('NOW()');
        $this->rejection_reason = $reason;
        
        if ($this->save(false)) {
            $this->logAction('rejected', ['reason' => $reason], $userId);
            return true;
        }
        return false;
    }

    /**
     * Archive document
     */
    public function archive($userId)
    {
        $this->is_archived = true;
        $this->archived_at = new Expression('NOW()');
        $this->archived_by = $userId;
        $this->status = self::STATUS_ARCHIVED;
        
        if ($this->save(false)) {
            $this->logAction('archived', null, $userId);
            return true;
        }
        return false;
    }

    /**
     * Generate document number
     */
    public function generateDocumentNumber()
    {
        $prefix = 'DOC';
        $year = date('Y');
        $lastDoc = self::find()
            ->where(['like', 'document_number', "$prefix-$year-", false])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        if ($lastDoc && preg_match('/DOC-\d{4}-(\d+)/', $lastDoc->document_number, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $year, $nextNumber);
    }

    /**
     * Before save
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                if (empty($this->document_number)) {
                    $this->document_number = $this->generateDocumentNumber();
                }
                $this->created_at = new Expression('NOW()');
            }
            $this->updated_at = new Expression('NOW()');
            return true;
        }
        return false;
    }

    /**
     * After save
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        
        if ($insert) {
            $this->logAction('created');
        } else {
            $this->logAction('updated', ['changed' => array_keys($changedAttributes)]);
        }
    }
}