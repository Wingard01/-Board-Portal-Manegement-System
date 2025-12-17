<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "audit_log".
 *
 * @property int $id
 * @property int $company_id
 * @property int $user_id
 * @property string $user_name
 * @property string $user_role
 * @property string $action
 * @property string $entity_type
 * @property int|null $entity_id
 * @property string|null $entity_name
 * @property string|null $old_value
 * @property string|null $new_value
 * @property string|null $changes
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string $status
 * @property string|null $error_message
 * @property string $created_at
 *
 * @property Company $company
 * @property User $user
 */
class AuditLog extends ActiveRecord
{
    // Action types
    const ACTION_CREATE = 'CREATE';
    const ACTION_UPDATE = 'UPDATE';
    const ACTION_DELETE = 'DELETE';
    const ACTION_VIEW = 'VIEW';
    const ACTION_LOGIN = 'LOGIN';
    const ACTION_LOGOUT = 'LOGOUT';
    const ACTION_EXPORT = 'EXPORT';
    const ACTION_DOWNLOAD = 'DOWNLOAD';
    const ACTION_SHARE = 'SHARE';
    const ACTION_APPROVE = 'APPROVE';
    const ACTION_REJECT = 'REJECT';
    const ACTION_ASSIGN = 'ASSIGN';
    const ACTION_IMPORT = 'IMPORT';
    const ACTION_UPLOAD = 'UPLOAD';
    const ACTION_PRINT = 'PRINT';
    const ACTION_COMMENT = 'COMMENT';
    const ACTION_SUBMIT = 'SUBMIT';
    const ACTION_REVIEW = 'REVIEW';
    const ACTION_PUBLISH = 'PUBLISH';
    const ACTION_ARCHIVE = 'ARCHIVE';
    const ACTION_RESTORE = 'RESTORE';
    
    // Entity types
    const ENTITY_BOARD = 'board';
    const ENTITY_MEETING = 'meeting';
    const ENTITY_DOCUMENT = 'document';
    const ENTITY_USER = 'user';
    const ENTITY_COMMITTEE = 'committee';
    const ENTITY_ACTION_ITEM = 'action_item';
    const ENTITY_REPORT = 'report';
    const ENTITY_PLANNING_TOOL = 'planning_tool';
    const ENTITY_RESOLUTION = 'resolution';
    const ENTITY_DEPARTMENT = 'department';
    const ENTITY_COMPANY = 'company';
    const ENTITY_DASHBOARD = 'dashboard';
    const ENTITY_SETTINGS = 'settings';
    const ENTITY_NOTIFICATION = 'notification';
    const ENTITY_TASK = 'task';
    const ENTITY_AGENDA = 'agenda';
    const ENTITY_MINUTES = 'minutes';
    const ENTITY_ATTENDANCE = 'attendance';
    
