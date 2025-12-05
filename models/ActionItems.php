<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "action_items".
 *
 * @property int $id
 * @property int $meeting_id
 * @property int|null $agenda_item_id
 * @property int|null $assigned_to
 * @property string $description
 * @property string|null $status
 * @property string|null $due_date
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property AgendaItems $agendaItem
 * @property Users $assignedTo
 * @property Users $createdBy
 * @property Meetings $meeting
 * @property Users $updatedBy
 */
class ActionItems extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'action_items';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
             [['company_id', 'meeting_id'], 'required'],
            [['agenda_item_id', 'assigned_to', 'due_date', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'pending'],
            [['meeting_id', 'description'], 'required'],
            [['meeting_id', 'agenda_item_id', 'assigned_to', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['meeting_id', 'agenda_item_id', 'assigned_to', 'created_by', 'updated_by'], 'integer'],
            [['description'], 'string'],
            [['due_date', 'created_at', 'updated_at'], 'safe'],
            [['status'], 'string', 'max' => 20],
            [['agenda_item_id'], 'exist', 'skipOnError' => true, 'targetClass' => AgendaItems::class, 'targetAttribute' => ['agenda_item_id' => 'id']],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['assigned_to'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['assigned_to' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['company_id'], 'integer'],
                [['completed_at'], 'safe'],
                [['attachmentFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'pdf, doc, docx, xls, xlsx, ppt, pptx, jpg, jpeg, png, zip', 'maxSize' => 1024 * 1024 * 10],
                    [['attachment_path'], 'string', 'max' => 255],
            [['attachmentFile'], 'file', 'skipOnEmpty' => true],
        ];
    }
    // In app\models\ActionItems.php
public $attachmentFile;
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meeting_id' => 'Meeting ID',
            'agenda_item_id' => 'Agenda Item ID',
            'assigned_to' => 'Assigned To',
            'description' => 'Description',
            'status' => 'Status',
            'due_date' => 'Due Date',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'completed_at' => 'Completed At',
            'attachment_path' => 'Attachment',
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
     * Gets query for [[AssignedTo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignedTo()
    {
        return $this->hasOne(Users::class, ['id' => 'assigned_to']);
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

    /**
     * Gets query for [[UpdatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

    public function getCompany()
{
    return $this->hasOne(Company::class, ['id' => 'company_id']);
}
  public function getAssignedUser()
    {
        return $this->hasOne(User::class, ['id' => 'assigned_to']);
    }

}
