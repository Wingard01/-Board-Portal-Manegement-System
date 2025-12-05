<?php
namespace app\models;

use yii\base\Model;
use app\models\User;

class UserReport extends Model
{
    public $company_id;
    public $role;
    public $status;
     public $report_type; // ✅ add this

    public function rules()
    {
        return [
            [['company_id'], 'integer'],
            [['role', 'status'], 'safe'],
        ];
    }

    /**
     * Generate report data
     * @return array
     */
    public function generateReport()
    {
        $query = User::find()->with('company'); // eager load company

        if ($this->company_id) {
            $query->andWhere(['company_id' => $this->company_id]);
        }

        if ($this->role) {
            $query->andWhere(['role_name' => $this->role]);
        }

        if ($this->status) {
            $query->andWhere(['status' => $this->status]);
        }

        return $query->asArray()->all(); // return as array for ArrayDataProvider
    }
}
