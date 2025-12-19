<?php
namespace app\models;

use Yii;

/**
 * This is the model class for table "meeting_types".
 *
 * @property int $id
 * @property int $meeting_id
 * @property string $type
 * @property string|null $created_at
 *
 * @property Meetings $meeting
 */
class MeetingTypes extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'meeting_types';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['meeting_id', 'type'], 'required'],
            [['meeting_id'], 'integer'],
            [['created_at'], 'safe'],
            [['type'], 'string', 'max' => 20],
            [['type'], 'in', 'range' => ['board', 'executive', 'shareholder', 'general', 'committee', 'department']],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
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
            'type' => 'Type',
            'created_at' => 'Created At',
        ];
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
}