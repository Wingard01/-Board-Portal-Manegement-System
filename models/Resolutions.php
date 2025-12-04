<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "resolutions".
 *
 * @property int $id
 * @property int $meeting_id
 * @property int|null $agenda_item_id
 * @property string $resolution_text
 * @property string|null $status
 * @property int|null $priority
 * @property int|null $created_by
 * @property int|null $approved_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property AgendaItems $agendaItem
 * @property Users $approvedBy
 * @property Users $createdBy
 * @property Meetings $meeting
 */
class Resolutions extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'resolutions';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
                'attributes' => [
                    self::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    self::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
        ];
    }

    public function rules()
    {
        return [
            [['agenda_item_id', 'created_by', 'approved_by'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'proposed'],
            [['meeting_id', 'resolution_text'], 'required'],
            [['meeting_id', 'agenda_item_id', 'created_by', 'approved_by'], 'integer'],
            [['resolution_text'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['status'], 'string', 'max' => 20],
            [['agenda_item_id'], 'exist', 'skipOnError' => true, 'targetClass' => AgendaItems::class, 'targetAttribute' => ['agenda_item_id' => 'id']],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['approved_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['approved_by' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meeting_id' => 'Meeting',
            'agenda_item_id' => 'Agenda Item',
            'resolution_text' => 'Resolution Text',
            'status' => 'Status',
            'priority' => 'Priority',
            'created_by' => 'Created By',
            'approved_by' => 'Approved By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getAgendaItem()
    {
        return $this->hasOne(AgendaItems::class, ['id' => 'agenda_item_id']);
    }

    public function getApprovedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'approved_by']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }
}
