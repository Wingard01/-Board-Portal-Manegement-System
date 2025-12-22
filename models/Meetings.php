<?php
namespace app\models;

use Yii;

/**
 * This is the model class for table "meetings".
 * Enhanced with Meeting-Based Access Control (Option 3)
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
            [['committee_id'], 'exist', 'skipOnError' => true, 'targetClass' => Committees::class, 'targetAttribute' => ['committee_id' => 'id']],
            [['department_id'], 'exist', 'skipOnError' => true, 'targetClass' => Departments::class, 'targetAttribute' => ['department_id' => 'id']],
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

    // =====================================================
    // ACCESS CONTROL METHODS (Option 3: Meeting-Based)
    // =====================================================

    /**
     * Check if a user can access this meeting
     * 
     * Access Logic:
     * 1. User is a meeting participant
     * 2. Committee meeting AND user is committee member
     * 3. Department meeting AND user is in that department
     * 4. User is admin/secretary (sees all)
     * 5. General meeting (everyone in company)
     * 6. Board meeting AND user is board member
     * 7. User created the meeting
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

        // 4. Meeting-type specific access
        switch ($this->meeting_type) {
            case 'committee':
                return $this->isUserInCommittee($userId, $this->committee_id);
                
            case 'department':
                return $this->isUserInDepartment($userId, $this->department_id);
                
            case 'board':
                return $this->isUserBoardMember($userId);
                
            case 'executive':
                return $this->isUserExecutive($userId);
                
            case 'shareholder':
                return $this->isUserShareholder($userId);
                
            case 'general':
                // General meetings: everyone in the company
                return $user->company_id == $this->company_id;
                
            default:
                return false;
        }
    }

    /**
     * Check if user is admin or secretary
     */
    private function isUserAdminOrSecretary($user)
    {
        // Adjust these checks based on YOUR users table structure
        // Option 1: If you have is_admin field
        if (isset($user->is_admin) && $user->is_admin) {
            return true;
        }
        
        // Option 2: If you have role field
        if (isset($user->role) && in_array($user->role, ['admin', 'secretary', 'super_admin'])) {
            return true;
        }
        
        // Option 3: If you have user_type field
        if (isset($user->user_type) && in_array($user->user_type, ['admin', 'secretary', 'super_admin'])) {
            return true;
        }
        
        // Option 4: Check via method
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
        
        // Assuming you have a committee_members table
        // Adjust table name based on your schema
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
        
        // Option 1: If users have department_id field
        if (isset($user->department_id) && $user->department_id == $departmentId) {
            return true;
        }
        
        // Option 2: If you have department_members table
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
        
        // Option 1: Check user type/role
        if (isset($user->user_type) && $user->user_type == 'board_member') {
            return true;
        }
        
        // Option 2: Check if user is in any board committee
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
        
        // Adjust based on your structure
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
        
        // Adjust based on your structure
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
     * Used for sending notifications to eligible users
     */
    public function getEligibleUsers()
    {
        $userIds = [];

        // 1. Get all participants
        $participantIds = MeetingParticipants::find()
            ->select('user_id')
            ->where(['meeting_id' => $this->id])
            ->column();
        $userIds = array_merge($userIds, $participantIds);

        // 2. Get users based on meeting type
        switch ($this->meeting_type) {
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
                    // Option 1: users.department_id
                    $deptUserIds = Users::find()
                        ->select('id')
                        ->where(['department_id' => $this->department_id])
                        ->column();
                    
                    // Option 2: department_members table (uncomment if you use this)
                    // $deptUserIds = (new \yii\db\Query())
                    //     ->select('user_id')
                    //     ->from('department_members')
                    //     ->where(['department_id' => $this->department_id])
                    //     ->column();
                    
                    $userIds = array_merge($userIds, $deptUserIds);
                }
                break;
                
            case 'board':
                // Get all board members
                $boardUserIds = Users::find()
                    ->select('id')
                    ->where(['user_type' => 'board_member']) // Adjust field name
                    ->column();
                $userIds = array_merge($userIds, $boardUserIds);
                break;
                
            case 'executive':
                // Get all executives
                $execUserIds = Users::find()
                    ->select('id')
                    ->where(['user_type' => ['executive', 'board_member']]) // Adjust field name
                    ->column();
                $userIds = array_merge($userIds, $execUserIds);
                break;
                
            case 'shareholder':
                // Get all shareholders
                $shareholderIds = Users::find()
                    ->select('id')
                    ->where(['user_type' => ['shareholder', 'board_member']]) // Adjust field name
                    ->column();
                $userIds = array_merge($userIds, $shareholderIds);
                break;
                
            case 'general':
                // Get all users in company
                $allUserIds = Users::find()
                    ->select('id')
                    ->where(['company_id' => $this->company_id, 'status' => 1])
                    ->column();
                $userIds = array_merge($userIds, $allUserIds);
                break;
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
     * Use this in index action to filter meetings
     */
    public static function getUserAccessibleQuery($userId, $companyId = null)
    {
        $user = Users::findOne($userId);
        if (!$user) {
            return self::find()->where('1=0'); // Return empty query
        }

        $query = self::find();
        
        if ($companyId) {
            $query->where(['company_id' => $companyId]);
        }

        // Admins see all meetings
        if (self::isUserAdminOrSecretaryStatic($user)) {
            return $query;
        }

        // Build OR conditions for access
        $orConditions = ['or'];

        // 1. Meetings user created
        $orConditions[] = ['created_by' => $userId];

        // 2. Meetings user is participant of
        $participantMeetingIds = MeetingParticipants::find()
            ->select('meeting_id')
            ->where(['user_id' => $userId])
            ->column();
        if (!empty($participantMeetingIds)) {
            $orConditions[] = ['id' => $participantMeetingIds];
        }

        // 3. Committee meetings user is member of
        $userCommitteeIds = (new \yii\db\Query())
            ->select('committee_id')
            ->from('committee_members')
            ->where(['user_id' => $userId])
            ->column();
        if (!empty($userCommitteeIds)) {
            $orConditions[] = [
                'and',
                ['meeting_type' => 'committee'],
                ['committee_id' => $userCommitteeIds]
            ];
        }

        // 4. Department meetings user is member of
        if (isset($user->department_id) && $user->department_id) {
            $orConditions[] = [
                'and',
                ['meeting_type' => 'department'],
                ['department_id' => $user->department_id]
            ];
        }

        // 5. Board meetings (if user is board member)
        if (isset($user->user_type) && $user->user_type == 'board_member') {
            $orConditions[] = ['meeting_type' => 'board'];
        }

        // 6. Executive meetings (if user is executive or board member)
        if (isset($user->user_type) && in_array($user->user_type, ['executive', 'board_member'])) {
            $orConditions[] = ['meeting_type' => 'executive'];
        }

        // 7. Shareholder meetings (if user is shareholder or board member)
        if (isset($user->user_type) && in_array($user->user_type, ['shareholder', 'board_member'])) {
            $orConditions[] = ['meeting_type' => 'shareholder'];
        }

        // 8. General meetings (everyone)
        $orConditions[] = ['meeting_type' => 'general'];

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


