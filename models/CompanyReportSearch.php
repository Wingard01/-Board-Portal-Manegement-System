<?php
namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class CompanyReportSearch extends CompanyReport
{
    public $companyName; // Add this property

    public function rules()
    {
        return [
            [['title', 'report_type', 'source_type', 'status', 'companyName'], 'safe'],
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
        $query = self::find()->alias('r');

        // Join with company and uploader relations
        $query->joinWith(['company c', 'uploader u']);

        // Optional filter by company_id (for company-specific reports)
        if ($companyId) {
            $query->andWhere(['r.company_id' => $companyId]);
        }

        $dataProvider = new ActiveDataProvider([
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
                    'companyName' => [
                        'asc' => ['c.name' => SORT_ASC],
                        'desc' => ['c.name' => SORT_DESC],
                    ],
                    'uploader.username' => [
                        'asc' => ['u.username' => SORT_ASC],
                        'desc' => ['u.username' => SORT_DESC],
                    ],
                ],
            ],
            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Filters
        if (!empty($this->title)) {
            $query->andWhere(['ilike', 'r.title', $this->title]);
        }

        if (!empty($this->report_type)) {
            $query->andWhere(['r.report_type' => $this->report_type]);
        }

        if (!empty($this->source_type)) {
            $query->andWhere(['r.source_type' => $this->source_type]);
        }

        if (!empty($this->status)) {
            $query->andWhere(['r.status' => $this->status]);
        }

        if (!empty($this->companyName)) {
            $query->andWhere(['ilike', 'c.name', $this->companyName]);
        }

        // Optional: filter by upload_date if needed
        if (!empty($this->upload_date)) {
            $query->andWhere(['ilike', 'r.upload_date', $this->upload_date]);
        }

        // Only active reports
        $query->andWhere(['r.is_active' => true]);

        return $dataProvider;
    }
}
