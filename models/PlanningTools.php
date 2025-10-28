<?php
namespace app\models;

use Yii;

/**
 * This is the model class for table "planning_tools".
 *
 * @property int $id
 * @property int $company_id
 * @property int|null $department_id
 * @property int|null $board_member_id
 * @property string $title
 * @property string|null $description
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 */
class PlanningTools extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'planning_tools';
    }

    public function rules()
    {
        return [
            [['company_id', 'title'], 'required'],
            [['company_id', 'department_id', 'board_member_id', 'created_by', 'updated_by'], 'integer'],
            [['description'], 'string'],
            [['start_date', 'end_date', 'created_at', 'updated_at'], 'safe'],
            [['title', 'status'], 'string', 'max' => 255],
            [['status'], 'default', 'value' => 'Pending'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company_id' => 'Company',
            'department_id' => 'Department',
            'board_member_id' => 'Board Member',
            'title' => 'Title',
            'description' => 'Description',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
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

    public function getBoardMember()
    {
        return $this->hasOne(BoardMembers::class, ['id' => 'board_member_id']);
    }
     public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }
     public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }
}
