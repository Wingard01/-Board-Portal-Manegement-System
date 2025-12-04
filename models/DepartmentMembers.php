<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "department_members".
 *
 * @property int $id
 * @property int $department_id
 * @property int $user_id
 * @property int|null $role_id
 * @property int|null $company_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Users $createdBy
 * @property Users $updatedBy
 * @property Users $user
 * @property Departments $department
 * @property Company $company
 */
class DepartmentMembers extends ActiveRecord
{
    public $role;      // Role selected when adding member
    public $roleName;  // Role name for display

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'department_members';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['department_id', 'user_id'], 'required'],
            [['department_id', 'user_id', 'role_id', 'company_id', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['department_id', 'user_id'], 'unique', 'targetAttribute' => ['department_id', 'user_id'], 'message' => 'This user is already in this department.'],

            // Foreign key validations
            [['department_id'], 'exist', 'skipOnError' => true, 'targetClass' => Departments::class, 'targetAttribute' => ['department_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Company::class, 'targetAttribute' => ['company_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'department_id' => 'Department',
            'user_id' => 'User',
            'role_id' => 'Role',
            'company_id' => 'Company',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets the related User who created this record
     */
    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    /**
     * Gets the related User who updated this record
     */
    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

    /**
     * Gets the related User (member)
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    /**
     * Gets the related Department
     */
    public function getDepartment()
    {
        return $this->hasOne(Departments::class, ['id' => 'department_id']);
    }

    /**
     * Gets the related Company
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    /**
     * After find, get the role name from authManager
     */
    public function afterFind()
    {
        parent::afterFind();

        $roles = Yii::$app->authManager->getRolesByUser($this->user_id);
        $this->roleName = !empty($roles) ? array_keys($roles)[0] : 'N/A';
    }
    
    
}
