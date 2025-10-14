<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "resolutions".
 *
 * @property int $id
 * @property int $meeting_id
 * @property int|null $agenda_item_id
 * @property string $resolution_text
 * @property string|null $status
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


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'resolutions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['agenda_item_id', 'created_by', 'approved_by'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'proposed'],
            [['meeting_id', 'resolution_text'], 'required'],
            [['meeting_id', 'agenda_item_id', 'created_by', 'approved_by'], 'default', 'value' => null],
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

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meeting_id' => 'Meeting ID',
            'agenda_item_id' => 'Agenda Item ID',
            'resolution_text' => 'Resolution Text',
            'status' => 'Status',
            'created_by' => 'Created By',
            'approved_by' => 'Approved By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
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
     * Gets query for [[ApprovedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApprovedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'approved_by']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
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
