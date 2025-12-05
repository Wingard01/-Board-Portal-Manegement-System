<?php
namespace app\models;

use Yii;

/**
 * This is the model class for table "message_thread_participants".
 *
 * @property int $id
 * @property int $thread_id
 * @property int $user_id
 * @property string $joined_at
 * 
 * @property MessageThread $thread
 * @property User $user
 */
class MessageThreadParticipant extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'message_thread_participants';
    }

    public function rules()
    {
        return [
            [['thread_id', 'user_id'], 'required'],
            [['thread_id', 'user_id'], 'integer'],
            [['joined_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'thread_id' => 'Thread',
            'user_id' => 'User',
            'joined_at' => 'Joined At',
        ];
    }

    public function getThread()
    {
        return $this->hasOne(MessageThread::class, ['id' => 'thread_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}