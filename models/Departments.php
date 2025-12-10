<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "departments".
 *
 * @property int $id
 * @property int $company_id
 * @property string $name
 * @property string|null $description
 * @property int|null $department_head
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $code
 * @property int|null $parent_department_id
 * @property int|null $oversight_committee_id
 * @property string|null $status
 * @property string|null $established_date
 *
 * @property Company $company
 * @property Users $createdBy
 * @property Users $departmentHead
 * @property DepartmentMembers[] $departmentMembers
 * @property Users $updatedBy
 * @property Users[] $users
 * @property Departments $parentDepartment
 * @property Departments[] $subDepartments
 * @property Committees $oversightCommittee
 */
class Departments extends \yii\db\ActiveRecord
{
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_CLOSED = 'closed';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'departments';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['company_id', 'name'], 'required'],
            [['company_id', 'department_head', 'created_by', 'updated_by', 'parent_department_id', 'oversight_committee_id'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at', 'established_date'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['code'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 50],
            [['code'], 'unique'],
            [['status'], 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_CLOSED]],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['department_head', 'created_by', 'updated_by', 'parent_department_id', 'oversight_committee_id'], 'default', 'value' => null],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Company::class, 'targetAttribute' => ['company_id' => 'id']],
            [['department_head'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['department_head' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['parent_department_id'], 'exist', 'skipOnError' => true, 'targetClass' => Departments::class, 'targetAttribute' => ['parent_department_id' => 'id']],
            [['oversight_committee_id'], 'exist', 'skipOnError' => true, 'targetClass' => Committees::class, 'targetAttribute' => ['oversight_committee_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company_id' => 'Company',
            'name' => 'Department Name',
            'description' => 'Description',
            'department_head' => 'Department Head',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'code' => 'Department Code',
            'parent_department_id' => 'Parent Department',
            'oversight_committee_id' => 'Oversight Committee',
            'status' => 'Status',
            'established_date' => 'Established Date',
        ];
    }

    /**
     * Gets query for [[Company]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[DepartmentHead]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepartmentHead()
    {
        return $this->hasOne(Users::class, ['id' => 'department_head']);
    }

    /**
     * Gets query for [[DepartmentMembers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepartmentMembers()
    {
        return $this->hasMany(DepartmentMembers::class, ['department_id' => 'id']);
    }

    /**
     * Gets query for [[UpdatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(Users::class, ['id' => 'user_id'])->viaTable('department_members', ['department_id' => 'id']);
    }

    /**
     * Gets query for [[ParentDepartment]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParentDepartment()
    {
        return $this->hasOne(Departments::class, ['id' => 'parent_department_id']);
    }

    /**
     * Gets query for [[SubDepartments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubDepartments()
    {
        return $this->hasMany(Departments::class, ['parent_department_id' => 'id']);
    }

    /**
     * Gets query for [[OversightCommittee]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOversightCommittee()
    {
        return $this->hasOne(Committees::class, ['id' => 'oversight_committee_id']);
    }

    /**
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(DepartmentMembers::class, ['department_id' => 'id'])
                    ->with('user');
    }

    /**
     * Get all status options
     */
    public static function getStatusOptions()
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
            self::STATUS_CLOSED => 'Closed',
        ];
    }

    /**
     * Get status label with color
     */
    public function getStatusLabel()
    {
        $labels = [
            self::STATUS_ACTIVE => '<span class="label label-success">Active</span>',
            self::STATUS_INACTIVE => '<span class="label label-warning">Inactive</span>',
            self::STATUS_CLOSED => '<span class="label label-danger">Closed</span>',
        ];
        return $labels[$this->status] ?? '<span class="label label-default">Unknown</span>';
    }

    /**
     * Calculate department performance score
     */
    public function getPerformanceScore()
    {
        $score = 75; // Base score
        
        $memberCount = count($this->members);
        if ($memberCount > 0) {
            $score = min(100, 70 + ($memberCount * 2));
        }
        
        return $score;
    }

    /**
     * Get performance score with color class
     */
    public function getPerformanceColor()
    {
        $score = $this->getPerformanceScore();
        return $score >= 80 ? 'success' : ($score >= 60 ? 'warning' : 'danger');
    }

    /**
     * Get performance score as percentage string
     */
    public function getPerformancePercentage()
    {
        return $this->getPerformanceScore() . '%';
    }

    /**
     * Before save - set timestamps
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->created_at = date('Y-m-d H:i:s');
                $this->created_by = Yii::$app->user->id;
            }
            $this->updated_at = date('Y-m-d H:i:s');
            $this->updated_by = Yii::$app->user->id;
            return true;
        }
        return false;
    }
}