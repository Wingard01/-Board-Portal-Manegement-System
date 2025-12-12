<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;
use yii\db\Expression;

/**
 * This is the model class for table "agenda_items".
 *
 * @property int $id
 * @property int $meeting_id
 * @property string $title
 * @property string|null $description
 * @property int|null $priority
 * @property int|null $estimated_duration
 * @property string|null $presenter
 * @property int|null $assigned_to
 * @property int|null $assigned_user_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $status
 * @property int|null $company_id
 * @property string|null $completed_at
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $file_path
 *
 * @property ActionItems[] $actionItems
 * @property Users $assignedTo
 * @property Users $assignedUser
 * @property Users $createdBy
 * @property Meetings $meeting
 * @property Company $company
 * @property Resolutions[] $resolutions
 * @property Users $updatedBy
 * @property Votes[] $votes
 * @property UploadedFile $documentFile
 */
class AgendaItems extends \yii\db\ActiveRecord
{
    /**
     * @var UploadedFile
     */
    public $documentFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agenda_items';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['meeting_id', 'title'], 'required'],
            [['meeting_id', 'priority', 'assigned_to', 'assigned_user_id', 'created_by', 'updated_by', 'company_id', 'estimated_duration'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at', 'completed_at'], 'safe'],
            [['title', 'file_path'], 'string', 'max' => 255],
            [['presenter'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 20],
            [['priority'], 'default', 'value' => 1],
            [['status'], 'default', 'value' => 'pending'],
            [['estimated_duration'], 'integer', 'min' => 1, 'max' => 480],
            [['documentFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'doc', 'docx', 'txt', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif', 'bmp', 'zip', 'rar'], 'maxSize' => 1024 * 1024 * 10], // 10MB
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Company::class, 'targetAttribute' => ['company_id' => 'id']],
            [['assigned_to'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['assigned_to' => 'id']],
            [['assigned_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['assigned_user_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meeting_id' => 'Meeting',
            'title' => 'Title',
            'description' => 'Description',
            'priority' => 'Priority',
            'estimated_duration' => 'Estimated Duration (minutes)',
            'presenter' => 'Presenter',
            'assigned_to' => 'Assigned To',
            'assigned_user_id' => 'Assigned User',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'status' => 'Status',
            'company_id' => 'Company',
            'completed_at' => 'Completed At',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'file_path' => 'Supporting Document',
            'documentFile' => 'Upload Document',
        ];
    }

    /**
     * Gets query for [[ActionItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActionItems()
    {
        return $this->hasMany(ActionItems::class, ['agenda_item_id' => 'id']);
    }

    /**
     * Gets query for [[AssignedTo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignedTo()
    {
        return $this->hasOne(Users::class, ['id' => 'assigned_to']);
    }
    
    /**
     * Gets query for [[AssignedUser]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignedUser()
    {
        return $this->hasOne(Users::class, ['id' => 'assigned_user_id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[Meeting]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }

    /**
     * Gets query for [[Company]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    /**
     * Gets query for [[Resolutions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResolutions()
    {
        return $this->hasMany(Resolutions::class, ['agenda_item_id' => 'id']);
    }

    /**
     * Gets query for [[UpdatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

    /**
     * Gets query for [[Votes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVotes()
    {
        return $this->hasMany(Votes::class, ['agenda_item_id' => 'id']);
    }
    
    /**
     * Get available action items from the same meeting that can be linked
     * @return \app\models\ActionItems[]
     */
    public function getAvailableActionItems()
    {
        return ActionItems::find()
            ->where(['meeting_id' => $this->meeting_id])
            ->andWhere(['or', 
                ['agenda_item_id' => null],
                ['agenda_item_id' => $this->id]
            ])
            ->orderBy(['status' => SORT_ASC, 'due_date' => SORT_ASC])
            ->all();
    }
    
    /**
     * Get all action items from the same meeting (including those linked to other agenda items)
     * @return \app\models\ActionItems[]
     */
    public function getAllMeetingActionItems()
    {
        return ActionItems::find()
            ->where(['meeting_id' => $this->meeting_id])
            ->orderBy(['status' => SORT_ASC, 'due_date' => SORT_ASC])
            ->all();
    }
    
    /**
     * Get formatted estimated duration
     * @return string|null
     */
    public function getFormattedDuration()
    {
        if (!$this->estimated_duration) {
            return null;
        }
        
        if ($this->estimated_duration < 60) {
            return $this->estimated_duration . ' minutes';
        } else {
            $hours = floor($this->estimated_duration / 60);
            $minutes = $this->estimated_duration % 60;
            
            if ($minutes > 0) {
                return $hours . 'h ' . $minutes . 'm';
            } else {
                return $hours . ' hour' . ($hours > 1 ? 's' : '');
            }
        }
    }
    
    /**
     * Handle file upload and save the path.
     * @return bool
     */
    public function uploadDocument()
    {
        if ($this->documentFile) {
            // Create upload directory path
            $uploadPath = 'uploads/agenda_items/' . date('Y/m/d');
            $fullPath = Yii::getAlias('@webroot/' . $uploadPath);
            
            // Create directory if it doesn't exist
            if (!is_dir($fullPath)) {
                if (!mkdir($fullPath, 0775, true)) {
                    Yii::error('Failed to create directory: ' . $fullPath);
                    $this->addError('documentFile', 'Failed to create upload directory.');
                    return false;
                }
            }
            
            // Check if directory is writable
            if (!is_writable($fullPath)) {
                Yii::error('Directory not writable: ' . $fullPath);
                $this->addError('documentFile', 'Upload directory is not writable.');
                return false;
            }
            
            // Generate safe filename
            $originalName = pathinfo($this->documentFile->name, PATHINFO_FILENAME);
            $extension = $this->documentFile->extension;
            
            // Sanitize filename
            $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $originalName);
            $fileName = time() . '_' . uniqid() . '_' . $safeName . '.' . $extension;
            $filePath = $uploadPath . '/' . $fileName;
            
            // Save the file
            if ($this->documentFile->saveAs($fullPath . '/' . $fileName)) {
                // Delete old file if exists
                if ($this->file_path && file_exists(Yii::getAlias('@webroot/' . $this->file_path))) {
                    @unlink(Yii::getAlias('@webroot/' . $this->file_path));
                }
                
                // Save file path to database
                $this->file_path = $filePath;
                return true;
            } else {
                Yii::error('Failed to save file: ' . $fullPath . '/' . $fileName);
                $this->addError('documentFile', 'Failed to save uploaded file.');
                return false;
            }
        }
        return true; // No file to upload is not an error
    }

    /**
     * Remove the associated file
     * @return bool
     */
    public function removeFile()
    {
        if ($this->file_path) {
            $filePath = Yii::getAlias('@webroot/' . $this->file_path);
            if (file_exists($filePath)) {
                if (@unlink($filePath)) {
                    $this->file_path = null;
                    return true;
                } else {
                    Yii::error('Failed to delete file: ' . $filePath);
                    return false;
                }
            } else {
                // File doesn't exist on disk, but clear the path anyway
                $this->file_path = null;
                return true;
            }
        }
        return false;
    }

    /**
     * Get the absolute file path
     * @return string|null
     */
    public function getAbsoluteFilePath()
    {
        if ($this->file_path) {
            return Yii::getAlias('@webroot/' . $this->file_path);
        }
        return null;
    }

    /**
     * Get the URL for the file
     * @return string|null
     */
    public function getFileUrl()
    {
        if ($this->file_path) {
            return Yii::getAlias('@web/' . $this->file_path);
        }
        return null;
    }

    /**
     * Get filename without path
     * @return string|null
     */
    public function getFileName()
    {
        if ($this->file_path) {
            return basename($this->file_path);
        }
        return null;
    }
    
    /**
     * Get display filename (without timestamp)
     * @return string|null
     */
    public function getDisplayFileName()
    {
        if ($this->file_path) {
            $filename = basename($this->file_path);
            // Remove timestamp and unique ID from filename
            $parts = explode('_', $filename);
            if (count($parts) >= 3) {
                // Remove first two parts (timestamp and uniqid)
                array_shift($parts);
                array_shift($parts);
                $displayName = implode('_', $parts);
                // Remove any leading/trailing underscores
                $displayName = trim($displayName, '_');
                return $displayName;
            }
            return $filename;
        }
        return null;
    }

    /**
     * Get file extension
     * @return string|null
     */
    public function getFileExtension()
    {
        if ($this->file_path) {
            return strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION));
        }
        return null;
    }

