<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "meeting_participants".
 *
 * @property int $id
 * @property int $meeting_id
 * @property int|null $user_id
 * @property string|null $email
 * @property string|null $name
 * @property string $role
 * @property string|null $status
 * @property string|null $invitation_sent_at
 * @property string|null $created_at
 *
 * @property Meetings $meeting
 * @property Users $user
 */
class MeetingParticipants extends ActiveRecord
{
    const ROLE_ATTENDEE = 'attendee';
    const ROLE_CHAIRPERSON = 'chairperson';
    const ROLE_SECRETARY = 'secretary';
    
    const STATUS_INVITED = 'invited';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_DECLINED = 'declined';

    public static function tableName()
    {
        return 'meeting_participants';
    }

    public function rules()
    {
        return [
            [['meeting_id', 'role'], 'required'],
            [['meeting_id', 'user_id'], 'integer'],
            [['role', 'status'], 'string'],
            [['invitation_sent_at', 'created_at'], 'safe'],
            [['email'], 'email'],
            [['name'], 'string', 'max' => 255],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            // Custom validation for either user_id or email
            [['user_id', 'email'], 'validateParticipant'],
        ];
    }

    public function validateParticipant($attribute, $params)
    {
        if (empty($this->user_id) && empty($this->email)) {
            $this->addError('user_id', 'Either select a user or enter an email address.');
            $this->addError('email', 'Either select a user or enter an email address.');
        }
        
        if (!empty($this->user_id) && !empty($this->email)) {
            $this->addError('email', 'Please choose either a user or an external email, not both.');
        }
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'meeting_id' => 'Meeting ID',
            'user_id' => 'User',
            'email' => 'Email Address',
            'name' => 'Full Name',
            'role' => 'Role',
            'status' => 'Status',
            'invitation_sent_at' => 'Invitation Sent At',
            'created_at' => 'Created At',
        ];
    }

    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /**
     * Get participant's email address
     */
    public function getParticipantEmail()
    {
        if ($this->user_id && $this->user && $this->user->email) {
            return $this->user->email;
        }
        return $this->email;
    }

    /**
     * Get participant's name
     */
    public function getParticipantName()
    {
        if ($this->user_id && $this->user) {
            return $this->user->getFullName();
        }
        return $this->name ?: 'Unknown';
    }

    /**
     * Get display name for the participant
     */
    public function getDisplayName()
    {
        return $this->getParticipantName();
    }

    /**
     * Get display email for the participant
     */
    public function getDisplayEmail()
    {
        return $this->getParticipantEmail();
    }

    /**
     * Check if participant is external (not in users table)
     */
    public function isExternal()
    {
        return empty($this->user_id);
    }

    /**
     * Get role name for display
     */
    public function getRoleName()
    {
        $roleNames = [
            self::ROLE_ATTENDEE => 'Attendee',
            self::ROLE_CHAIRPERSON => 'Chairperson',
            self::ROLE_SECRETARY => 'Secretary',
        ];
        
        return $roleNames[$this->role] ?? $this->role;
    }
}