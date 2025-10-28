<?php
namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ArrayDataProvider;

class AttendanceReport extends Model
{
    public $start_date;
    public $end_date;
    public $department_id;
    public $employee_id;
    public $company_id;

    public function rules()
    {
        return [
            [['start_date', 'end_date'], 'required'],
            [['department_id', 'employee_id', 'company_id'], 'integer'],
            [['start_date', 'end_date'], 'date', 'format' => 'php:Y-m-d'],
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
     * Get employees list for dropdown
     */
    public static function getEmployeesList($companyId = null)
    {
        $query = Employee::find();
        
        if ($companyId) {
            $query->andWhere(['company_id' => $companyId]);
        }
        
        $employees = $query->orderBy(['firstname' => SORT_ASC, 'lastname' => SORT_ASC])->all();
        
        $list = [];
        foreach ($employees as $employee) {
            $list[$employee->id] = $employee->firstname . ' ' . $employee->lastname . ' (' . $employee->department . ')';
        }
        
        return $list;
    }

    /**
     * Get departments list for dropdown
     */
    public static function getDepartmentsList()
    {
        // If you have a Departments model, use it:
        // return Departments::find()->select(['name', 'id'])->indexBy('id')->column();
        
        // Otherwise, get unique departments from employees
        $departments = Employee::find()
            ->select('department')
            ->distinct()
            ->where(['IS NOT', 'department', null])
            ->andWhere(['!=', 'department', ''])
            ->orderBy('department')
            ->column();
            
        $list = [];
        foreach ($departments as $department) {
            $list[$department] = $department;
        }
        
        return $list;
    }

    /**
     * Generate attendance report data
     */
    public function generateReport()
    {
        $query = Employee::find();
        
        // Apply filters
        if ($this->company_id) {
            $query->andWhere(['company_id' => $this->company_id]);
        }
        
        if ($this->department_id) {
            $query->andWhere(['department' => $this->department_id]);
        }
        
        if ($this->employee_id) {
            $query->andWhere(['id' => $this->employee_id]);
        }
        
        $employees = $query->all();
        $reportData = [];
        
        foreach ($employees as $employee) {
            $attendanceData = $this->getEmployeeAttendanceData($employee);
            $reportData[] = $attendanceData;
        }
        
        return $reportData;
    }

    /**
     * Get attendance data for a specific employee
     */
    private function getEmployeeAttendanceData($employee)
    {
        // Calculate date range
        $startDate = $this->start_date;
        $endDate = $this->end_date;
        
        // Get total working days (excluding weekends)
        $totalDays = $this->getWorkingDays($startDate, $endDate);
        
        // In a real scenario, you would fetch this from your attendance table
        // For now, I'll simulate some data
        $presentDays = rand(floor($totalDays * 0.7), $totalDays); // 70-100% attendance
        $absentDays = $totalDays - $presentDays;
        $lateDays = rand(0, floor($presentDays * 0.3)); // 0-30% of present days
        
        $attendanceRate = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
        
        return [
            'employee_id' => $employee->id,
            'employee_name' => $employee->firstname . ' ' . $employee->lastname,
            'department' => $employee->department,
            'total_days' => $totalDays,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'late_days' => $lateDays,
            'attendance_rate' => $attendanceRate,
        ];
    }

    /**
     * Calculate working days between two dates (excluding weekends)
     */
    private function getWorkingDays($startDate, $endDate)
    {
        $start = new \DateTime($startDate);
        $end = new \DateTime($endDate);
        $end->modify('+1 day'); // Include end date
        
        $interval = new \DateInterval('P1D');
        $dateRange = new \DatePeriod($start, $interval, $end);
        
        $workingDays = 0;
        foreach ($dateRange as $date) {
            // Check if it's a weekend (Saturday = 6, Sunday = 7)
            if ($date->format('N') < 6) {
                $workingDays++;
            }
        }
        
        return $workingDays;
    }

    /**
     * Get data provider for GridView
     */
    public function getDataProvider()
    {
        $data = $this->generateReport();
        
        return new ArrayDataProvider([
            'allModels' => $data,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'attributes' => ['employee_name', 'department', 'attendance_rate'],
            ],
        ]);
    }
}