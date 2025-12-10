<?php
namespace app\models;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ExecutiveManagementSearch extends ExecutiveManagement
{
    public $userName;
    public $departmentName;

    public function rules()
    {
        return [
            [['id', 'user_id', 'company_id', 'department_id'], 'integer'],
            [['position', 'appointment_date', 'term_end_date', 'userName', 'departmentName'], 'safe'],
            [['is_active'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ExecutiveManagement::find()
            ->joinWith(['user', 'departments'])  // Changed here
            ->forCompany(\Yii::$app->user->identity->company_id)
            ->active();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['appointment_date' => SORT_DESC],
                'attributes' => [
                    'id',
                    'position',
                    'appointment_date',
                    'term_end_date',
                    'userName' => [
                        'asc' => ['user.name' => SORT_ASC],
                        'desc' => ['user.name' => SORT_DESC],
                    ],
                    'departmentName' => [
                        'asc' => ['departments.name' => SORT_ASC],  // Changed here
                        'desc' => ['departments.name' => SORT_DESC],  // Changed here
                    ],
                ],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Grid filtering
        $query->andFilterWhere([
            'executive_management.id' => $this->id,
            'executive_management.user_id' => $this->user_id,
            'executive_management.department_id' => $this->department_id,
            'executive_management.is_active' => $this->is_active,
        ]);

        $query->andFilterWhere(['like', 'executive_management.position', $this->position])
            ->andFilterWhere(['like', 'user.name', $this->userName])
            ->andFilterWhere(['like', 'departments.name', $this->departmentName])  // Changed here
            ->andFilterWhere(['>=', 'executive_management.appointment_date', $this->appointment_date])
            ->andFilterWhere(['<=', 'executive_management.term_end_date', $this->term_end_date]);

        return $dataProvider;
    }
}