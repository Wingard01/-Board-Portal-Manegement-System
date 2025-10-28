<?php
namespace app\models;

use Yii;

/**
 * This is the model class for table "message_threads".
 *
 * @property int $id
 * @property string $subject
 * @property int $created_by
 * @property string $created_at
 * 
 * @property User $createdBy
 * @property MessageThreadParticipant[] $participants
 * @property Message[] $messages
 */
class MessageThread extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'message_threads';
    }

    public function rules()
    {
        return [
            [['subject', 'created_by'], 'required'],
            [['created_by'], 'integer'],
            [['created_at'], 'safe'],
            [['subject'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'subject' => 'Subject',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
        ];
    }

    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getParticipants()
    {
        return $this->hasMany(MessageThreadParticipant::class, ['thread_id' => 'id']);
    }

    public function getMessages()
    {
        return $this->hasMany(Message::class, ['thread_id' => 'id'])->orderBy(['created_at' => SORT_ASC]);
    }

    public function getLastMessage()
    {
        return $this->hasOne(Message::class, ['thread_id' => 'id'])->orderBy(['created_at' => SORT_DESC]);
    }
}