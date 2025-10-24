<?php
namespace app\models;

use Yii;
use app\models\Company;       // <-- add this
use app\models\Departments;   // <-- add this
use app\models\CommitteeMembers; // <-- if not already imported

class Committees extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'committees';
    }

    public function rules()
    {
        return [
            //  [['company_id', 'meeting_id'], 'required'],
            [['name'], 'required'],
            [['company_id', 'department_id', 'created_by', 'updated_by'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'status'], 'string', 'max' => 100],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Committee Name',
            'description' => 'Description',
            'company_id' => 'Company',
            'department_id' => 'Department',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    public function getDepartment()
    {
        return $this->hasOne(Departments::class, ['id' => 'department_id']);
    }

    public function getMembers()
    {
        return $this->hasMany(CommitteeMembers::class, ['committee_id' => 'id']);
    }
}