    /**
     * Get file size in human readable format
     * @return string|null
     */
    public function getFileSize()
    {
        $filePath = $this->getAbsoluteFilePath();
        if ($filePath && file_exists($filePath)) {
            $bytes = filesize($filePath);
            return $this->formatBytes($bytes);
        }
        return null;
    }
    
    /**
     * Format bytes to human readable format
     * @param int $bytes
     * @param int $precision
     * @return string
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * Check if file exists
     * @return bool
     */
    public function fileExists()
    {
        $filePath = $this->getAbsoluteFilePath();
        return $filePath && file_exists($filePath);
    }
    
    /**
     * Get file icon based on file extension
     * @return string
     */
    public function getFileIcon()
    {
        $ext = $this->getFileExtension();
        
        switch ($ext) {
            case 'pdf':
                return 'fa-file-pdf text-danger';
            case 'doc':
            case 'docx':
                return 'fa-file-word text-primary';
            case 'xls':
            case 'xlsx':
                return 'fa-file-excel text-success';
            case 'ppt':
            case 'pptx':
                return 'fa-file-powerpoint text-warning';
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'gif':
            case 'bmp':
            case 'webp':
                return 'fa-file-image text-info';
            case 'txt':
                return 'fa-file-alt text-secondary';
            case 'zip':
            case 'rar':
            case '7z':
                return 'fa-file-archive text-warning';
            default:
                return 'fa-file text-secondary';
        }
    }
    
