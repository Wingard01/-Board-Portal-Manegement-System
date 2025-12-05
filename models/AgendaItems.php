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
 * @property int|null $estimated_duration
 * @property string|null $presenter
 * @property int|null $assigned_to
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $status
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property ActionItems[] $actionItems
 * @property Users $assignedTo
 * @property Users $createdBy
 * @property Meetings $meeting
 * @property Resolutions[] $resolutions
 * @property Users $updatedBy
 * @property Votes[] $votes
 * @property AgendaItemAttachments[] $attachments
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
            [['description', 'created_by', 'updated_by', 'assigned_to', 'estimated_duration', 'presenter'], 'default', 'value' => null],
            [['priority'], 'default', 'value' => 1],
            [['status'], 'default', 'value' => 'pending'],
            [['meeting_id', 'title'], 'required'],
            [['meeting_id', 'priority', 'assigned_to', 'created_by', 'updated_by', 'estimated_duration'], 'default', 'value' => null],
            [['meeting_id', 'priority', 'assigned_to', 'created_by', 'updated_by', 'estimated_duration'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['title', 'presenter'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 20],
            [['estimated_duration'], 'integer', 'min' => 1, 'max' => 480],
            [['presenter'], 'string', 'max' => 100],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['assigned_to'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['assigned_to' => 'id']],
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
            'estimated_duration' => 'Estimated Duration (minutes)',
            'presenter' => 'Presenter/Owner',
            'assigned_to' => 'Assigned To',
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
     * Gets query for [[AssignedTo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignedTo()
    {
        return $this->hasOne(Users::class, ['id' => 'assigned_to']);
    }
    
    /**
     * Alias for getAssignedTo() for consistency with other models
     * @return \yii\db\ActiveQuery
     */
    public function getAssignedUser()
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
     * Gets query for [[Attachments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAttachments()
    {
        return $this->hasMany(AgendaItemAttachments::class, ['agenda_item_id' => 'id'])
            ->orderBy(['created_at' => SORT_DESC]);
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
    
    /**
     * Get formatted estimated duration
     * @return string|null
     */
    public function getFormattedDuration()
    {
        if (!$this->estimated_duration) {
            return null;
        }
        
        if ($this->estimated_duration < 60) {
            return $this->estimated_duration . ' minutes';
        } else {
            $hours = floor($this->estimated_duration / 60);
            $minutes = $this->estimated_duration % 60;
            
            if ($minutes > 0) {
                return $hours . 'h ' . $minutes . 'm';
            } else {
                return $hours . ' hour' . ($hours > 1 ? 's' : '');
            }
        }
    }
    
    /**
     * Before save hook
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->created_at = date('Y-m-d H:i:s');
                if (empty($this->created_by) && Yii::$app->user->id) {
                    $this->created_by = Yii::$app->user->id;
                }
            } else {
                $this->updated_at = date('Y-m-d H:i:s');
                if (empty($this->updated_by) && Yii::$app->user->id) {
                    $this->updated_by = Yii::$app->user->id;
                }
            }
            return true;
        }
        return false;
    }
}