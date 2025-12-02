<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "agenda_items".
 *
 * @property int $id
 * @property int $meeting_id
 * @property string $title
 * @property string|null $description
 * @property int|null $priority
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $status
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property ActionItems[] $actionItems
 * @property Users $createdBy
 * @property Meetings $meeting
 * @property Resolutions[] $resolutions
 * @property Users $updatedBy
 * @property Votes[] $votes
 */
class AgendaItems extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agenda_items';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['priority'], 'default', 'value' => 1],
            [['status'], 'default', 'value' => 'pending'],
            [['meeting_id', 'title'], 'required'],
            [['meeting_id', 'priority', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['meeting_id', 'priority', 'created_by', 'updated_by'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['title'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 20],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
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
            'title' => 'Title',
            'description' => 'Description',
            'priority' => 'Priority',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[ActionItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActionItems()
    {
        return $this->hasMany(ActionItems::class, ['agenda_item_id' => 'id']);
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
     * Gets query for [[Resolutions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResolutions()
    {
        return $this->hasMany(Resolutions::class, ['agenda_item_id' => 'id']);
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

    /**
     * Gets query for [[Votes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVotes()
    {
        return $this->hasMany(Votes::class, ['agenda_item_id' => 'id']);
    }
    
    /**
     * Get available action items from the same meeting that can be linked
     * @return \app\models\ActionItems[]
     */
    public function getAvailableActionItems()
    {
        return ActionItems::find()
            ->where(['meeting_id' => $this->meeting_id])
            ->andWhere(['or', 
                ['agenda_item_id' => null],
                ['agenda_item_id' => $this->id]
            ])
            ->orderBy(['status' => SORT_ASC, 'due_date' => SORT_ASC])
            ->all();
    }
    
    /**
     * Get all action items from the same meeting (including those linked to other agenda items)
     * @return \app\models\ActionItems[]
     */
    public function getAllMeetingActionItems()
    {
        return ActionItems::find()
            ->where(['meeting_id' => $this->meeting_id])
            ->orderBy(['status' => SORT_ASC, 'due_date' => SORT_ASC])
            ->all();
    }
}