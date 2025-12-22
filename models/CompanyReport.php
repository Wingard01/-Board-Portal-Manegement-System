<?php
// models/CompanyReport.php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;

/**
 * CompanyReport model for storing uploaded reports
 */
class CompanyReport extends ActiveRecord
{
    const TYPE_ATTENDANCE = 'attendance';
    const TYPE_PERFORMANCE = 'performance';
    const TYPE_RESOLUTIONS = 'resolutions';
    const TYPE_FINANCIAL = 'financial';
    const TYPE_GENERAL = 'general';
    
    const SOURCE_DEPARTMENT = 'department';
    const SOURCE_COMMITTEE = 'committee';
    const SOURCE_BOARD = 'board';
    const SOURCE_AGM = 'agm';
    const SOURCE_COMPANY = 'company';
    
    public $file;
    
    // Search attributes
    public $search_title;
    public $search_report_type;
    public $search_source_type;
    public $search_status;
    public $search_date_from;
    public $search_date_to;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'company_reports';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'upload_date',
                'updatedAtAttribute' => false,
                'value' => date('Y-m-d H:i:s'),
            ],
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'uploaded_by',
                'updatedByAttribute' => false,
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'report_type', 'source_type', 'company_id'], 'required'],
            [['description', 'review_notes'], 'string'],
            [['company_id', 'source_id', 'file_size', 'uploaded_by', 'reviewed_by'], 'integer'],
            [['upload_date', 'reviewed_at', 'report_period_start', 'report_period_end'], 'safe'],
            [['is_active'], 'boolean'],
            [['title', 'original_filename'], 'string', 'max' => 255],
            [['file_path'], 'string', 'max' => 500],
            [['report_type', 'source_type'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 20],
            [['file'], 'file', 'skipOnEmpty' => true, 'extensions' => 'pdf, doc, docx, xls, xlsx, ppt, pptx, txt, csv'],
            [['file'], 'file', 'maxSize' => 10 * 1024 * 1024], // 10MB max
            
            // Search attributes
            [['search_title', 'search_report_type', 'search_source_type', 'search_status'], 'string'],
            [['search_date_from', 'search_date_to'], 'date', 'format' => 'php:Y-m-d'],
            
            // Default values
            ['status', 'default', 'value' => 'pending'],
            ['is_active', 'default', 'value' => true],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company_id' => 'Company',
            'title' => 'Report Title',
            'description' => 'Description',
            'report_type' => 'Report Type',
            'source_type' => 'Source Type',
            'source_id' => 'Source',
            'file' => 'Report File',
            'file_path' => 'File Path',
            'original_filename' => 'Original Filename',
            'file_size' => 'File Size',
            'uploaded_by' => 'Uploaded By',
            'upload_date' => 'Upload Date',
            'report_period_start' => 'Period Start',
            'report_period_end' => 'Period End',
            'status' => 'Status',
            'reviewed_by' => 'Reviewed By',
            'reviewed_at' => 'Reviewed At',
            'review_notes' => 'Review Notes',
            'is_active' => 'Is Active',
            
            // Search labels
            'search_title' => 'Title',
            'search_report_type' => 'Report Type',
            'search_source_type' => 'Source Type',
            'search_status' => 'Status',
            'search_date_from' => 'From Date',
            'search_date_to' => 'To Date',
        ];
    }

    /**
     * Search method for GridView
     */
    public function search($params, $companyId = null)
    {
        $query = self::find();
        
        // Join with company table if needed
        $query->joinWith(['company', 'uploader']);
        
        // Apply company filter
        if ($companyId) {
            $query->andWhere(['company_reports.company_id' => $companyId]);
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['upload_date' => SORT_DESC],
                'attributes' => [
                    'id',
                    'title',
                    'report_type',
                    'source_type',
                    'upload_date',
                    'status',
                    'uploader.username' => [
                        'asc' => ['uploader.username' => SORT_ASC],
                        'desc' => ['uploader.username' => SORT_DESC],
                    ],
                ],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
        
        // Load search params
        $this->load($params);
        
        if (!$this->validate()) {
            // If validation fails, return empty data provider
            return $dataProvider;
        }
        
        // Apply filters
        if (!empty($this->search_title)) {
            $query->andWhere(['ilike', 'title', $this->search_title]);
        }
        
        if (!empty($this->search_report_type)) {
            $query->andWhere(['report_type' => $this->search_report_type]);
        }
        
        if (!empty($this->search_source_type)) {
            $query->andWhere(['source_type' => $this->search_source_type]);
        }
        
        if (!empty($this->search_status)) {
            $query->andWhere(['status' => $this->search_status]);
        }
        
        if (!empty($this->search_date_from)) {
            $query->andWhere(['>=', 'upload_date', $this->search_date_from . ' 00:00:00']);
        }
        
        if (!empty($this->search_date_to)) {
            $query->andWhere(['<=', 'upload_date', $this->search_date_to . ' 23:59:59']);
        }
        
        // Filter by active status
        $query->andWhere(['is_active' => true]);
        
        return $dataProvider;
    }

    /**
     * Get report type options
     */
    public static function getReportTypeOptions()
    {
        return [
            self::TYPE_ATTENDANCE => 'Attendance Report',
            self::TYPE_PERFORMANCE => 'Performance Report',
            self::TYPE_RESOLUTIONS => 'Resolutions Report',
            self::TYPE_FINANCIAL => 'Financial Report',
            self::TYPE_GENERAL => 'General Report',
        ];
    }

    /**
     * Get source type options
     */
    public static function getSourceTypeOptions()
    {
        return [
            self::SOURCE_DEPARTMENT => 'Department',
            self::SOURCE_COMMITTEE => 'Committee',
            self::SOURCE_BOARD => 'Board',
            self::SOURCE_AGM => 'AGM (Annual General Meeting)',
            self::SOURCE_COMPANY => 'Company Level',
        ];
    }

    /**
     * Get status options
     */
    public static function getStatusOptions()
    {
        return [
            'pending' => 'Pending Review',
            'reviewed' => 'Reviewed',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'archived' => 'Archived',
        ];
    }

    /**
     * Upload file
     */
    public function upload()
    {
        if ($this->validate(['file'])) {
            $uploadPath = Yii::getAlias('@webroot/uploads/reports/' . $this->company_id . '/' . date('Y/m'));
            
            // Create directory if it doesn't exist
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            // Generate unique filename
            $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\._-]/', '_', $this->file->baseName) . '.' . $this->file->extension;
            $filePath = $uploadPath . '/' . $filename;
            
            if ($this->file->saveAs($filePath)) {
                $this->file_path = '/uploads/reports/' . $this->company_id . '/' . date('Y/m') . '/' . $filename;
                $this->original_filename = $this->file->name;
                $this->file_size = $this->file->size;
                return true;
            }
        }
        return false;
    }

    /**
     * Get source name based on type
     */
    public function getSourceName()
    {
        if ($this->source_type == self::SOURCE_DEPARTMENT && $this->source_id) {
            if (class_exists('app\models\Department')) {
                $dept = \app\models\Department::findOne($this->source_id);
                return $dept ? $dept->name : 'Department #' . $this->source_id;
            }
            return 'Department #' . $this->source_id;
        } elseif ($this->source_type == self::SOURCE_COMMITTEE && $this->source_id) {
            if (class_exists('app\models\Committee')) {
                $committee = \app\models\Committee::findOne($this->source_id);
                return $committee ? $committee->name : 'Committee #' . $this->source_id;
            }
            return 'Committee #' . $this->source_id;
        } elseif ($this->source_type == self::SOURCE_BOARD && $this->source_id) {
            if (class_exists('app\models\Board')) {
                $board = \app\models\Board::findOne($this->source_id);
                return $board ? $board->name : 'Board #' . $this->source_id;
            }
            return 'Board #' . $this->source_id;
        } elseif ($this->source_type == self::SOURCE_AGM) {
            return 'Annual General Meeting';
        } elseif ($this->source_type == self::SOURCE_COMPANY) {
            return 'Company Level';
        }
        
        return 'Unknown Source';
    }

    /**
     * Get company relation
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    /**
     * Get uploaded by user relation
     */
    public function getUploader()
    {
        return $this->hasOne(User::class, ['id' => 'uploaded_by']);
    }

    /**
     * Get reviewer relation
     */
    public function getReviewer()
    {
        return $this->hasOne(User::class, ['id' => 'reviewed_by']);
    }

    /**
     * Get file icon based on extension
     */
    public function getFileIcon()
    {
        if (!$this->original_filename) {
            return 'fa-file';
        }
        
        $ext = strtolower(pathinfo($this->original_filename, PATHINFO_EXTENSION));
        
        $icons = [
            'pdf' => 'fa-file-pdf text-danger',
            'doc' => 'fa-file-word text-primary',
            'docx' => 'fa-file-word text-primary',
            'xls' => 'fa-file-excel text-success',
            'xlsx' => 'fa-file-excel text-success',
            'ppt' => 'fa-file-powerpoint text-warning',
            'pptx' => 'fa-file-powerpoint text-warning',
            'txt' => 'fa-file-alt text-secondary',
            'csv' => 'fa-file-csv text-info',
        ];
        
        return $icons[$ext] ?? 'fa-file text-muted';
    }

    /**
     * Format file size for display
     */
    public function getFormattedFileSize()
    {
        if (!$this->file_size) return '';
        
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unit = 0;
        
        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }
        
        return round($size, 2) . ' ' . $units[$unit];
    }

    /**
     * Before save hook
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Set reviewed_at timestamp when status changes from pending
            if (!$insert && $this->status != 'pending' && !$this->reviewed_at) {
                $this->reviewed_at = date('Y-m-d H:i:s');
            }
            return true;
        }
        return false;
    }

    /**
     * Scenarios
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['search'] = ['search_title', 'search_report_type', 'search_source_type', 'search_status', 'search_date_from', 'search_date_to'];
        return $scenarios;
    }
}