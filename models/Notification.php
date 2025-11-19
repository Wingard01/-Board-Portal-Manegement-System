<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class Notification extends ActiveRecord
{
    const TYPE_MEETING_SCHEDULED = 'meeting_scheduled';
    const TYPE_MEETING_UPDATED = 'meeting_updated';
    const TYPE_MEETING_CANCELLED = 'meeting_cancelled';
    const TYPE_MEETING_REMINDER_7D = 'meeting_reminder_7d';
    const TYPE_MEETING_REMINDER_24H = 'meeting_reminder_24h';
    const TYPE_MEETING_REMINDER_1H = 'meeting_reminder_1h';
    const TYPE_PAPERS_UPLOADED = 'papers_uploaded';
    const TYPE_PAPERS_UPDATED = 'papers_updated';
    const TYPE_MINUTES_PUBLISHED = 'minutes_published';
    const TYPE_ACTION_ASSIGNED = 'action_assigned';
    const TYPE_ACTION_DUE_SOON = 'action_due_soon';
    const TYPE_ACTION_DUE_TODAY = 'action_due_today';
    const TYPE_ACTION_OVERDUE = 'action_overdue';
    const TYPE_ACTION_COMPLETED = 'action_completed';
    const TYPE_RESOLUTION_PASSED = 'resolution_passed';
    const TYPE_ADDED_TO_BOARD = 'added_to_board';
    const TYPE_ROLE_CHANGED = 'role_changed';

    public static function tableName()
    {
        return 'notifications';
    }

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

    public function rules()
    {
        return [
            [['user_id', 'title'], 'required'],
            [['user_id', 'company_id', 'board_id', 'committee_id'], 'integer'],
            [['message'], 'string'],
            [['is_read', 'email_sent'], 'boolean'],
            [['created_at', 'read_at', 'email_sent_at'], 'safe'],
            [['notification_type'], 'string', 'max' => 50],
            [['title'], 'string', 'max' => 255],
            [['action_url'], 'string', 'max' => 500],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User',
            'company_id' => 'Company',
            'board_id' => 'Board',
            'committee_id' => 'Committee',
            'notification_type' => 'Type',
            'title' => 'Title',
            'message' => 'Message',
            'action_url' => 'Action URL',
            'is_read' => 'Read',
            'read_at' => 'Read At',
            'email_sent' => 'Email Sent',
            'email_sent_at' => 'Email Sent At',
            'created_at' => 'Created At',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    public function getBoard()
    {
        return $this->hasOne(Board::class, ['id' => 'board_id']);
    }

    public function getCommittee()
    {
        return $this->hasOne(Committee::class, ['id' => 'committee_id']);
    }

    public function markAsRead()
    {
        if (!$this->is_read) {
            $this->is_read = true;
            $this->read_at = new Expression('NOW()');
            return $this->save(false);
        }
        return true;
    }

    public function markEmailSent()
    {
        if (!$this->email_sent) {
            $this->email_sent = true;
            $this->email_sent_at = new Expression('NOW()');
            return $this->save(false);
        }
        return true;
    }

    public function getIconClass()
    {
        $icons = [
            self::TYPE_MEETING_SCHEDULED => 'mdi mdi-calendar',
            self::TYPE_MEETING_UPDATED => 'mdi mdi-calendar-edit',
            self::TYPE_MEETING_CANCELLED => 'mdi mdi-calendar-remove',
            self::TYPE_MEETING_REMINDER_7D => 'mdi mdi-calendar-clock',
            self::TYPE_MEETING_REMINDER_24H => 'mdi mdi-calendar-alert',
            self::TYPE_MEETING_REMINDER_1H => 'mdi mdi-calendar-alert',
            self::TYPE_PAPERS_UPLOADED => 'mdi mdi-file-document',
            self::TYPE_PAPERS_UPDATED => 'mdi mdi-file-document-edit',
            self::TYPE_MINUTES_PUBLISHED => 'mdi mdi-file-document-outline',
            self::TYPE_ACTION_ASSIGNED => 'mdi mdi-clipboard-check',
            self::TYPE_ACTION_DUE_SOON => 'mdi mdi-clock-alert',
            self::TYPE_ACTION_DUE_TODAY => 'mdi mdi-alert-circle',
            self::TYPE_ACTION_OVERDUE => 'mdi mdi-alert',
            self::TYPE_ACTION_COMPLETED => 'mdi mdi-check-circle',
            self::TYPE_RESOLUTION_PASSED => 'mdi mdi-gavel',
            self::TYPE_ADDED_TO_BOARD => 'mdi mdi-account-plus',
            self::TYPE_ROLE_CHANGED => 'mdi mdi-account-edit',
        ];
        return $icons[$this->notification_type] ?? 'mdi mdi-bell';
    }

    public function getBgClass()
    {
        $colors = [
            self::TYPE_MEETING_SCHEDULED => 'bg-info',
            self::TYPE_MEETING_UPDATED => 'bg-warning',
            self::TYPE_MEETING_CANCELLED => 'bg-danger',
            self::TYPE_MEETING_REMINDER_7D => 'bg-info',
            self::TYPE_MEETING_REMINDER_24H => 'bg-warning',
            self::TYPE_MEETING_REMINDER_1H => 'bg-danger',
            self::TYPE_PAPERS_UPLOADED => 'bg-primary',
            self::TYPE_PAPERS_UPDATED => 'bg-warning',
            self::TYPE_MINUTES_PUBLISHED => 'bg-success',
            self::TYPE_ACTION_ASSIGNED => 'bg-primary',
            self::TYPE_ACTION_DUE_SOON => 'bg-warning',
            self::TYPE_ACTION_DUE_TODAY => 'bg-warning',
            self::TYPE_ACTION_OVERDUE => 'bg-danger',
            self::TYPE_ACTION_COMPLETED => 'bg-success',
            self::TYPE_RESOLUTION_PASSED => 'bg-info',
            self::TYPE_ADDED_TO_BOARD => 'bg-success',
            self::TYPE_ROLE_CHANGED => 'bg-info',
        ];
        return $colors[$this->notification_type] ?? 'bg-secondary';
    }

    public function getTimeAgo()
    {
        return Yii::$app->formatter->asRelativeTime($this->created_at);
    }

    public function isUnread()
    {
        return !$this->is_read;
    }

    public static function unread()
    {
        return static::find()->where(['is_read' => false]);
    }

    public static function recent($limit = 10)
    {
        return static::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit);
    }

    public static function forUser($userId)
    {
        return static::find()->where(['user_id' => $userId]);
    }

    public static function forCompany($companyId)
    {
        return static::find()->where(['company_id' => $companyId]);
    }

    public static function forBoard($boardId)
    {
        return static::find()->where(['board_id' => $boardId]);
    }

    public static function unreadCount($userId)
    {
        return static::find()
            ->where(['user_id' => $userId, 'is_read' => false])
            ->count();
    }
}