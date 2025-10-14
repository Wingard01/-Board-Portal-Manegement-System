<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Documents;
use yii\db\Expression;

class DocumentsSearch extends Documents
{
    public $globalSearch; // the main search box

    public function rules()
    {
        return [
            [['globalSearch'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Documents::find()->joinWith(['meeting', 'agendaItem']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }


        // $search = $this->globalSearch;
        // yii::trace($search);
        // if($_POST){
        //     Yii::trace($_POST['DocumentsSearch']['globalSearch']);
        //     $search = $_POST['DocumentsSearch']['globalSearch'];
        // }
        

        // if ($this->globalSearch) {
        //     $search = $this->globalSearch;

        if ($_POST) {
            $search = $_POST['DocumentsSearch']['globalSearch'];

            // Case-insensitive search using ILIKE
      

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


            // Optional: Fuzzy search for typos (requires pg_trgm extension)
            $query->orWhere(new Expression("similarity(documents.file_name, :s) > 0.3"), [':s' => $search]);
            $query->orWhere(new Expression("similarity(documents.document_type, :s) > 0.3"), [':s' => $search]);
        }

        return $dataProvider;
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> revised
