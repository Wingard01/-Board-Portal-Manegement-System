<?php
namespace app\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "documents".
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string|null $document_number
 * @property string $category
 * @property string|null $sub_category
 * @property string|null $document_type
 * @property string $file_name
 * @property string $file_path
 * @property string|null $file_type
 * @property int|null $file_size
 * @property string|null $file_hash
 * @property string|null $version
 * @property int|null $parent_document_id
 * @property bool|null $is_latest_version
 * @property string|null $version_notes
 * @property int|null $meeting_id
 * @property int|null $agenda_item_id
 * @property int $company_id
 * @property string|null $confidentiality_level
 * @property string|null $status
 * @property bool|null $is_published
 * @property string|null $published_at
 * @property int|null $published_by
 * @property string|null $approval_status
 * @property int|null $approved_by
 * @property string|null $approved_at
 * @property string|null $rejection_reason
 * @property string|null $expiry_date
 * @property bool|null $is_archived
 * @property string|null $archived_at
 * @property int|null $archived_by
 * @property int $uploaded_by
 * @property int|null $responsible_person
 * @property int|null $view_count
 * @property int|null $download_count
 * @property string|null $last_accessed_at
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Meetings $meeting
 * @property AgendaItems $agendaItem
 * @property Users $uploader
 * @property Users $publisher
 * @property Users $approver
 * @property Users $archiver
 * @property Users $responsiblePerson
 * @property Companies $company
 * @property Documents $parentDocument
 * @property Documents[] $versions
 */
class Documents extends \yii\db\ActiveRecord
{
    public $file; // For file uploads

    // Constants for confidentiality levels
    const CONFIDENTIALITY_PUBLIC = 'public';
    const CONFIDENTIALITY_CONFIDENTIAL = 'confidential';
    const CONFIDENTIALITY_RESTRICTED = 'restricted';
    const CONFIDENTIALITY_TOP_SECRET = 'top_secret';

    // Constants for status
    const STATUS_DRAFT = 'draft';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_APPROVED = 'approved';
    const STATUS_PUBLISHED = 'published';
    const STATUS_ARCHIVED = 'archived';

    // Constants for approval status
    const APPROVAL_PENDING = 'pending';
    const APPROVAL_APPROVED = 'approved';
    const APPROVAL_REJECTED = 'rejected';

    // Scenarios
    const SCENARIO_CREATE = 'create';
    const SCENARIO_UPDATE = 'update';
    const SCENARIO_CREATE_VERSION = 'create_version';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'documents';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // Required fields
            [['title', 'category', 'uploaded_by'], 'required'],
            [['file_name', 'file_path'], 'required', 'on' => [self::SCENARIO_UPDATE]],
            
            // File validation - SIMPLIFIED to avoid finfo_file issues
            ['file', 'required', 'on' => [self::SCENARIO_CREATE, self::SCENARIO_CREATE_VERSION]],
            ['file', 'file', 
                'skipOnEmpty' => true,
                'extensions' => 'pdf, doc, docx, xlsx, xls, ppt, pptx, jpg, png, jpeg',
                'checkExtensionByMimeType' => false, // IMPORTANT: Disables finfo_file usage
                'maxSize' => 100 * 1024 * 1024, // 100MB
                'on' => [self::SCENARIO_CREATE, self::SCENARIO_UPDATE, self::SCENARIO_CREATE_VERSION]
            ],
            
            // Integer fields
            [['meeting_id', 'agenda_item_id', 'company_id', 'file_size', 'uploaded_by', 
              'parent_document_id', 'published_by', 'approved_by', 'archived_by', 
              'responsible_person', 'view_count', 'download_count'], 'integer'],
            
            // Boolean fields
            [['is_latest_version', 'is_published', 'is_archived'], 'boolean'],
            
            // Text fields
            [['description', 'version_notes', 'rejection_reason'], 'string'],
            
            // Date/Time fields
            [['published_at', 'approved_at', 'archived_at', 'expiry_date', 
              'last_accessed_at', 'created_at', 'updated_at'], 'safe'],
            
            // String length constraints
            [['title', 'file_name'], 'string', 'max' => 255],
            [['document_number'], 'string', 'max' => 100],
            [['category', 'sub_category', 'document_type'], 'string', 'max' => 100],
            [['file_path'], 'string', 'max' => 500],
            [['file_type', 'confidentiality_level', 'status', 'approval_status'], 'string', 'max' => 50],
            [['file_hash'], 'string', 'max' => 64],
            [['version'], 'string', 'max' => 20],
            
