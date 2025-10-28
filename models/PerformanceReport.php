<?php
namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ArrayDataProvider;

class PerformanceReport extends Model
{
    public $company_id;
    public $year;
    public $quarter;
    public $department_id;

    public function rules()
    {
        return [
            [['year'], 'required'],
            [['year', 'quarter', 'department_id'], 'integer'],
            [['year'], 'number', 'min' => 2020, 'max' => 2030],
        ];
    }

    public function attributeLabels()
    {
        return [
            'year' => 'Year',
            'quarter' => 'Quarter',
            'department_id' => 'Department',
        ];
    }

    public function formName()
    {
        return 'PerformanceReport';
    }

    public function generateReport()
    {
        $sampleData = [
            [
                'employee_name' => 'John Doe',
                'department' => 'IT',
                'total_tasks' => 15,
                'completed_tasks' => 14,
                'completion_rate' => 93.3,
                'avg_rating' => 4.5,
                'on_time_completion' => 85.7
            ],
            [
                'employee_name' => 'Jane Smith',
                'department' => 'HR',
                'total_tasks' => 12,
                'completed_tasks' => 11,
                'completion_rate' => 91.7,
                'avg_rating' => 4.2,
                'on_time_completion' => 90.9
            ]
        ];

        return new ArrayDataProvider([
            'allModels' => $sampleData,
            'pagination' => ['pageSize' => 10],
        ]);
    }
}
