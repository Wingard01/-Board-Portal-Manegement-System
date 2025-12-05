<?php
// models/ResolutionsReport.php
namespace app\models;

use Yii;
use yii\base\Model;

class ResolutionsReport extends Model
{
    public $company_id;
    public $start_date;
    public $end_date;
    public $meeting_type;
    public $status;
    public $resolution_number; // Note: Your model doesn't have this field
    public $keyword;
    
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['company_id'], 'required'],
            [['company_id'], 'integer'],
            [['start_date', 'end_date'], 'date', 'format' => 'php:Y-m-d'],
            [['meeting_type', 'status', 'resolution_number', 'keyword'], 'string'],
            
            // Default values
            [['start_date'], 'default', 'value' => date('Y-m-01', strtotime('-1 month'))],
            [['end_date'], 'default', 'value' => date('Y-m-t')],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'company_id' => 'Company',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'meeting_type' => 'Meeting Type',
            'status' => 'Status',
            'resolution_number' => 'Resolution Number', // Not in your model
            'keyword' => 'Search Keyword',
        ];
    }

    /**
     * Get meeting type options
     */
    public static function getMeetingTypeOptions()
    {
        return [
            'board' => 'Board Meetings',
            'committee' => 'Committee Meetings',
            'agm' => 'AGM (Annual General Meeting)',
            'egm' => 'EGM (Extraordinary General Meeting)',
            'other' => 'Other Meetings'
        ];
    }

    /**
     * Get status options
     */
    public static function getStatusOptions()
    {
        return [
            'proposed' => 'Proposed',
            'approved' => 'Approved',
            'implemented' => 'Implemented',
            'rejected' => 'Rejected'
        ];
    }

    /**
     * Generate resolutions report based on your actual Resolutions model
     */
    public function generateReport()
    {
        if (!$this->validate()) {
            return null;
        }
        
        // Query the actual Resolutions model through Meetings
        $query = Resolutions::find()
            ->joinWith(['meeting'])
            ->where(['meetings.company_id' => $this->company_id])
            ->andFilterWhere(['>=', 'meetings.meeting_date', $this->start_date])
            ->andFilterWhere(['<=', 'meetings.meeting_date', $this->end_date])
            ->andFilterWhere(['resolutions.status' => $this->status]);
        
        // Note: Your Resolutions model doesn't have meeting_type, resolution_number
        // These are likely in the Meetings model
        
        // If you want to filter by meeting type, you need to join with Meetings
        if ($this->meeting_type) {
            $query->andFilterWhere(['meetings.meeting_type' => $this->meeting_type]);
        }
        
        // Keyword search
        if ($this->keyword) {
            $query->andFilterWhere(['or',
                ['ilike', 'resolutions.resolution_text', $this->keyword],
            ]);
        }
        
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
        
        // Calculate summary
        $resolutions = $query->all();
        $summary = [
            'total_resolutions' => count($resolutions),
            'proposed' => 0,
            'approved' => 0,
            'implemented' => 0,
            'rejected' => 0,
        ];
        
        foreach ($resolutions as $resolution) {
            if (isset($summary[$resolution->status])) {
                $summary[$resolution->status]++;
            }
        }
        
        return [
            'dataProvider' => $dataProvider,
            'summary' => $summary,
        ];
    }
    
    /**
     * Alternative: If you want to show dummy data for testing
     */
    public function generateDummyReport()
    {
        if (!$this->validate()) {
            return null;
        }
        
        // Create dummy data that matches your view expectations
        $dummyData = [];
        
        for ($i = 1; $i <= 50; $i++) {
            $statuses = ['proposed', 'approved', 'implemented', 'rejected'];
            $meetingTypes = ['board', 'committee', 'agm', 'egm', 'other'];
            
            $dummyData[] = [
                'id' => $i,
                'resolution_number' => 'RES-' . date('Y') . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'title' => 'Resolution about ' . ['Budget', 'Policy', 'Appointment', 'Investment'][$i % 4],
                'description' => 'This is a description of resolution ' . $i . ' for the meeting.',
                'meeting_type' => $meetingTypes[$i % 5],
                'meeting_date' => date('Y-m-d', strtotime('-' . ($i * 2) . ' days')),
                'status' => $statuses[$i % 4],
                'proposed_by' => 'Member ' . ($i % 10 + 1),
                'votes_for' => rand(5, 15),
                'votes_against' => rand(0, 5),
                'abstentions' => rand(0, 3),
                'implementation_date' => $i % 4 == 2 ? date('Y-m-d', strtotime('+' . rand(10, 30) . ' days')) : null,
            ];
        }
        
        // Filter dummy data based on search criteria
        $filteredData = array_filter($dummyData, function($item) {
            $matches = true;
            
            if ($this->meeting_type && $item['meeting_type'] != $this->meeting_type) {
                $matches = false;
            }
            
            if ($this->status && $item['status'] != $this->status) {
                $matches = false;
            }
            
            if ($this->start_date && $item['meeting_date'] < $this->start_date) {
                $matches = false;
            }
            
            if ($this->end_date && $item['meeting_date'] > $this->end_date) {
                $matches = false;
            }
            
            if ($this->keyword && 
                stripos($item['title'], $this->keyword) === false && 
                stripos($item['description'], $this->keyword) === false) {
                $matches = false;
            }
            
            return $matches;
        });
        
        // Calculate summary
        $summary = [
            'total_resolutions' => count($filteredData),
            'proposed' => count(array_filter($filteredData, fn($item) => $item['status'] == 'proposed')),
            'approved' => count(array_filter($filteredData, fn($item) => $item['status'] == 'approved')),
            'implemented' => count(array_filter($filteredData, fn($item) => $item['status'] == 'implemented')),
            'rejected' => count(array_filter($filteredData, fn($item) => $item['status'] == 'rejected')),
        ];
        
        $dataProvider = new \yii\data\ArrayDataProvider([
            'allModels' => $filteredData,
            'sort' => [
                'attributes' => ['meeting_date', 'resolution_number', 'status', 'meeting_type'],
                'defaultOrder' => ['meeting_date' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);
        
        return [
            'dataProvider' => $dataProvider,
            'summary' => $summary,
        ];
    }
}