            // Unique constraints
            [['document_number'], 'unique'],
            
            // In constraints
            [['confidentiality_level'], 'in', 'range' => [
                self::CONFIDENTIALITY_PUBLIC, 
                self::CONFIDENTIALITY_CONFIDENTIAL, 
                self::CONFIDENTIALITY_RESTRICTED, 
                self::CONFIDENTIALITY_TOP_SECRET
            ]],
            [['status'], 'in', 'range' => [
                self::STATUS_DRAFT, 
                self::STATUS_UNDER_REVIEW, 
                self::STATUS_APPROVED, 
                self::STATUS_PUBLISHED, 
                self::STATUS_ARCHIVED
            ]],
            [['approval_status'], 'in', 'range' => [
                self::APPROVAL_PENDING, 
                self::APPROVAL_APPROVED, 
                self::APPROVAL_REJECTED
            ]],
            
            // Default values
            [['confidentiality_level'], 'default', 'value' => self::CONFIDENTIALITY_CONFIDENTIAL],
            [['status'], 'default', 'value' => self::STATUS_DRAFT],
            [['approval_status'], 'default', 'value' => self::APPROVAL_PENDING],
            [['version'], 'default', 'value' => '1.0'],
            [['is_latest_version'], 'default', 'value' => true],
            [['is_published'], 'default', 'value' => false],
            [['is_archived'], 'default', 'value' => false],
            [['view_count', 'download_count'], 'default', 'value' => 0],
            