    /**
     * Before save hook
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Set timestamps
            $this->updated_at = new Expression('NOW()');
            if ($insert) {
                $this->created_at = new Expression('NOW()');
            }
            
            // Set created_by and updated_by if not set
            $userId = Yii::$app->user->id ?? null;
            if ($insert && empty($this->created_by) && $userId) {
                $this->created_by = $userId;
            }
            if (empty($this->updated_by) && $userId) {
                $this->updated_by = $userId;
            }
            
            return true;
        }
        return false;
    }
    
    /**
     * After delete hook - remove associated file
     */
    public function afterDelete()
    {
        parent::afterDelete();
        $this->removeFile();
    }
    
    /**
     * Get status options
     * @return array
     */
    public static function getStatusOptions()
    {
        return [
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'deferred' => 'Deferred',
            'cancelled' => 'Cancelled',
        ];
    }
    
    /**
     * Get priority options
     * @return array
     */
    public static function getPriorityOptions()
    {
        return [
            1 => 'Low',
            2 => 'Medium',
            3 => 'High',
            4 => 'Critical',
        ];
    }
    
    /**
     * Get formatted status with badge
     * @return string
     */
    public function getStatusBadge()
    {
        $statuses = self::getStatusOptions();
        $class = 'badge ';
        
        switch ($this->status) {
            case 'completed':
                $class .= 'badge-success';
                break;
            case 'in_progress':
                $class .= 'badge-primary';
                break;
            case 'deferred':
                $class .= 'badge-warning';
                break;
            case 'cancelled':
                $class .= 'badge-danger';
                break;
            default:
                $class .= 'badge-secondary';
        }
        
        return '<span class="' . $class . '">' . ($statuses[$this->status] ?? ucfirst($this->status)) . '</span>';
    }
}