<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "company_members".
 *
 * @property int $id
 * @property int $company_id
 * @property int $user_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Users $createdBy
 * @property Company $company
 * @property Users $updatedBy
 * @property Users $user
 */
class CompanyMember extends \yii\db\ActiveRecord
{
    public $role;
    public $roleName;

    public static function tableName()
    {
        return 'company_members';
    }

    public function rules()
    {
        return [
            [['created_by', 'updated_by'], 'default', 'value' => null],
            [['company_id', 'user_id'], 'required'],
            [['company_id', 'user_id', 'created_by', 'updated_by'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['company_id', 'user_id'], 'unique', 'targetAttribute' => ['company_id', 'user_id']],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Company::class, 'targetAttribute' => ['company_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company_id' => 'Company ID',
            'user_id' => 'User ID',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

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
}
