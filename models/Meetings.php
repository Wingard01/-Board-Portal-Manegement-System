<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "meetings".
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string $start_time
 * @property string $end_time
 * @property string|null $location
 * @property string|null $recurring
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $status
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property ActionItems[] $actionItems
 * @property AgendaItems[] $agendaItems
 * @property Users $createdBy
 * @property MeetingParticipants[] $meetingParticipants
 * @property Minutes $minutes
 * @property Resolutions[] $resolutions
 * @property Users $updatedBy
 * @property Users[] $users
 * @property Votes[] $votes
 */
class Meetings extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'meetings';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'location', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['recurring'], 'default', 'value' => 'none'],
            [['status'], 'default', 'value' => 'scheduled'],
            [['title', 'start_time', 'end_time'], 'required'],
            [['description'], 'string'],
            [['start_time', 'end_time', 'created_at', 'updated_at'], 'safe'],
            [['created_by', 'updated_by'], 'default', 'value' => null],
            [['created_by', 'updated_by'], 'integer'],
            [['title', 'location'], 'string', 'max' => 255],
            [['recurring', 'status'], 'string', 'max' => 20],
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
            'title' => 'Title',
            'description' => 'Description',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'location' => 'Location',
            'recurring' => 'Recurring',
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
        return $this->hasMany(ActionItems::class, ['meeting_id' => 'id']);
    }

    /**
     * Gets query for [[AgendaItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgendaItems()
    {
        return $this->hasMany(AgendaItems::class, ['meeting_id' => 'id']);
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
     * Gets query for [[MeetingParticipants]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParticipants()
{
    return $this->hasMany(MeetingParticipants::class, ['meeting_id' => 'id']);
}


    /**
     * Gets query for [[Minutes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMinutes()
    {
        return $this->hasOne(Minutes::class, ['meeting_id' => 'id']);
    }

    /**
     * Gets query for [[Resolutions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResolutions()
    {
        return $this->hasMany(Resolutions::class, ['meeting_id' => 'id']);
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
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(Users::class, ['id' => 'user_id'])->viaTable('meeting_participants', ['meeting_id' => 'id']);
    }

    /**
     * Gets query for [[Votes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVotes()
    {
        return $this->hasMany(Votes::class, ['meeting_id' => 'id']);
    }
    public function getMeetingParticipants()
{
    return $this->hasMany(MeetingParticipants::class, ['meeting_id' => 'id']);
}

}
<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class MeetingAttendance extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%meeting_attendance}}';
    }

    public function rules()
    {
        return [
            [['meeting_id', 'user_id'], 'required'],
            [['meeting_id', 'user_id'], 'integer'],
            [['attended_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meeting_id' => 'Meeting ID',
            'user_id' => 'User ID',
            'attended_at' => 'Attended At',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getMeeting()
    {
        return $this->hasOne(Meeting::class, ['id' => 'meeting_id']);
    }
}