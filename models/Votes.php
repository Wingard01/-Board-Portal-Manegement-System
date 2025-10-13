<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "votes".
 *
 * @property int $id
 * @property int $meeting_id
 * @property int $agenda_item_id
 * @property int $user_id
 * @property string $vote
 * @property string|null $created_at
 *
 * @property AgendaItems $agendaItem
 * @property Meetings $meeting
 * @property Users $user
 */
class Votes extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'votes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['meeting_id', 'agenda_item_id', 'user_id', 'vote'], 'required'],
            [['meeting_id', 'agenda_item_id', 'user_id'], 'default', 'value' => null],
            [['meeting_id', 'agenda_item_id', 'user_id'], 'integer'],
            [['created_at'], 'safe'],
            [['vote'], 'string', 'max' => 10],
            [['agenda_item_id'], 'exist', 'skipOnError' => true, 'targetClass' => AgendaItems::class, 'targetAttribute' => ['agenda_item_id' => 'id']],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meeting_id' => 'Meeting ID',
            'agenda_item_id' => 'Agenda Item ID',
            'user_id' => 'User ID',
            'vote' => 'Vote',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[AgendaItem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgendaItem()
    {
        return $this->hasOne(AgendaItems::class, ['id' => 'agenda_item_id']);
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
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

}
