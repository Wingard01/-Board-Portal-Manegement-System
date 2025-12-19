<?php
namespace app\models;

use Yii;

/**
 * This is the model class for table "meetings".
 * Enhanced with Meeting-Based Access Control and Multiple Meeting Types
 */
class Meetings extends \yii\db\ActiveRecord
{
    // Virtual attributes for form handling
    public $meeting_types = [];
    public $participant_ids = [];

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
            
            // Virtual attributes for multiple meeting types and participants
            [['meeting_types', 'participant_ids'], 'safe'],
            [['meeting_types'], 'required', 'message' => 'Please select at least one meeting type.'],
            ['meeting_types', 'each', 'rule' => ['in', 'range' => ['board', 'executive', 'shareholder', 'general', 'committee', 'department']]],
            
            // Conditional validation
            ['committee_id', 'required', 'when' => function($model) {
                return is_array($model->meeting_types) && in_array('committee', $model->meeting_types);
            }, 'whenClient' => "function (attribute, value) {
                var types = $('#meetings-meeting_types').val() || [];
                return types.includes('committee');
            }"],
            ['department_id', 'required', 'when' => function($model) {
                return is_array($model->meeting_types) && in_array('department', $model->meeting_types);
            }, 'whenClient' => "function (attribute, value) {
                var types = $('#meetings-meeting_types').val() || [];
                return types.includes('department');
            }"],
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
            'company_id' => 'Company',
            'google_calendar_event_id' => 'Google Calendar Event ID',
            'meeting_type' => 'Meeting Type',
            'meeting_types' => 'Meeting Types',
            'committee_id' => 'Committee',
            'department_id' => 'Department',
            'meeting_number' => 'Meeting Number',
            'virtual_meeting_link' => 'Virtual Meeting Link',
            'meeting_platform' => 'Meeting Platform',
            'participant_ids' => 'Participants',
        ];
    }

    /**
     * Load meeting types from meeting_types table after finding record
     */
    public function afterFind()
    {
        parent::afterFind();
        
        // Load meeting types
        $meetingTypeRecords = MeetingTypes::find()
            ->select('type')
            ->where(['meeting_id' => $this->id])
            ->column();
        $this->meeting_types = $meetingTypeRecords ?: [];
        
        // Load participants
        $participantRecords = MeetingParticipants::find()
            ->select('user_id')
            ->where(['meeting_id' => $this->id])
            ->column();
        $this->participant_ids = $participantRecords ?: [];
    }

    /**
     * Save meeting types and participants after saving main record
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        
        // Save meeting types
        if (!empty($this->meeting_types) && is_array($this->meeting_types)) {
            // Delete existing types
            MeetingTypes::deleteAll(['meeting_id' => $this->id]);
            
            // Insert new types
            foreach ($this->meeting_types as $type) {
                $meetingType = new MeetingTypes();
                $meetingType->meeting_id = $this->id;
                $meetingType->type = $type;
                $meetingType->save(false);
            }
            
            // Set primary meeting_type to first type for backward compatibility
            if (!$this->meeting_type && count($this->meeting_types) > 0) {
                $this->updateAttributes(['meeting_type' => $this->meeting_types[0]]);
            }
        }
        
        // Save participants
        if (!empty($this->participant_ids) && is_array($this->participant_ids)) {
            // Delete existing participants
            MeetingParticipants::deleteAll(['meeting_id' => $this->id]);
            
            // Insert new participants
            foreach ($this->participant_ids as $userId) {
                $participant = new MeetingParticipants();
                $participant->meeting_id = $this->id;
                $participant->user_id = $userId;
                $participant->status = 'invited';
                $participant->save(false);
            }
        }
    }

    // =====================================================
    // ACCESS CONTROL METHODS (Enhanced for Multiple Types)
    // =====================================================

    /**
     * Check if a user can access this meeting
     */
    public function canUserAccess($userId)
    {
        $user = Users::findOne($userId);
        if (!$user) {
            return false;
        }

        // 1. Admins and secretaries can access ALL meetings
        if ($this->isUserAdminOrSecretary($user)) {
            return true;
        }

        // 2. Meeting creator can always access
        if ($this->created_by == $userId) {
            return true;
        }

        // 3. User is explicitly added as participant
        if ($this->isUserParticipant($userId)) {
            return true;
        }

        // 4. Check access for each meeting type
        $meetingTypes = $this->getMeetingTypesList();
        
        foreach ($meetingTypes as $type) {
            switch ($type) {
                case 'committee':
                    if ($this->isUserInCommittee($userId, $this->committee_id)) {
                        return true;
                    }
                    break;
                    
                case 'department':
                    if ($this->isUserInDepartment($userId, $this->department_id)) {
                        return true;
                    }
                    break;
                    
                case 'board':
                    if ($this->isUserBoardMember($userId)) {
                        return true;
                    }
                    break;
                    
                case 'executive':
                    if ($this->isUserExecutive($userId)) {
                        return true;
                    }
                    break;
                    
                case 'shareholder':
                    if ($this->isUserShareholder($userId)) {
                        return true;
                    }
                    break;
                    
                case 'general':
                    if ($user->company_id == $this->company_id) {
                        return true;
                    }
                    break;
            }
        }
        
        return false;
    }

    /**
     * Get list of meeting types for this meeting
     */
    public function getMeetingTypesList()
    {
        if (!empty($this->meeting_types) && is_array($this->meeting_types)) {
            return $this->meeting_types;
        }
        
        $types = MeetingTypes::find()
            ->select('type')
            ->where(['meeting_id' => $this->id])
            ->column();
            
        return $types ?: ($this->meeting_type ? [$this->meeting_type] : []);
    }

    /**
     * Check if user is admin or secretary
     */
    private function isUserAdminOrSecretary($user)
    {
        if (isset($user->is_admin) && $user->is_admin) {
            return true;
        }
        
        if (isset($user->role) && in_array($user->role, ['admin', 'secretary', 'super_admin'])) {
            return true;
        }
        
        if (isset($user->user_type) && in_array($user->user_type, ['admin', 'secretary', 'super_admin'])) {
            return true;
        }
        
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }
        
        return false;
    }

    /**
     * Check if user is explicitly added as meeting participant
     */
    private function isUserParticipant($userId)
    {
        return MeetingParticipants::find()
            ->where(['meeting_id' => $this->id, 'user_id' => $userId])
            ->exists();
    }

    /**
     * Check if user is member of specific committee
     */
    private function isUserInCommittee($userId, $committeeId)
    {
        if (empty($committeeId)) {
            return false;
        }
        
        return (new \yii\db\Query())
            ->from('committee_members')
            ->where(['committee_id' => $committeeId, 'user_id' => $userId])
            ->exists();
    }

    /**
     * Check if user is in specific department
     */
    private function isUserInDepartment($userId, $departmentId)
    {
        if (empty($departmentId)) {
            return false;
        }
        
        $user = Users::findOne($userId);
        
        if (isset($user->department_id) && $user->department_id == $departmentId) {
            return true;
        }
        
        return (new \yii\db\Query())
            ->from('department_members')
            ->where(['department_id' => $departmentId, 'user_id' => $userId])
            ->exists();
    }

    /**
     * Check if user is a board member
     */
    private function isUserBoardMember($userId)
    {
        $user = Users::findOne($userId);
        
        if (isset($user->user_type) && $user->user_type == 'board_member') {
            return true;
        }
        
        return (new \yii\db\Query())
            ->from('committee_members cm')
            ->innerJoin('committees c', 'c.id = cm.committee_id')
            ->where(['cm.user_id' => $userId])
            ->andWhere(['c.committee_type' => 'board'])
            ->exists();
    }

    /**
     * Check if user is executive
     */
    private function isUserExecutive($userId)
    {
        $user = Users::findOne($userId);
        
        if (isset($user->user_type) && in_array($user->user_type, ['executive', 'board_member'])) {
            return true;
        }
        
        if (isset($user->is_executive) && $user->is_executive) {
            return true;
        }
        
        return false;
    }

    /**
     * Check if user is shareholder
     */
    private function isUserShareholder($userId)
    {
        $user = Users::findOne($userId);
        
        if (isset($user->user_type) && in_array($user->user_type, ['shareholder', 'board_member'])) {
            return true;
        }
        
        if (isset($user->is_shareholder) && $user->is_shareholder) {
            return true;
        }
        
        return false;
    }

    /**
     * Get all users who should have access to this meeting
     * Enhanced for multiple meeting types
     */
    public function getEligibleUsers()
    {
        $userIds = [];
        $meetingTypes = $this->getMeetingTypesList();

        // 1. Get all explicitly added participants
        $participantIds = MeetingParticipants::find()
            ->select('user_id')
            ->where(['meeting_id' => $this->id])
            ->column();
        $userIds = array_merge($userIds, $participantIds);

        // 2. Get users based on each meeting type
        foreach ($meetingTypes as $type) {
            switch ($type) {
                case 'committee':
                    if ($this->committee_id) {
                        $committeeUserIds = (new \yii\db\Query())
                            ->select('user_id')
                            ->from('committee_members')
                            ->where(['committee_id' => $this->committee_id])
                            ->column();
                        $userIds = array_merge($userIds, $committeeUserIds);
                    }
                    break;
                    
                case 'department':
                    if ($this->department_id) {
                        $deptUserIds = Users::find()
                            ->select('id')
                            ->where(['department_id' => $this->department_id])
                            ->column();
                        $userIds = array_merge($userIds, $deptUserIds);
                    }
                    break;
                    
                case 'board':
                    $boardUserIds = Users::find()
                        ->select('id')
                        ->where(['user_type' => 'board_member'])
                        ->column();
                    $userIds = array_merge($userIds, $boardUserIds);
                    break;
                    
                case 'executive':
                    $execUserIds = Users::find()
                        ->select('id')
                        ->where(['user_type' => ['executive', 'board_member']])
                        ->column();
                    $userIds = array_merge($userIds, $execUserIds);
                    break;
                    
                case 'shareholder':
                    $shareholderIds = Users::find()
                        ->select('id')
                        ->where(['user_type' => ['shareholder', 'board_member']])
                        ->column();
                    $userIds = array_merge($userIds, $shareholderIds);
                    break;
                    
                case 'general':
                    $allUserIds = Users::find()
                        ->select('id')
                        ->where(['company_id' => $this->company_id, 'status' => 1])
                        ->column();
                    $userIds = array_merge($userIds, $allUserIds);
                    break;
            }
        }

        // 3. Always include admins and secretaries
        $adminIds = Users::find()
            ->select('id')
            ->where(['company_id' => $this->company_id])
            ->andWhere(['or',
                ['is_admin' => 1],
                ['user_type' => ['admin', 'secretary']]
            ])
            ->column();
        $userIds = array_merge($userIds, $adminIds);

        // 4. Include meeting creator
        if ($this->created_by) {
            $userIds[] = $this->created_by;
        }

        // Remove duplicates and return User models
        $userIds = array_unique($userIds);
        
        return Users::find()
            ->where(['id' => $userIds, 'status' => 1])
            ->andWhere(['IS NOT', 'email', null])
            ->all();
    }

    /**
     * Get query for meetings accessible by user
     */
    public static function getUserAccessibleQuery($userId, $companyId = null)
    {
        $user = Users::findOne($userId);
        if (!$user) {
            return self::find()->where('1=0');
        }

        $query = self::find();
        
        if ($companyId) {
            $query->where(['company_id' => $companyId]);
        }

        if (self::isUserAdminOrSecretaryStatic($user)) {
            return $query;
        }

        $orConditions = ['or'];
        $orConditions[] = ['created_by' => $userId];

        $participantMeetingIds = MeetingParticipants::find()
            ->select('meeting_id')
            ->where(['user_id' => $userId])
            ->column();
        if (!empty($participantMeetingIds)) {
            $orConditions[] = ['id' => $participantMeetingIds];
        }

        // Check meeting_types table for access
        $meetingTypeIds = MeetingTypes::find()
            ->select('meeting_id')
            ->distinct()
            ->where(['type' => 'general'])
            ->column();
        if (!empty($meetingTypeIds)) {
            $orConditions[] = ['id' => $meetingTypeIds];
        }

        // Committee meetings
        $userCommitteeIds = (new \yii\db\Query())
            ->select('committee_id')
            ->from('committee_members')
            ->where(['user_id' => $userId])
            ->column();
        if (!empty($userCommitteeIds)) {
            $committeeMeetingIds = MeetingTypes::find()
                ->select('mt.meeting_id')
                ->from(['mt' => 'meeting_types'])
                ->innerJoin(['m' => 'meetings'], 'm.id = mt.meeting_id')
                ->where(['mt.type' => 'committee', 'm.committee_id' => $userCommitteeIds])
                ->column();
            if (!empty($committeeMeetingIds)) {
                $orConditions[] = ['id' => $committeeMeetingIds];
            }
        }

        // Department meetings
        if (isset($user->department_id) && $user->department_id) {
            $deptMeetingIds = MeetingTypes::find()
                ->select('mt.meeting_id')
                ->from(['mt' => 'meeting_types'])
                ->innerJoin(['m' => 'meetings'], 'm.id = mt.meeting_id')
                ->where(['mt.type' => 'department', 'm.department_id' => $user->department_id])
                ->column();
            if (!empty($deptMeetingIds)) {
                $orConditions[] = ['id' => $deptMeetingIds];
            }
        }

        // Board meetings
        if (isset($user->user_type) && $user->user_type == 'board_member') {
            $boardMeetingIds = MeetingTypes::find()
                ->select('meeting_id')
                ->where(['type' => 'board'])
                ->column();
            if (!empty($boardMeetingIds)) {
                $orConditions[] = ['id' => $boardMeetingIds];
            }
        }

        return $query->andWhere($orConditions);
    }

    /**
     * Static version of admin check
     */
    private static function isUserAdminOrSecretaryStatic($user)
    {
        if (isset($user->is_admin) && $user->is_admin) {
            return true;
        }
        if (isset($user->role) && in_array($user->role, ['admin', 'secretary', 'super_admin'])) {
            return true;
        }
        if (isset($user->user_type) && in_array($user->user_type, ['admin', 'secretary', 'super_admin'])) {
            return true;
        }
        if (method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin()) {
            return true;
        }
        return false;
    }

    // =====================================================
    // EXISTING RELATIONSHIPS
    // =====================================================

    public function getActionItems()
    {
        return $this->hasMany(ActionItems::class, ['meeting_id' => 'id']);
    }

    public function getAgendaItems()
    {
        return $this->hasMany(AgendaItems::class, ['meeting_id' => 'id']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    public function getCommittee()
    {
        return $this->hasOne(Committee::class, ['id' => 'committee_id']);
    }

    public function getDepartment()
    {
        return $this->hasOne(Department::class, ['id' => 'department_id']);
    }

    public function getParticipants()
    {
        return $this->hasMany(MeetingParticipants::class, ['meeting_id' => 'id']);
    }

    public function getMeetingParticipants()
    {
        return $this->hasMany(MeetingParticipants::class, ['meeting_id' => 'id']);
    }

    public function getMinutes()
    {
        return $this->hasOne(Minutes::class, ['meeting_id' => 'id']);
    }

    public function getResolutions()
    {
        return $this->hasMany(Resolutions::class, ['meeting_id' => 'id']);
    }

    public function getUsers()
    {
        return $this->hasMany(Users::class, ['id' => 'user_id'])->viaTable('meeting_participants', ['meeting_id' => 'id']);
    }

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
     * Generate meeting number based on meeting types and date
     */
    private function generateMeetingNumber()
    {
        // Use first meeting type or default to 'MT'
        $primaryType = is_array($this->meeting_types) && !empty($this->meeting_types) 
            ? $this->meeting_types[0] 
            : ($this->meeting_type ?: 'general');
            
        $prefix = match($primaryType) {
            'board' => 'BD',
            'executive' => 'EX',
            'shareholder' => 'SH',
            'general' => 'GN',
            'committee' => 'CM',
            'department' => 'DP',
            default => 'MT',
        };

        $year = date('Y');
        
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