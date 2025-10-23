<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "meeting_participants".
 *
 * @property int $id
 * @property int $meeting_id
 * @property int $user_id
 * @property string|null $role_name  <-- changed to string (RBAC)
 * @property string|null $rsvp_status
 * @property string|null $attendance_status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Users $createdBy
 * @property Meetings $meeting
 * @property Users $updatedBy
 * @property Users $user
 */
class MeetingParticipants extends ActiveRecord
{
    public static function tableName()
    {
        return 'meeting_participants';
    }

    public function rules()
    {
        return [
            [['created_by', 'updated_by'], 'default', 'value' => null],
            [['rsvp_status'], 'default', 'value' => 'tentative'],
            [['attendance_status'], 'default', 'value' => 'absent'],
            [['meeting_id', 'user_id'], 'required'],
            [['meeting_id', 'user_id', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],

            // role_name now stores RBAC role (string)
            [['role_name'], 'string', 'max' => 64],
            [['rsvp_status', 'attendance_status'], 'string', 'max' => 20],

            [['meeting_id', 'user_id'], 'unique', 'targetAttribute' => ['meeting_id', 'user_id']],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meeting_id' => 'Meeting ID',
            'user_id' => 'User ID',
            'role_name' => 'Role (RBAC)',
            'rsvp_status' => 'RSVP Status',
            'attendance_status' => 'Attendance Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /**
     * Get the actual RBAC role object for this participant
     */
    public function getRbacRole()
    {
        return $this->role_name ? Yii::$app->authManager->getRole($this->role_name) : null;
    }
}
