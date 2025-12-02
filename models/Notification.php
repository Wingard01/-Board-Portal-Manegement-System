<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class Notification extends ActiveRecord
{
    // Notification types
    const TYPE_MEETING = 'meeting';
    const TYPE_DOCUMENT = 'document';
    const TYPE_RESOLUTION = 'resolution';
    const TYPE_AGENDA = 'agenda';
    const TYPE_SYSTEM = 'system';

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'notifications';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'title'], 'required'],
            [['user_id', 'related_id', 'company_id', 'created_by'], 'integer'],
            [['message'], 'string'],
            [['is_read'], 'boolean'],
            [['created_at', 'read_at'], 'safe'],
            [['type'], 'string', 'max' => 50],
            [['title', 'link'], 'string', 'max' => 255],
            ['is_read', 'default', 'value' => false],
            // Foreign key validations
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Company::class, 'targetAttribute' => ['company_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User',
            'type' => 'Type',
            'title' => 'Title',
            'message' => 'Message',
            'link' => 'Link',
            'related_id' => 'Related ID',
            'is_read' => 'Read',
            'created_at' => 'Created At',
            'read_at' => 'Read At',
            'company_id' => 'Company',
            'created_by' => 'Created By',
        ];
    }

    /**
     * Get user relation (recipient)
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /**
     * Get creator relation (who triggered the notification)
     */
    public function getCreator()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    /**
     * Get company relation
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    /**
     * Mark notification as read
     * 
     * @return bool
     */
    public function markAsRead()
    {
        if (!$this->is_read) {
            $this->is_read = true;
            $this->read_at = new Expression('NOW()');
            return $this->save(false, ['is_read', 'read_at']);
        }
        return true;
    }

    /**
     * Mark notification as unread
     * 
     * @return bool
     */
    public function markAsUnread()
    {
        if ($this->is_read) {
            $this->is_read = false;
            $this->read_at = null;
            return $this->save(false, ['is_read', 'read_at']);
        }
        return true;
    }

    /**
     * Get icon class based on notification type
     * 
     * @return string
     */
    public function getIconClass()
    {
        $icons = [
            self::TYPE_MEETING => 'mdi mdi-calendar',
            self::TYPE_DOCUMENT => 'mdi mdi-file-document',
            self::TYPE_RESOLUTION => 'mdi mdi-gavel',
            self::TYPE_AGENDA => 'mdi mdi-format-list-bulleted',
            self::TYPE_SYSTEM => 'mdi mdi-information',
        ];
        return $icons[$this->type] ?? 'mdi mdi-bell';
    }

    /**
     * Get background color class based on notification type
     * 
     * @return string
     */
    public function getBgClass()
    {
        // Check if it's a confirmation message (starts with checkmark)
        if (strpos($this->title, '✓') === 0) {
            return 'bg-success'; // Green for confirmations
        }
        
        // Check if it's an action required message
        if (strpos($this->title, 'Action Required') !== false) {
            return 'bg-warning'; // Yellow for actions needed
        }
        
        // Default colors by type
        $colors = [
            self::TYPE_MEETING => 'bg-info',
            self::TYPE_DOCUMENT => 'bg-primary',
            self::TYPE_RESOLUTION => 'bg-warning',
            self::TYPE_AGENDA => 'bg-secondary',
            self::TYPE_SYSTEM => 'bg-dark',
        ];
        return $colors[$this->type] ?? 'bg-secondary';
    }

    /**
     * Get time ago format
     * 
     * @return string
     */
    public function getTimeAgo()
    {
        return Yii::$app->formatter->asRelativeTime($this->created_at);
    }

    /**
     * Check if notification is unread
     * 
     * @return bool
     */
    public function isUnread()
    {
        return !$this->is_read;
    }

    /**
     * Get emoji icon based on type
     * 
     * @return string
     */
    public function getIcon()
    {
        return match($this->type) {
            self::TYPE_MEETING => '📅',
            self::TYPE_DOCUMENT => '📄',
            self::TYPE_RESOLUTION => '⚖️',
            self::TYPE_AGENDA => '📋',
            self::TYPE_SYSTEM => '🔔',
            default => '📬',
        };
    }

    /**
     * Scope: Get unread notifications
     */
    public static function unread()
    {
        return static::find()->where(['is_read' => false]);
    }

    /**
     * Scope: Get recent notifications
     */
    public static function recent($limit = 10)
    {
        return static::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit);
    }

    /**
     * Get unread count for a user
     * 
     * @param int $userId
     * @return int
     */
    public static function getUnreadCount($userId)
    {
        return static::find()
            ->where(['user_id' => $userId, 'is_read' => false])
            ->count();
    }

    /**
     * Get recent notifications for a user
     * 
     * @param int $userId
     * @param int $limit
     * @return array
     */
    public static function getRecentForUser($userId, $limit = 10)
    {
        return static::find()
            ->where(['user_id' => $userId])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Mark all notifications as read for a user
     * 
     * @param int $userId
     * @return int number of rows updated
     */
    public static function markAllAsReadForUser($userId)
    {
        return static::updateAll(
            [
                'is_read' => true,
                'read_at' => new Expression('NOW()')
            ],
            [
                'user_id' => $userId,
                'is_read' => false
            ]
        );
    }

    /**
     * Delete old read notifications
     * 
     * @param int $days
     * @return int number of rows deleted
     */
    public static function deleteOldNotifications($days = 30)
    {
        return static::deleteAll([
            'and',
            ['is_read' => true],
            ['<', 'created_at', new Expression("NOW() - INTERVAL '{$days} days'")]
        ]);
    }

    /**
     * Get notifications for a company
     * 
     * @param int $companyId
     * @param int $limit
     * @return array
     */
    public static function getForCompany($companyId, $limit = 50)
    {
        return static::find()
            ->where(['company_id' => $companyId])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Get notifications by type for a user
     * 
     * @param int $userId
     * @param string $type
     * @param int $limit
     * @return array
     */
    public static function getByTypeForUser($userId, $type, $limit = 20)
    {
        return static::find()
            ->where(['user_id' => $userId, 'type' => $type])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    /**
     * Before save - ensure created_at is set
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && empty($this->created_at)) {
                $this->created_at = date('Y-m-d H:i:s');
            }
            return true;
        }
        return false;
    }
}