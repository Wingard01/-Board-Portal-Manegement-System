<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use app\models\Documents;
use Yii;

class DocumentsSearch extends Documents
{
    public $globalSearch; // Single search box

    public function rules()
    {
        return [
            [['globalSearch'], 'safe'], // No strict validation
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Documents::find()->joinWith(['meeting', 'agendaItem']); // join related tables

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
        ]);

        // Load search params from GET or POST
        $this->load($params);

        // Filter documents by company for non-super-admin users
        $user = Yii::$app->user->identity;
        if ($user->role!== 'superadmin') {
            $query->andWhere(['documents.company_id' => $user->company_id]);
        }

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Apply global search if filled
        if ($this->globalSearch) {
            $search = $this->globalSearch;

            $query->andFilterWhere(['or',
                ['ilike', 'documents.file_name', $search],
                ['ilike', 'documents.document_type', $search],
                ['ilike', 'documents.file_type', $search],
                ['ilike', 'documents.file_path', $search],
                ['ilike', 'meetings.title', $search],
                ['ilike', 'agenda_items.title', $search],
                ['ilike', new Expression("TO_CHAR(documents.created_at, 'YYYY-MM-DD')"), $search],
                ['documents.status' => is_numeric($search) ? (int)$search : null],
                ['documents.uploaded_by' => is_numeric($search) ? (int)$search : null],
            ]);
        }

        return $dataProvider;
    }
}
