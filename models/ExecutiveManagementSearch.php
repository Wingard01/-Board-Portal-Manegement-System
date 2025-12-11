<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class ExecutiveManagementSearch extends ExecutiveManagement
{
    // Optional attributes for date range filtering
    public $start_date_from;
    public $start_date_to;
    public $end_date_from;
    public $end_date_to;

    public function rules()
    {
        return [
            [['id', 'user_id', 'department_id'], 'integer'],
            [['role'], 'safe'],
            [['is_active'], 'boolean'],
            [['start_date_from', 'start_date_to', 'end_date_from', 'end_date_to'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // Bypass parent scenarios
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ExecutiveManagement::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'start_date' => SORT_DESC,
                ],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // Return all if validation fails
            return $dataProvider;
        }

        // Filtering
        $query->andFilterWhere(['id' => $this->id])
              ->andFilterWhere(['user_id' => $this->user_id])
              ->andFilterWhere(['department_id' => $this->department_id])
              ->andFilterWhere(['is_active' => $this->is_active])
              ->andFilterWhere(['like', 'role', $this->role]);

        // Date range filters
        if ($this->start_date_from) {
            $query->andWhere(['>=', 'start_date', $this->start_date_from]);
        }
        if ($this->start_date_to) {
            $query->andWhere(['<=', 'start_date', $this->start_date_to]);
        }
        if ($this->end_date_from) {
            $query->andWhere(['>=', 'end_date', $this->end_date_from]);
        }
        if ($this->end_date_to) {
            $query->andWhere(['<=', 'end_date', $this->end_date_to]);
        }

        return $dataProvider;
    }
}