            // Custom validation for file extension safety
            ['file_type', 'validateFileExtension', 'skipOnEmpty' => true],
        ];
    }

    /**
     * Custom validation for file extensions
     */
    public function validateFileExtension($attribute, $params)
    {
        if ($this->file_type) {
            $allowedExtensions = ['pdf', 'doc', 'docx', 'xlsx', 'xls', 'ppt', 'pptx', 'jpg', 'png', 'jpeg'];
            $extension = strtolower($this->file_type);
            
            if (!in_array($extension, $allowedExtensions)) {
                $this->addError($attribute, 'Invalid file type. Allowed types: ' . implode(', ', $allowedExtensions));
            }
        }
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();
        
        // Create scenario - file is required
        $scenarios[self::SCENARIO_CREATE] = [
            'title', 'description', 'document_number', 'category', 'sub_category', 
            'document_type', 'meeting_id', 'agenda_item_id', 'company_id', 
            'confidentiality_level', 'status', 'responsible_person', 'version', 
            'version_notes', 'expiry_date', 'uploaded_by', 'approval_status',
            'file' // File is included for validation
        ];
        
        // Update scenario - file is optional
        $scenarios[self::SCENARIO_UPDATE] = [
            'title', 'description', 'document_number', 'category', 'sub_category', 
            'document_type', 'meeting_id', 'agenda_item_id', 'company_id', 
            'confidentiality_level', 'status', 'responsible_person', 'version', 
            'version_notes', 'expiry_date', 'approval_status',
            'file', 'file_name', 'file_path', 'file_type', 'file_size', 'file_hash'
        ];
        
        // Create version scenario - file is required
        $scenarios[self::SCENARIO_CREATE_VERSION] = [
            'title', 'description', 'document_number', 'category', 'sub_category', 
            'document_type', 'meeting_id', 'agenda_item_id', 'company_id', 
            'confidentiality_level', 'status', 'responsible_person', 'version', 
            'version_notes', 'expiry_date', 'uploaded_by', 'approval_status',
            'parent_document_id', 'is_latest_version',
            'file' // File is required for new version
        ];
        
        return $scenarios;
    }

    /**
     * {@inheritdoc}
     */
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
            'confidentiality_level' => 'Confidentiality Level',
            'status' => 'Status',
            'is_published' => 'Published',
            'published_at' => 'Published At',
            'published_by' => 'Published By',
            'approval_status' => 'Approval Status',
            'approved_by' => 'Approved By',
            'approved_at' => 'Approved At',
            'rejection_reason' => 'Rejection Reason',
            'expiry_date' => 'Expiry Date',
            'is_archived' => 'Archived',
            'archived_at' => 'Archived At',
            'archived_by' => 'Archived By',
            'uploaded_by' => 'Uploaded By',
            'responsible_person' => 'Responsible Person',
            'view_count' => 'View Count',
            'download_count' => 'Download Count',
            'last_accessed_at' => 'Last Accessed At',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'file' => 'Upload File',
        ];
    }

    /**
     * Relations
     */
    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }

    public function getAgendaItem()
    {
        return $this->hasOne(AgendaItems::class, ['id' => 'agenda_item_id']);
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

    public function getResponsiblePerson()
    {
        return $this->hasOne(Users::class, ['id' => 'responsible_person']);
    }

    public function getCompany()
    {
        return $this->hasOne(Companies::class, ['id' => 'company_id']);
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

    /**
     * Returns the full path on the server
     */
    public function getFullFilePath()
    {
        return Yii::getAlias('@webroot/uploads/documents/') . $this->file_path;
    }

    /**
     * Get the company name with hierarchy display
     */
    public function getCompanyDisplay()
    {
        if ($this->company) {
            return $this->company->getHierarchyDisplay();
        }
        return 'N/A';
    }

    /**
     * Get confidentiality level options
     */
    public static function getConfidentialityLevels()
    {
        return [
            self::CONFIDENTIALITY_PUBLIC => 'Public',
            self::CONFIDENTIALITY_CONFIDENTIAL => 'Confidential',
            self::CONFIDENTIALITY_RESTRICTED => 'Restricted',
            self::CONFIDENTIALITY_TOP_SECRET => 'Top Secret',
        ];
    }

    /**
     * Get status options
     */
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

    /**
     * Get approval status options
     */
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
     * Increment view count
     */
    public function incrementViewCount()
    {
        $this->updateCounters(['view_count' => 1]);
        $this->updateAttributes(['last_accessed_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Increment download count
     */
    public function incrementDownloadCount()
    {
        $this->updateCounters(['download_count' => 1]);
        $this->updateAttributes(['last_accessed_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Check if document is expired
     */
    public function isExpired()
    {
        if ($this->expiry_date) {
            return strtotime($this->expiry_date) < time();
        }
        return false;
    }

    /**
     * Publish document
     */
    public function publish($userId)
    {
        $this->is_published = true;
        $this->published_at = date('Y-m-d H:i:s');
        $this->published_by = $userId;
        $this->status = self::STATUS_PUBLISHED;
        return $this->save(false);
    }

    /**
     * Approve document
     */
    public function approve($userId, $notes = null)
    {
        $this->approval_status = self::APPROVAL_APPROVED;
        $this->approved_by = $userId;
        $this->approved_at = date('Y-m-d H:i:s');
        $this->status = self::STATUS_APPROVED;
        if ($notes) {
            $this->version_notes = $notes;
        }
        return $this->save(false);
    }

    /**
     * Reject document
     */
    public function reject($userId, $reason)
    {
        $this->approval_status = self::APPROVAL_REJECTED;
        $this->approved_by = $userId;
        $this->approved_at = date('Y-m-d H:i:s');
        $this->rejection_reason = $reason;
        return $this->save(false);
    }

    /**
     * Archive document
     */
    public function archive($userId)
    {
        $this->is_archived = true;
        $this->archived_at = date('Y-m-d H:i:s');
        $this->archived_by = $userId;
        $this->status = self::STATUS_ARCHIVED;
        return $this->save(false);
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

        return sprintf('%s-%s-%03d', $prefix, $year, $nextNumber);
    }

    /**
     * Handle file upload and set file attributes
     */
    public function uploadFile(UploadedFile $uploadedFile)
    {
        // Generate unique filename
        $fileName = time() . '_' . Yii::$app->security->generateRandomString(8) . '_' . $uploadedFile->name;
        $path = Yii::getAlias('@webroot/uploads/documents/' . $fileName);

        // Create directory if it doesn't exist
        $directory = dirname($path);
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        // Save the file
        if ($uploadedFile->saveAs($path)) {
            $this->file_path = $fileName;
            $this->file_name = $uploadedFile->name;
            $this->file_size = filesize($path);
            $this->file_type = $uploadedFile->extension;
            $this->file_hash = hash_file('sha256', $path);
            return true;
        }

        return false;
    }

    /**
     * Before save event
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Auto-generate document number if not set
            if ($insert && empty($this->document_number)) {
                $this->document_number = $this->generateDocumentNumber();
            }
            
            // Set timestamps
            if ($insert) {
                $this->created_at = date('Y-m-d H:i:s');
            }
            $this->updated_at = date('Y-m-d H:i:s');
            
            return true;
        }
        return false;
    }
}