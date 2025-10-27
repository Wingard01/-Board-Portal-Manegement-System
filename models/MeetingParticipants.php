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
    /** ================== ROLE CONSTANTS ================== **/
    const ROLE_ATTENDEE = 'attendee';
    const ROLE_CHAIRPERSON = 'chairperson';
    const ROLE_SECRETARY = 'secretary';
    const ROLE_MEMBER = 'member';
    const ROLE_OBSERVER = 'observer';
    const ROLE_GUEST = 'guest';

    /** ================== STATUS CONSTANTS ================== **/
    const STATUS_PENDING = 'pending';
    const STATUS_INVITED = 'invited';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_DECLINED = 'declined';
    const STATUS_TENTATIVE = 'tentative';

    /** ================== TABLE NAME ================== **/
    public static function tableName()
    {
        return '{{%meeting_participants}}';
    }

    /** ================== VALIDATION RULES ================== **/
    public function rules()
    {
        return [
            [['meeting_id', 'role'], 'required'],
            [['meeting_id', 'user_id'], 'integer'],
            [['role', 'status'], 'string'],
            [['invitation_sent_at', 'created_at'], 'safe'],
            [['email'], 'email'],
            [['name'], 'string', 'max' => 255],
            [['role'], 'default', 'value' => self::ROLE_MEMBER],
            [['status'], 'default', 'value' => self::STATUS_PENDING],
            [['meeting_id'], 'exist', 'skipOnError' => true, 'targetClass' => Meetings::class, 'targetAttribute' => ['meeting_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['user_id', 'email'], 'validateParticipant'],
        ];
    }

    /** ================== CUSTOM VALIDATION ================== **/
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

    /** ================== ATTRIBUTE LABELS ================== **/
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

    /** ================== RELATIONS ================== **/
    public function getMeeting()
    {
        return $this->hasOne(Meetings::class, ['id' => 'meeting_id']);
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /** ================== PARTICIPANT INFO ================== **/
    public function getParticipantEmail()
    {
        if ($this->user_id && $this->user && $this->user->email) {
            return $this->user->email;
        }
        return $this->email ?: 'No email';
    }

    public function getParticipantName()
    {
        if ($this->user_id && $this->user) {
            return $this->user->getFullName();
        }
        return $this->name ?: 'Unknown';
    }

    public function getDisplayName()
    {
        return $this->getParticipantName();
    }

    public function getDisplayEmail()
    {
        return $this->getParticipantEmail();
    }

    public function isExternal()
    {
        return empty($this->user_id);
    }

    /** ================== ROLE / STATUS NAMES ================== **/
    public function getRoleName()
    {
        $roles = [
            self::ROLE_ATTENDEE => 'Attendee',
            self::ROLE_CHAIRPERSON => 'Chairperson',
            self::ROLE_SECRETARY => 'Secretary',
            self::ROLE_MEMBER => 'Member',
            self::ROLE_OBSERVER => 'Observer',
            self::ROLE_GUEST => 'Guest',
        ];

        return $roles[$this->role] ?? 'Unknown Role';
    }

    public function getStatusName()
    {
        $statuses = [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_INVITED => 'Invited',
            self::STATUS_ACCEPTED => 'Accepted',
            self::STATUS_DECLINED => 'Declined',
            self::STATUS_TENTATIVE => 'Tentative',
        ];

        return $statuses[$this->status] ?? 'Unknown Status';
    }

    public function isChairperson()
    {
        return $this->role === self::ROLE_CHAIRPERSON;
    }

    public function isSecretary()
    {
        return $this->role === self::ROLE_SECRETARY;
    }

    /** ================== EMAIL METHODS ================== **/
    public function sendInvitationEmail()
    {
        $email = $this->getParticipantEmail();

        if (empty($email)) {
            Yii::error("No email address for participant: " . $this->getParticipantName());
            return false;
        }

        try {
            return Yii::$app->mailer->compose('meetingInvitation', [
                    'participant' => $this, 
                    'meeting' => $this->meeting
                ])
                ->setFrom([Yii::$app->params['adminEmail'] => Yii::$app->name])
                ->setTo($email)
                ->setSubject('Meeting Invitation: ' . $this->meeting->title)
                ->send();
        } catch (\Exception $e) {
            Yii::error("Failed to send email to {$email}: " . $e->getMessage());
            return false;
        }
    }

    public function sendReminderEmail()
    {
        $email = $this->getParticipantEmail();

        if (empty($email)) return false;

        try {
            return Yii::$app->mailer->compose('meetingReminder', [
                    'participant' => $this, 
                    'meeting' => $this->meeting
                ])
                ->setFrom([Yii::$app->params['adminEmail'] => Yii::$app->name])
                ->setTo($email)
                ->setSubject('Meeting Reminder: ' . $this->meeting->title)
                ->send();
        } catch (\Exception $e) {
            Yii::error("Failed to send reminder to {$email}: " . $e->getMessage());
            return false;
        }
    }
}
