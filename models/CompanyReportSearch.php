<?php
namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class CompanyReportSearch extends CompanyReport
{
    public function rules()
    {
        return [
            [['title', 'report_type', 'source_type', 'status'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

   
/**
 * Search method for GridView
 */
public function search($params, $companyId = null)
{
    $query = self::find();

    // Join with company table if needed
    $query->joinWith(['company', 'uploader']);

    // Apply company filter
    if ($companyId) {
        $query->andWhere(['company_reports.company_id' => $companyId]);
    }

    $dataProvider = new \yii\data\ActiveDataProvider([
        'query' => $query,
        'sort' => [
            'defaultOrder' => ['upload_date' => SORT_DESC],
            'attributes' => [
                'id',
                'title',
                'report_type',
                'source_type',
                'upload_date',
                'status',
                'uploader.username' => [
                    'asc' => ['uploader.username' => SORT_ASC],
                    'desc' => ['uploader.username' => SORT_DESC],
                ],
            ],
        ],
        'pagination' => ['pageSize' => 20],
    ]);

    // Load search params
    $this->load($params);

    if (!$this->validate()) {
        return $dataProvider;
    }

    // Apply filters on real attributes
    if (!empty($this->title)) {
        $query->andWhere(['ilike', 'title', $this->title]);
    }

    if (!empty($this->report_type)) {
        $query->andWhere(['report_type' => $this->report_type]);
    }

    if (!empty($this->source_type)) {
        $query->andWhere(['source_type' => $this->source_type]);
    }

    if (!empty($this->status)) {
        $query->andWhere(['status' => $this->status]);
    }

    if (!empty($this->upload_date)) {
        // Optional: filter by exact upload date
        $query->andWhere(['ilike', 'upload_date', $this->upload_date]);
    }

    // Filter by active status
    $query->andWhere(['is_active' => true]);

    return $dataProvider;
}


}
