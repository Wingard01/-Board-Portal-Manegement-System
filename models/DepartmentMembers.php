<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "department_members".
 *
 * @property int $id
 * @property int $department_id
 * @property int $user_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Users $createdBy
 * @property Departments $department
 * @property Users $updatedBy
 * @property Users $user
 */
class DepartmentMembers extends \yii\db\ActiveRecord
{ 
    public $role;
    public $roleName;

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
            //  [['company_id', 'meeting_id'], 'required'],
                 [['company_id'], 'safe'],
            [['created_by', 'updated_by'], 'default', 'value' => null],
            [['department_id', 'user_id'], 'required'],
            [['department_id', 'user_id', 'created_by', 'updated_by'], 'default', 'value' => null],
            [['department_id', 'user_id', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['department_id', 'user_id'], 'unique', 'targetAttribute' => ['department_id', 'user_id']],
            [['department_id'], 'exist', 'skipOnError' => true, 'targetClass' => Departments::class, 'targetAttribute' => ['department_id' => 'id']],            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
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
            'department_id' => 'Department ID',
            'user_id' => 'User ID',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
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
     * Gets query for [[Department]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepartment()
    {
        return $this->hasOne(Departments::class, ['id' => 'department_id']);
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
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    public function afterFind()
{
    parent::afterFind();

    $roles = Yii::$app->authManager->getRolesByUser($this->user_id);
    $this->roleName = !empty($roles) ? array_keys($roles)[0] : 'N/A';
}
public function getCompany()
{
    return $this->hasOne(Company::class, ['id' => 'company_id']);
}


}
