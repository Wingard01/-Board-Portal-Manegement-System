<?php
namespace app\models;

use Yii;

/**
 * This is the model class for table "messages".
 *
 * @property int $id
 * @property int $thread_id
 * @property int $sender_id
 * @property int $receiver_id
 * @property string $message
 * @property string $status
 * @property string $created_at
 * 
 * @property User $sender
 * @property User $receiver
 * @property MessageThread $thread
 */
class Message extends \yii\db\ActiveRecord
{
    const STATUS_UNREAD = 'unread';
    const STATUS_READ = 'read';

    public static function tableName()
    {
        return 'messages';
    }

    public function rules()
    {
        return [
            [['sender_id', 'receiver_id', 'message'], 'required'],
            [['thread_id', 'sender_id', 'receiver_id'], 'integer'],
            [['message'], 'string'],
            [['created_at'], 'safe'],
            [['status'], 'string', 'max' => 50],
            [['status'], 'default', 'value' => self::STATUS_UNREAD],
            [['thread_id'], 'exist', 'skipOnError' => true, 'targetClass' => MessageThread::class, 'targetAttribute' => ['thread_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'thread_id' => 'Thread',
            'sender_id' => 'Sender',
            'receiver_id' => 'Receiver',
            'message' => 'Message',
            'status' => 'Status',
            'created_at' => 'Sent At',
        ];
    }

    public function getSender()
    {
        return $this->hasOne(User::class, ['id' => 'sender_id']);
    }

    public function getReceiver()
    {
        return $this->hasOne(User::class, ['id' => 'receiver_id']);
    }

    public function getThread()
    {
        return $this->hasOne(MessageThread::class, ['id' => 'thread_id']);
    }

    public function markAsRead()
    {
        $this->status = self::STATUS_READ;
        return $this->save(false);
    }

    public function getTimeAgo()
    {
        return Yii::$app->formatter->asRelativeTime($this->created_at);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && empty($this->thread_id)) {
                // Create a new thread for direct messages
                $thread = new MessageThread();
                $thread->subject = "Direct Message";
                $thread->created_by = $this->sender_id;
                if ($thread->save()) {
                    $this->thread_id = $thread->id;
                    
                    // Add participants
                    $participant1 = new MessageThreadParticipant();
                    $participant1->thread_id = $thread->id;
                    $participant1->user_id = $this->sender_id;
                    $participant1->save();

                    $participant2 = new MessageThreadParticipant();
                    $participant2->thread_id = $thread->id;
                    $participant2->user_id = $this->receiver_id;
                    $participant2->save();
                }
            }
            return true;
        }
        return false;
    }
    public static function getUnreadCount($userId)
{
    return self::find()
        ->where(['receiver_id' => $userId, 'status' => self::STATUS_UNREAD])
        ->count();
}
}