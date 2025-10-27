<?php
namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ArrayDataProvider;

class ResolutionsReport extends Model
{
    public $company_id;
    public $start_date;
    public $end_date;
    public $resolution_type;
    public $status;

    public function rules()
    {
        return [
            [['start_date', 'end_date'], 'required'],
            [['start_date', 'end_date'], 'date', 'format' => 'php:Y-m-d'],
            [['company_id'], 'integer'],
            [['resolution_type', 'status'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'resolution_type' => 'Resolution Type',
            'status' => 'Status',
        ];
    }

    public function formName()
    {
        return 'ResolutionsReport';
    }

    public function generateReport()
    {
        $sampleData = [
            [
                'resolution_number' => 'RES-2024-001',
                'title' => 'Annual Budget Approval',
                'type' => 'board',
                'status' => 'approved',
                'created_date' => '2024-01-15',
                'approved_date' => '2024-01-20',
                'proposed_by' => 'John Doe',
                'days_to_approve' => 5
            ],
            [
                'resolution_number' => 'RES-2024-002',
                'title' => 'New Hiring Policy',
                'type' => 'shareholder',
                'status' => 'pending',
                'created_date' => '2024-01-18',
                'approved_date' => null,
                'proposed_by' => 'Jane Smith',
                'days_to_approve' => null
            ]
        ];

        $summary = [
            'total_resolutions' => 2,
            'approved_resolutions' => 1,
            'pending_resolutions' => 1,
            'rejected_resolutions' => 0,
            'average_approval_time' => 5
        ];

        return [
            'dataProvider' => new ArrayDataProvider([
                'allModels' => $sampleData,
                'pagination' => ['pageSize' => 10],
            ]),
            'summary' => $summary
        ];
    }
}
