<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * AuditLogSearch represents the model behind the search form of `app\models\AuditLog`.
 */
class AuditLogSearch extends AuditLog
{
    public $date_from;
    public $date_to;
    public $role_name; 
    
    /**
     * {@inheritdoc}
     */
  
        public function rules()
{
    return [
        [['id', 'company_id', 'user_id', 'entity_id'], 'integer'],
        [['user_name', 'user_role', 'action', 'entity_type', 'entity_name', 'ip_address', 'status', 'created_at', 'role_name'], 'safe'],
        [['date_from', 'date_to'], 'safe'],
    ];
}

    

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return array_merge(parent::attributeLabels(), [
            'date_from' => 'From Date',
            'date_to' => 'To Date',
        ]);
    }

    /**
     * Creates data provider instance with search query applied
     */
    public function search($params)
    {
        $query = AuditLog::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => 50,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Apply filters
        $query->andFilterWhere(['like', 'user_name', $this->user_name])
              ->andFilterWhere(['like', 'user_role', $this->user_role])
              ->andFilterWhere(['action' => $this->action])
              ->andFilterWhere(['entity_type' => $this->entity_type])
              ->andFilterWhere(['like', 'entity_name', $this->entity_name])
              ->andFilterWhere(['like', 'ip_address', $this->ip_address])
              ->andFilterWhere(['status' => $this->status]);

        // Date range filter
        if ($this->date_from) {
            $query->andFilterWhere(['>=', 'DATE(created_at)', $this->date_from]);
        }
        
        if ($this->date_to) {
            $query->andFilterWhere(['<=', 'DATE(created_at)', $this->date_to]);
        }

        return $dataProvider;
    }
}