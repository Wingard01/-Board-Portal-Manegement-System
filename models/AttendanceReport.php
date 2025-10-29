<?php
// models/AttendanceReport.php
namespace app\models;

use Yii;
use yii\base\Model;
use yii\db\Query;

class AttendanceReport extends Model
{
    public $company_id;
    public $start_date;
    public $end_date;
    public $department_id;
    public $employee_id;

    public function rules()
    {
        return [
            [['company_id'], 'required'],
            [['department_id', 'employee_id'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'department_id' => 'Department',
            'employee_id' => 'Employee',
            'company_id' => 'Company',
        ];
    }

    /**
     * Generate attendance report data
     */
    public function generateReport()
    {
        $query = new Query();
        
        // Base query - get all users in the company (assuming all are active if no status field)
        $query->select([
            'u.id as user_id',
            'u.username as employee_name',
            'u.username',
            'd.name as department',
            'd.id as department_id',
            'COUNT(DISTINCT ma.meeting_id) as total_meetings',
            'SUM(CASE WHEN ma.id IS NOT NULL THEN 1 ELSE 0 END) as attended_meetings',
            'SUM(CASE WHEN ma.id IS NULL THEN 1 ELSE 0 END) as missed_meetings',
        ])
        ->from(['u' => Users::tableName()])
        ->leftJoin(['d' => Departments::tableName()], 'u.department_id = d.id')
        ->leftJoin(['mp' => MeetingParticipants::tableName()], 'mp.user_id = u.id')
        ->leftJoin(['m' => Meetings::tableName()], 'm.id = mp.meeting_id')
        ->leftJoin(['ma' => MeetingAttendance::tableName()], 
            'ma.meeting_id = m.id AND ma.user_id = u.id AND ma.attended = true'
        )
        ->where(['u.company_id' => $this->company_id])
        // Remove the status filter since it doesn't exist in your Users model
        ->groupBy(['u.id', 'u.username', 'u.username', 'd.name', 'd.id']);

        // Apply date filters
        if (!empty($this->start_date)) {
            $query->andWhere(['>=', 'm.meeting_date', $this->start_date]);
        }
        if (!empty($this->end_date)) {
            $query->andWhere(['<=', 'm.meeting_date', $this->end_date]);
        }

        // Apply department filter
        if (!empty($this->department_id)) {
            $query->andWhere(['u.department_id' => $this->department_id]);
        }

        // Apply employee filter
        if (!empty($this->employee_id)) {
            $query->andWhere(['u.id' => $this->employee_id]);
        }

        $data = $query->all();

        // Process the data to calculate rates
        return array_map(function($item) {
            $totalMeetings = (int)$item['total_meetings'];
            $attendedMeetings = (int)$item['attended_meetings'];
            
            $attendanceRate = $totalMeetings > 0 ? round(($attendedMeetings / $totalMeetings) * 100, 2) : 0;
            
            return [
                'employee_name' => $item['username'] ?? $item['employee_name'],
                'department' => $item['department'] ?? 'No Department',
                'total_meetings' => $totalMeetings,
                'attended_meetings' => $attendedMeetings,
                'missed_meetings' => $totalMeetings - $attendedMeetings,
                'attendance_rate' => $attendanceRate,
            ];
        }, $data);
    }

    /**
     * Get employees list for dropdown
     */
    public static function getEmployeesList($companyId = null)
    {
        $query = Users::find()
            ->select(['id', 'username', 'username']);

        if ($companyId) {
            $query->where(['company_id' => $companyId]);
        }

        $employees = $query->all();
        
        $list = [];
        foreach ($employees as $employee) {
            $displayName = $employee->username ?? $employee->username;
            $list[$employee->id] = $displayName;
        }
        
        return $list;
    }

    /**
     * Get departments list for dropdown
     */
    public static function getDepartmentsList($companyId = null)
    {
        $query = Departments::find()->select(['id', 'name']);

        if ($companyId) {
            $query->where(['company_id' => $companyId]);
        }

        $departments = $query->all();
        
        $list = [];
        foreach ($departments as $department) {
            $list[$department->id] = $department->name;
        }
        
        return $list;
    }
}