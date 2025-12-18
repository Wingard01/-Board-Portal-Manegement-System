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
 * @property int|null $company_id
 * @property string|null $google_calendar_event_id
 * @property string|null $meeting_type
 * @property int|null $committee_id
 * @property int|null $department_id
 * @property string|null $meeting_number
 * @property string|null $virtual_meeting_link
 * @property string|null $meeting_platform
 *
 * @property ActionItems[] $actionItems
 * @property AgendaItems[] $agendaItems
 * @property Committee $committee
 * @property Department $department
 * @property Users $createdBy
 * @property MeetingParticipants[] $meetingParticipants
 * @property Minutes $minutes
 * @property Resolutions[] $resolutions
 * @property Users $updatedBy
 * @property Users[] $users
 * @property Votes[] $votes
 * @property Company $company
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
            [['title', 'start_time', 'end_time'], 'required'],
            [['description', 'virtual_meeting_link'], 'string'],
            [['start_time', 'end_time', 'created_at', 'updated_at'], 'safe'],
            [['created_by', 'updated_by', 'company_id', 'committee_id', 'department_id'], 'integer'],
            [['title', 'location', 'google_calendar_event_id'], 'string', 'max' => 255],
            [['recurring', 'status', 'meeting_type'], 'string', 'max' => 20],
            [['meeting_number', 'meeting_platform'], 'string', 'max' => 50],
            [['description', 'location', 'created_by', 'updated_by', 'company_id', 'google_calendar_event_id', 'meeting_type', 'committee_id', 'department_id', 'meeting_number', 'virtual_meeting_link', 'meeting_platform'], 'default', 'value' => null],
            [['recurring'], 'default', 'value' => 'none'],
            [['status'], 'default', 'value' => 'scheduled'],
            [['meeting_type'], 'in', 'range' => ['board', 'executive', 'shareholder', 'general', 'committee', 'department']],
            [['meeting_platform'], 'in', 'range' => ['zoom', 'teams', 'meet', 'webex', 'other']],
            [['meeting_number'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Company::class, 'targetAttribute' => ['company_id' => 'id']],
            [['committee_id'], 'exist', 'skipOnError' => true, 'targetClass' => Committee::class, 'targetAttribute' => ['committee_id' => 'id']],
            [['department_id'], 'exist', 'skipOnError' => true, 'targetClass' => Department::class, 'targetAttribute' => ['department_id' => 'id']],
            // Custom validation for meeting_type constraints
            ['meeting_type', 'validateMeetingTypeConstraints'],
        ];
    }

    /**
     * Custom validation for meeting_type constraints
     */
    public function validateMeetingTypeConstraints($attribute, $params)
    {
        if ($this->meeting_type === 'committee') {
            if (empty($this->committee_id)) {
                $this->addError('committee_id', 'Committee ID is required for committee meetings.');
            }
            if (!empty($this->department_id)) {
                $this->addError('department_id', 'Department ID must be null for committee meetings.');
            }
        } elseif ($this->meeting_type === 'department') {
            if (empty($this->department_id)) {
                $this->addError('department_id', 'Department ID is required for department meetings.');
            }
            if (!empty($this->committee_id)) {
                $this->addError('committee_id', 'Committee ID must be null for department meetings.');
            }
        } elseif (in_array($this->meeting_type, ['board', 'executive', 'shareholder', 'general'])) {
            if (!empty($this->committee_id) || !empty($this->department_id)) {
                $this->addError('meeting_type', 'Committee ID and Department ID must be null for this meeting type.');
            }
        }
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
            'company_id' => 'Company',
            'google_calendar_event_id' => 'Google Calendar Event ID',
            'meeting_type' => 'Meeting Type',
            'committee_id' => 'Committee',
            'department_id' => 'Department',
            'meeting_number' => 'Meeting Number',
            'virtual_meeting_link' => 'Virtual Meeting Link',
            'meeting_platform' => 'Meeting Platform',
        ];
    }

    /**
     * Gets query for [[ActionItems]].
     */
    public function getActionItems()
    {
        return $this->hasMany(ActionItems::class, ['meeting_id' => 'id']);
    }

    /**
     * Gets query for [[AgendaItems]].
     */
    public function getAgendaItems()
    {
        return $this->hasMany(AgendaItems::class, ['meeting_id' => 'id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[UpdatedBy]].
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

    /**
     * Gets query for [[Company]].
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    /**
     * Gets query for [[Committee]].
     */
    public function getCommittee()
    {
        return $this->hasOne(Committee::class, ['id' => 'committee_id']);
    }

    /**
     * Gets query for [[Department]].
     */
    public function getDepartment()
    {
        return $this->hasOne(Department::class, ['id' => 'department_id']);
    }

    /**
     * Gets query for [[MeetingParticipants]].
     */
    public function getParticipants()
    {
        return $this->hasMany(MeetingParticipants::class, ['meeting_id' => 'id']);
    }

    /**
     * Gets query for [[MeetingParticipants]].
     */
    public function getMeetingParticipants()
    {
        return $this->hasMany(MeetingParticipants::class, ['meeting_id' => 'id']);
    }

    /**
     * Gets query for [[Minutes]].
     */
    public function getMinutes()
    {
        return $this->hasOne(Minutes::class, ['meeting_id' => 'id']);
    }

    /**
     * Gets query for [[Resolutions]].
     */
    public function getResolutions()
    {
        return $this->hasMany(Resolutions::class, ['meeting_id' => 'id']);
    }

    /**
     * Gets query for [[Users]].
     */
    public function getUsers()
    {
        return $this->hasMany(Users::class, ['id' => 'user_id'])->viaTable('meeting_participants', ['meeting_id' => 'id']);
    }

    /**
     * Gets query for [[Votes]].
     */
    public function getVotes()
    {
        return $this->hasMany(Votes::class, ['meeting_id' => 'id']);
    }

    /**
     * Generate unique meeting number
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && empty($this->meeting_number)) {
                $this->meeting_number = $this->generateMeetingNumber();
            }
            return true;
        }
        return false;
    }

    /**
     * Generate meeting number based on meeting type and date
     */
    private function generateMeetingNumber()
    {
        $prefix = match($this->meeting_type) {
            'board' => 'BD',
            'executive' => 'EX',
            'shareholder' => 'SH',
            'general' => 'GN',
            'committee' => 'CM',
            'department' => 'DP',
            default => 'MT',
        };

        $year = date('Y');
        $date = date('Ymd');
        
        // Find the last meeting number with this prefix and year
        $lastMeeting = self::find()
            ->where(['like', 'meeting_number', $prefix . '-' . $year])
            ->orderBy(['meeting_number' => SORT_DESC])
            ->one();

        if ($lastMeeting && preg_match('/' . $prefix . '-' . $year . '-(\d+)/', $lastMeeting->meeting_number, $matches)) {
            $sequence = intval($matches[1]) + 1;
        } else {
            $sequence = 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $year, $sequence);
    }
}