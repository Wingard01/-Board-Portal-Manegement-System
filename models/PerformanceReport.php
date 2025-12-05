<?php
// models/PerformanceReport.php
namespace app\models;

use Yii;
use yii\base\Model;

class PerformanceReport extends Model
{
    public $company_id;
    public $year;
    public $quarter;
    public $department_id;
    public $employee_id;
    public $kpi_category;
    public $rating_min;
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['company_id'], 'required'],
            [['company_id', 'department_id', 'employee_id'], 'integer'],
            [['year'], 'integer', 'min' => 2000, 'max' => date('Y')],
            [['quarter', 'kpi_category', 'rating_min'], 'string'],
            
            // Default values
            [['year'], 'default', 'value' => date('Y')],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'company_id' => 'Company',
            'year' => 'Year',
            'quarter' => 'Quarter',
            'department_id' => 'Department',
            'employee_id' => 'Employee',
            'kpi_category' => 'KPI Category',
            'rating_min' => 'Minimum Rating',
        ];
    }

    /**
     * Generate performance report with dummy data
     */
    public function generateReport()
    {
        if (!$this->validate()) {
            return null;
        }
        
        // Create dummy data for testing
        $dummyData = [];
        $users = \app\models\Users::find()->where(['company_id' => $this->company_id])->all();
        
        $kpiCategories = [
            'productivity' => 'Productivity',
            'quality' => 'Quality',
            'efficiency' => 'Efficiency',
            'customer_service' => 'Customer Service',
            'teamwork' => 'Teamwork',
            'innovation' => 'Innovation'
        ];
        
        $quarters = [
            '1' => 'Q1 (Jan-Mar)',
            '2' => 'Q2 (Apr-Jun)',
            '3' => 'Q3 (Jul-Sep)',
            '4' => 'Q4 (Oct-Dec)'
        ];
        
        foreach ($users as $user) {
            $score = rand(60, 100);
            $kpiAchievement = rand(70, 110);
            
            $dummyData[] = [
                'employee_id' => $user->id,
                'employee_name' => $user->getFullName(),
                'department' => 'Department ' . rand(1, 5),
                'position' => ['Manager', 'Supervisor', 'Analyst', 'Specialist'][rand(0, 3)],
                'score' => $score,
                'kpi_achievement' => $kpiAchievement,
                'review_period' => ($this->quarter ? $quarters[$this->quarter] : 'Year ' . $this->year),
                'reviewer' => 'Reviewer ' . rand(1, 3),
                'kpi_category' => $this->kpi_category ? $kpiCategories[$this->kpi_category] : 'Mixed',
                'comments' => 'Good performance with room for improvement in certain areas.',
            ];
        }
        
        // Apply filters
        if ($this->employee_id) {
            $dummyData = array_filter($dummyData, function($item) {
                return $item['employee_id'] == $this->employee_id;
            });
        }
        
        if ($this->rating_min) {
            $minRating = (int)$this->rating_min;
            $dummyData = array_filter($dummyData, function($item) use ($minRating) {
                $rating = round($item['score'] / 20); // Convert score to 1-5 rating
                return $rating >= $minRating;
            });
        }
        
        if ($this->kpi_category) {
            $dummyData = array_filter($dummyData, function($item) {
                return $item['kpi_category'] == $this->kpi_category;
            });
        }
        
        return new \yii\data\ArrayDataProvider([
            'allModels' => $dummyData,
            'sort' => [
                'attributes' => ['employee_name', 'score', 'department', 'kpi_achievement'],
                'defaultOrder' => ['score' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
    }

    /**
     * Get KPI category options
     */
    public static function getKpiCategoryOptions()
    {
        return [
            'productivity' => 'Productivity',
            'quality' => 'Quality',
            'efficiency' => 'Efficiency',
            'customer_service' => 'Customer Service',
            'teamwork' => 'Teamwork',
            'innovation' => 'Innovation'
        ];
    }

    /**
     * Get quarter options
     */
    public static function getQuarterOptions()
    {
        return [
            '' => 'All Quarters',
            '1' => 'Q1 (Jan-Mar)',
            '2' => 'Q2 (Apr-Jun)',
            '3' => 'Q3 (Jul-Sep)',
            '4' => 'Q4 (Oct-Dec)'
        ];
    }

    /**
     * Get rating options
     */
    public static function getRatingOptions()
    {
        return [
            '' => 'Any Rating',
            '1' => '1 Star & Above',
            '2' => '2 Stars & Above',
            '3' => '3 Stars & Above',
            '4' => '4 Stars & Above',
            '5' => '5 Stars Only'
        ];
    }
}