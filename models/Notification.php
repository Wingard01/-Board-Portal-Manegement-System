<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "notifications".
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string|null $message
 * @property string|null $link
 * @property bool|null $is_read
 * @property string|null $created_at
 * @property string|null $type
 * @property int|null $related_id
 * @property string|null $read_at
 * @property int|null $company_id
 * @property int|null $created_by
 *
 * @property Users $user
 * @property Users $creator
 */
class Notifications extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'notifications';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false, // No updated_at column
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'title'], 'required'],
            [['user_id', 'related_id', 'company_id', 'created_by'], 'integer'],
            [['message'], 'string'],
            [['is_read'], 'boolean'],
            [['created_at', 'read_at'], 'safe'],
            [['title', 'link'], 'string', 'max' => 255],
            [['type'], 'string', 'max' => 50],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'title' => 'Title',
            'message' => 'Message',
            'link' => 'Link',
            'is_read' => 'Is Read',
            'created_at' => 'Created At',
            'type' => 'Type',
            'related_id' => 'Related ID',
            'read_at' => 'Read At',
            'company_id' => 'Company ID',
            'created_by' => 'Created By',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /**
     * Gets query for [[Creator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreator()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    /**
     * Mark notification as read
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
     * Get unread notifications count for a user
     */
    public static function getUnreadCount($userId)
    {
        return static::find()
            ->where(['user_id' => $userId, 'is_read' => false])
            ->count();
    }

    /**
     * Get recent notifications for a user
     */
    public static function getRecent($userId, $limit = 10)
    {
        return static::find()
            ->where(['user_id' => $userId])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }
}