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
 *
 * @property Company $company
 * @property Users $createdBy
 * @property Users $departmentHead
 * @property DepartmentMembers[] $departmentMembers
 * @property Users $updatedBy
 * @property Users[] $users
 */
class Departments extends \yii\db\ActiveRecord
{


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
            [['company_id', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'description'], 'string', 'max' => 255],
            [['description', 'department_head', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['company_id', 'name'], 'required'],
            [['company_id', 'department_head', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['company_id', 'department_head', 'created_by', 'updated_by'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Company::class, 'targetAttribute' => ['company_id' => 'id']],
            [['department_head'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['department_head' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company_id' => 'Company ID',
            'name' => 'Name',
            'description' => 'Description',
            'department_head' => 'Department Head',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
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
public function getMembers()
{
    return $this->hasMany(DepartmentMembers::class, ['department_id' => 'id'])
                ->with('user'); // assuming each member has a user relation
}
/**
 * Calculate department performance score
 * You can customize this based on your actual performance metrics
 */
public function getPerformanceScore()
{
    // This is a sample calculation - replace with your actual performance metrics
    $score = 75; // Base score
    
    // Example factors that could affect performance:
    // - Number of completed projects
    // - Employee satisfaction
    // - Budget utilization
    // - Meeting deadlines
    
    // For now, return a sample score based on member count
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
}
