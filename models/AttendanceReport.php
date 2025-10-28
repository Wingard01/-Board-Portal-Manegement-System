<?php
namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ArrayDataProvider;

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
            [['start_date', 'end_date'], 'required'],
            [['start_date', 'end_date'], 'date', 'format' => 'php:Y-m-d'],
            [['company_id', 'department_id', 'employee_id'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'department_id' => 'Department',
            'employee_id' => 'Employee',
        ];
    }

    public function generateReport()
    {
        // Get employees data
        $employees = $this->getSampleEmployees();
        
        // Generate attendance data
        $reportData = $this->generateAttendanceData($employees);

        // Filter data based on form inputs
        $filteredData = $this->filterData($reportData);

        return new ArrayDataProvider([
            'allModels' => $filteredData,
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);
    }

    private function getSampleEmployees()
    {
        // Sample employees data
        return [
            ['id' => 1, 'name' => 'John Doe', 'department' => 'IT', 'position' => 'Developer'],
            ['id' => 2, 'name' => 'Jane Smith', 'department' => 'HR', 'position' => 'Manager'],
            ['id' => 3, 'name' => 'Mike Johnson', 'department' => 'Finance', 'position' => 'Accountant'],
            ['id' => 4, 'name' => 'Sarah Wilson', 'department' => 'Operations', 'position' => 'Coordinator'],
            ['id' => 5, 'name' => 'David Brown', 'department' => 'IT', 'position' => 'Admin'],
            ['id' => 6, 'name' => 'Emily Davis', 'department' => 'HR', 'position' => 'Specialist'],
        ];
    }

    private function generateAttendanceData($employees)
    {
        $attendanceData = [];
        
        foreach ($employees as $employee) {
            $totalDays = 20;
            $presentDays = rand(15, 20);
            $absentDays = $totalDays - $presentDays;
            $lateDays = rand(0, 5);
            $attendanceRate = round(($presentDays / $totalDays) * 100, 1);

            $attendanceData[] = [
                'employee_id' => $employee['id'],
                'employee_name' => $employee['name'],
                'department' => $employee['department'],
                'position' => $employee['position'],
                'total_days' => $totalDays,
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'late_days' => $lateDays,
                'attendance_rate' => $attendanceRate
            ];
        }

        return $attendanceData;
    }

    private function filterData($data)
    {
        $filtered = $data;

        // Filter by department
        if ($this->department_id) {
            $departments = self::getDepartmentsList();
            $deptName = $departments[$this->department_id] ?? null;
            if ($deptName) {
                $filtered = array_filter($filtered, function($item) use ($deptName) {
                    return $item['department'] === $deptName;
                });
            }
        }

        // Filter by employee
        if ($this->employee_id) {
            $filtered = array_filter($filtered, function($item) {
                return $item['employee_id'] == $this->employee_id;
            });
        }

        return array_values($filtered);
    }

    public static function getDepartmentsList()
    {
        return [
            1 => 'IT',
            2 => 'HR', 
            3 => 'Finance',
            4 => 'Operations'
        ];
    }

    public static function getEmployeesList($companyId = null)
    {
        // In a real application, you would filter by company_id
        $employees = [
            ['id' => 1, 'name' => 'John Doe', 'department' => 'IT'],
            ['id' => 2, 'name' => 'Jane Smith', 'department' => 'HR'],
            ['id' => 3, 'name' => 'Mike Johnson', 'department' => 'Finance'],
            ['id' => 4, 'name' => 'Sarah Wilson', 'department' => 'Operations'],
            ['id' => 5, 'name' => 'David Brown', 'department' => 'IT'],
            ['id' => 6, 'name' => 'Emily Davis', 'department' => 'HR'],
        ];

        $list = [];
        foreach ($employees as $employee) {
            $list[$employee['id']] = $employee['name'] . ' (' . $employee['department'] . ')';
        }
        
        return $list;
    }
}