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
 * @property string|null $priority
 * @property string|null $resolution_date
 * @property string|null $voting_outcome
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

// In models/Resolutions.php
public function rules()
{
    return [
        [['agenda_item_id', 'resolution_text', 'status'], 'required'],
        [['agenda_item_id', 'approved_by', 'priority'], 'integer'],
        [['resolution_date'], 'safe'],
        [['status'], 'string', 'max' => 20],
        [['agenda_item_id'], 'exist', 'skipOnError' => true, 'targetClass' => AgendaItems::class, 'targetAttribute' => ['agenda_item_id' => 'id']],
        [['approved_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['approved_by' => 'id']],
        ['approved_by', 'default', 'value' => null],
      ['priority', 'integer'],
['priority', 'default', 'value' => 1],

        ['status', 'default', 'value' => 'proposed'],
    ];
}

public function attributeLabels()
{
    return [
        'id' => 'ID',
        'agenda_item_id' => 'Agenda Item',
        'resolution_text' => 'Resolution Text',
        'resolution_date' => 'Resolution Date',
        'status' => 'Status',
        'priority' => 'Priority',
        'approved_by' => 'Approved By',
        'created_at' => 'Created At',
        'updated_at' => 'Updated At',
        'created_by' => 'Created By',
        'updated_by' => 'Updated By',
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
    
    /**
     * Get status options for dropdown
     */
    public static function getStatusOptions()
    {
        return [
            'draft' => 'Draft',
            'proposed' => 'Proposed',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'pending' => 'Pending'
        ];
    }
    
    /**
     * Get priority options for dropdown
     */
    public static function getPriorityOptions()
    {
        return [
            'normal' => 'Normal Priority',
            'urgent' => 'Urgent Priority'
        ];
    }
    
    /**
     * Before save hook
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                if (empty($this->created_by) && Yii::$app->user->id) {
                    $this->created_by = Yii::$app->user->id;
                }
            }
            return true;
        }
        return false;
    }
}