    // Status
    const STATUS_SUCCESS = 'success';
    const STATUS_FAILED = 'failed';
    const STATUS_PENDING = 'pending';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%audit_log}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['company_id', 'user_id', 'user_name', 'user_role', 'action', 'entity_type'], 'required'],
            [['company_id', 'user_id', 'entity_id'], 'integer'],
            [['old_value', 'new_value', 'changes', 'user_agent', 'error_message'], 'string'],
            [['created_at'], 'safe'],
            [['user_name', 'entity_name'], 'string', 'max' => 255],
            [['user_role', 'action', 'entity_type'], 'string', 'max' => 50],
            [['ip_address'], 'string', 'max' => 45],
            [['status'], 'string', 'max' => 20],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Company::class, 'targetAttribute' => ['company_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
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
            'user_id' => 'User',
            'user_name' => 'User Name',
            'user_role' => 'User Role',
            'action' => 'Action',
            'entity_type' => 'Entity Type',
            'entity_id' => 'Entity ID',
            'entity_name' => 'Entity Name',
            'old_value' => 'Old Value',
            'new_value' => 'New Value',
            'changes' => 'Changes',
            'ip_address' => 'IP Address',
            'user_agent' => 'User Agent',
            'status' => 'Status',
            'error_message' => 'Error Message',
            'created_at' => 'Date & Time',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
                'value' => new \yii\db\Expression('NOW()'),
            ],
        ];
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
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
    
    /**
     * Static method to log an action with explicit company ID
     */
    public static function logWithCompany($action, $entityType, $entityId = null, $entityName = null, 
                                         $oldValue = null, $newValue = null, $changes = null, 
                                         $status = self::STATUS_SUCCESS, $errorMessage = null, 
                                         $companyId = null)
    {
        $user = Yii::$app->user->identity;
        
        if (!$user) {
            Yii::warning('Cannot create audit log: No authenticated user');
            return false;
        }
        
        // If company ID is not provided, try to determine it
        if (!$companyId) {
            $companyId = $user->company_id ?? null;
            
            // For super admin, try to get company from session or request
            if (!$companyId && $user->isSuperAdmin()) {
                $companyId = Yii::$app->session->get('company_id') ?? Yii::$app->request->get('company_id');
            }
        }
        
        if (!$companyId) {
            Yii::warning('Cannot create audit log: No company ID - user: ' . $user->id . ', action: ' . $action);
            return false;
        }
        
        $log = new self();
        $log->company_id = $companyId;
        $log->user_id = $user->id;
        $log->user_name = $user->full_name ?? $user->username;
        $log->user_role = $user->role ?? 'unknown';
        $log->action = $action;
        $log->entity_type = $entityType;
        $log->entity_id = $entityId;
        
        // Truncate entity name if too long
        if ($entityName && strlen($entityName) > 255) {
            $entityName = substr($entityName, 0, 252) . '...';
        }
        $log->entity_name = $entityName;
        
        $log->old_value = $oldValue;
        $log->new_value = $newValue;
        $log->changes = $changes ? json_encode($changes, JSON_PRETTY_PRINT) : null;
        $log->ip_address = Yii::$app->request->getUserIP();
        $log->user_agent = Yii::$app->request->getUserAgent();
        $log->status = $status;
        $log->error_message = $errorMessage;
        
        try {
            $saved = $log->save(false);
            if (!$saved) {
                Yii::error('Failed to save audit log: ' . print_r($log->errors, true));
            }
            return $saved;
        } catch (\Exception $e) {
            Yii::error('Exception saving audit log: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Static method to log an action (backward compatibility)
     */
    public static function log($action, $entityType, $entityId = null, $entityName = null, 
                              $oldValue = null, $newValue = null, $changes = null, 
                              $status = self::STATUS_SUCCESS, $errorMessage = null)
    {
        return self::logWithCompany($action, $entityType, $entityId, $entityName, 
                                   $oldValue, $newValue, $changes, $status, $errorMessage, null);
    }
    
    /**
     * Quick log methods for common actions
     */
    public static function logLogin($username, $success = true, $error = null, $companyId = null)
    {
        $status = $success ? self::STATUS_SUCCESS : self::STATUS_FAILED;
        $userId = Yii::$app->user->identity->id ?? null;
        
        return self::logWithCompany(
            self::ACTION_LOGIN,
            self::ENTITY_USER,
            $userId,
            $username,
            null,
            null,
            null,
            $status,
            $error,
            $companyId
        );
    }
    
    public static function logLogout($username, $companyId = null)
    {
        $userId = Yii::$app->user->identity->id ?? null;
        
        return self::logWithCompany(
            self::ACTION_LOGOUT,
            self::ENTITY_USER,
            $userId,
            $username,
            null,
            null,
            null,
            self::STATUS_SUCCESS,
            null,
            $companyId
        );
    }
    
    public static function logView($model, $companyId = null)
    {
        $entityName = self::getEntityNameFromModel($model);
        $entityType = self::getEntityTypeFromModel($model);
        
        return self::logWithCompany(
            self::ACTION_VIEW,
            $entityType,
            $model->id,
            $entityName,
            null,
            null,
            null,
            self::STATUS_SUCCESS,
            null,
            $companyId
        );
    }
    
    public static function logDownload($model, $companyId = null)
    {
        $entityName = self::getEntityNameFromModel($model);
        $entityType = self::getEntityTypeFromModel($model);
        
        return self::logWithCompany(
            self::ACTION_DOWNLOAD,
            $entityType,
            $model->id,
            $entityName,
            null,
            null,
            null,
            self::STATUS_SUCCESS,
            null,
            $companyId
        );
    }
    
    public static function logCrud($action, $model, $oldAttributes = null, $changes = null, $companyId = null)
    {
        $entityName = self::getEntityNameFromModel($model);
        $entityType = self::getEntityTypeFromModel($model);
        
        $oldValue = $oldAttributes ? json_encode($oldAttributes) : null;
        $newValue = json_encode($model->attributes);
        
        return self::logWithCompany(
            $action,
            $entityType,
            $model->id,
            $entityName,
            $oldValue,
            $newValue,
            $changes,
            self::STATUS_SUCCESS,
            null,
            $companyId
        );
    }
    
    /**
     * Get entity type from model
     */
    private static function getEntityTypeFromModel($model)
    {
        $map = [
            'app\models\User' => self::ENTITY_USER,
            'app\models\Document' => self::ENTITY_DOCUMENT,
            'app\models\Meeting' => self::ENTITY_MEETING,
            'app\models\Board' => self::ENTITY_BOARD,
            'app\models\Company' => self::ENTITY_COMPANY,
            'app\models\Committee' => self::ENTITY_COMMITTEE,
            'app\models\ActionItem' => self::ENTITY_ACTION_ITEM,
            'app\models\Report' => self::ENTITY_REPORT,
            'app\models\Resolution' => self::ENTITY_RESOLUTION,
            'app\models\Department' => self::ENTITY_DEPARTMENT,
            'app\models\Dashboard' => self::ENTITY_DASHBOARD,
            'app\models\Settings' => self::ENTITY_SETTINGS,
        ];
        
        $className = get_class($model);
        return $map[$className] ?? strtolower((new \ReflectionClass($model))->getShortName());
    }
    
    /**
     * Get entity name from model
     */
    private static function getEntityNameFromModel($model)
    {
        $nameFields = ['name', 'title', 'username', 'email', 'subject', 'filename', 'full_name'];
        
        foreach ($nameFields as $field) {
            if (isset($model->{$field}) && !empty($model->{$field})) {
                return $model->{$field};
            }
        }
        
        $className = (new \ReflectionClass($model))->getShortName();
        return $className . ' #' . ($model->id ?? 'new');
    }
    
    /**
     * Get action labels
     */
    public static function getActionLabels()
    {
        return [
            self::ACTION_CREATE => 'Create',
            self::ACTION_UPDATE => 'Update',
            self::ACTION_DELETE => 'Delete',
            self::ACTION_VIEW => 'View',
            self::ACTION_LOGIN => 'Login',
            self::ACTION_LOGOUT => 'Logout',
            self::ACTION_EXPORT => 'Export',
            self::ACTION_DOWNLOAD => 'Download',
            self::ACTION_SHARE => 'Share',
            self::ACTION_APPROVE => 'Approve',
            self::ACTION_REJECT => 'Reject',
            self::ACTION_ASSIGN => 'Assign',
            self::ACTION_IMPORT => 'Import',
            self::ACTION_UPLOAD => 'Upload',
            self::ACTION_PRINT => 'Print',
            self::ACTION_COMMENT => 'Comment',
            self::ACTION_SUBMIT => 'Submit',
            self::ACTION_REVIEW => 'Review',
            self::ACTION_PUBLISH => 'Publish',
            self::ACTION_ARCHIVE => 'Archive',
            self::ACTION_RESTORE => 'Restore',
        ];
    }
    
    /**
     * Get entity type labels
     */
    public static function getEntityTypeLabels()
    {
        return [
            self::ENTITY_BOARD => 'Board',
            self::ENTITY_MEETING => 'Meeting',
            self::ENTITY_DOCUMENT => 'Document',
            self::ENTITY_USER => 'User',
            self::ENTITY_COMMITTEE => 'Committee',
            self::ENTITY_ACTION_ITEM => 'Action Item',
            self::ENTITY_REPORT => 'Report',
            self::ENTITY_PLANNING_TOOL => 'Planning Tool',
            self::ENTITY_RESOLUTION => 'Resolution',
            self::ENTITY_DEPARTMENT => 'Department',
            self::ENTITY_COMPANY => 'Company',
            self::ENTITY_DASHBOARD => 'Dashboard',
            self::ENTITY_SETTINGS => 'Settings',
            self::ENTITY_NOTIFICATION => 'Notification',
            self::ENTITY_TASK => 'Task',
            self::ENTITY_AGENDA => 'Agenda',
            self::ENTITY_MINUTES => 'Minutes',
            self::ENTITY_ATTENDANCE => 'Attendance',
        ];
    }
    
    /**
     * Get status labels
     */
    public static function getStatusLabels()
    {
        return [
            self::STATUS_SUCCESS => 'Success',
            self::STATUS_FAILED => 'Failed',
            self::STATUS_PENDING => 'Pending',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }
    
    /**
     * Get formatted changes
     */
    public function getFormattedChanges()
    {
        if ($this->changes) {
            $changes = json_decode($this->changes, true);
            if (is_array($changes)) {
                $html = '<ul class="changes-list">';
                foreach ($changes as $field => $change) {
                    $html .= '<li><strong>' . htmlspecialchars($field) . ':</strong> ';
                    $html .= '<span class="text-danger">' . htmlspecialchars($change['old'] ?? '') . '</span> → ';
                    $html .= '<span class="text-success">' . htmlspecialchars($change['new'] ?? '') . '</span></li>';
                }
                $html .= '</ul>';
                return $html;
            }
        }
        return $this->changes;
    }
    
    /**
     * Get status badge
     */
    public function getStatusBadge()
    {
        $labels = self::getStatusLabels();
        $label = $labels[$this->status] ?? ucfirst($this->status);
        
        $class = 'badge ';
        switch ($this->status) {
            case self::STATUS_SUCCESS:
                $class .= 'badge-success';
                break;
            case self::STATUS_FAILED:
                $class .= 'badge-danger';
                break;
            case self::STATUS_PENDING:
                $class .= 'badge-warning';
                break;
            case self::STATUS_CANCELLED:
                $class .= 'badge-secondary';
                break;
            default:
                $class .= 'badge-info';
        }
        
        return '<span class="' . $class . '">' . $label . '</span>';
    }
    
    /**
     * Get action badge
     */
    public function getActionBadge()
    {
        $labels = self::getActionLabels();
        $label = $labels[$this->action] ?? $this->action;
        
        $class = 'badge ';
        switch ($this->action) {
            case self::ACTION_CREATE:
                $class .= 'badge-success';
                break;
            case self::ACTION_UPDATE:
                $class .= 'badge-primary';
                break;
            case self::ACTION_DELETE:
                $class .= 'badge-danger';
                break;
            case self::ACTION_VIEW:
                $class .= 'badge-info';
                break;
            case self::ACTION_LOGIN:
            case self::ACTION_LOGOUT:
                $class .= 'badge-secondary';
                break;
            case self::ACTION_DOWNLOAD:
            case self::ACTION_EXPORT:
                $class .= 'badge-warning';
                break;
            default:
                $class .= 'badge-light';
        }
        
        return '<span class="' . $class . '">' . $label . '</span>';
    }
    
    /**
     * Get entity type badge
     */
    public function getEntityTypeBadge()
    {
        $labels = self::getEntityTypeLabels();
        $label = $labels[$this->entity_type] ?? ucfirst($this->entity_type);
        
        return '<span class="badge badge-dark">' . $label . '</span>';
    }
    
    /**
     * Get formatted date
     */
    public function getFormattedDate()
    {
        return Yii::$app->formatter->asDatetime($this->created_at);
    }
    
    /**
     * Get user info with link
     */
    public function getUserInfo()
    {
        if ($this->user) {
            return '<strong>' . htmlspecialchars($this->user_name) . '</strong><br>' .
                   '<small class="text-muted">' . htmlspecialchars($this->user_role) . '</small>';
        }
        return htmlspecialchars($this->user_name) . ' (' . htmlspecialchars($this->user_role) . ')';
    }
    
    /**
     * Get entity info
     */
    public function getEntityInfo()
    {
        $info = '';
        if ($this->entity_name) {
            $info .= '<strong>' . htmlspecialchars($this->entity_name) . '</strong>';
            if ($this->entity_id) {
                $info .= '<br><small class="text-muted">ID: ' . $this->entity_id . '</small>';
            }
        } else if ($this->entity_id) {
            $info .= 'ID: ' . $this->entity_id;
        } else {
            $info .= 'N/A';
        }
        
        $info .= '<br>' . $this->getEntityTypeBadge();
        
        return $info;
    }
    
    /**
     * Clean old audit logs (keep last 90 days)
     */
    public static function cleanOldLogs($days = 90)
    {
        $date = date('Y-m-d H:i:s', strtotime('-' . $days . ' days'));
        return self::deleteAll(['<', 'created_at', $date]);
    }
    
    /**
     * Get statistics
     */
    public static function getStatistics($companyId = null, $days = 30)
    {
        $date = date('Y-m-d H:i:s', strtotime('-' . $days . ' days'));
        
        $query = self::find()
            ->select([
                'total' => 'COUNT(*)',
                'success' => 'SUM(CASE WHEN status = :success THEN 1 ELSE 0 END)',
                'failed' => 'SUM(CASE WHEN status = :failed THEN 1 ELSE 0 END)',
                'top_user' => 'MAX(user_name)',
                'most_active_day' => 'DATE(created_at)',
            ])
            ->where(['>=', 'created_at', $date])
            ->params([
                ':success' => self::STATUS_SUCCESS,
                ':failed' => self::STATUS_FAILED,
            ]);
        
        if ($companyId) {
            $query->andWhere(['company_id' => $companyId]);
        }
        
        $stats = $query->asArray()->one();
        
        // Get top actions
        $actionsQuery = self::find()
            ->select(['action', 'COUNT(*) as count'])
            ->where(['>=', 'created_at', $date])
            ->groupBy(['action'])
            ->orderBy(['count' => SORT_DESC])
            ->limit(5);
            
        if ($companyId) {
            $actionsQuery->andWhere(['company_id' => $companyId]);
        }
        
        $topActions = $actionsQuery->asArray()->all();
        
        // Get top entities
        $entitiesQuery = self::find()
            ->select(['entity_type', 'COUNT(*) as count'])
            ->where(['>=', 'created_at', $date])
            ->groupBy(['entity_type'])
            ->orderBy(['count' => SORT_DESC])
            ->limit(5);
            
        if ($companyId) {
            $entitiesQuery->andWhere(['company_id' => $companyId]);
        }
        
        $topEntities = $entitiesQuery->asArray()->all();
        
        return [
            'total' => $stats['total'] ?? 0,
            'success' => $stats['success'] ?? 0,
            'failed' => $stats['failed'] ?? 0,
            'success_rate' => $stats['total'] ? round(($stats['success'] / $stats['total']) * 100, 1) : 0,
            'top_actions' => $topActions,
            'top_entities' => $topEntities,
        ];
    }

    
}