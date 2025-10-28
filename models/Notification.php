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
            [['user_id', 'related_id'], 'integer'],
            [['message'], 'string'],
            [['is_read'], 'boolean'],
            [['created_at', 'read_at'], 'safe'],
            [['type'], 'string', 'max' => 50],
            [['title', 'link'], 'string', 'max' => 255],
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
        ];
    }

    /**
     * Get user relation
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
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
            return $this->save(false);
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
}