<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

class Company extends ActiveRecord
{
    
    public $memberIds = [];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'companies';
    }

    /**
     * Behaviors for timestamps and created_by / updated_by
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => function () {
                    return date('Y-m-d H:i:s'); // store as proper datetime string
                },
            ],
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
        ];
    }


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['description'], 'string'],
            [['size'], 'integer'],
            [['incorporation_date'], 'safe'],
            [['parent_id', 'group_id'], 'integer'],
            [['name', 'industry'], 'string', 'max' => 100],
            [['registration_number', 'tax_id', 'contact_phone'], 'string', 'max' => 50],
            [['headquarters', 'logo'], 'string', 'max' => 255],
            [['contact_email', 'website'], 'string', 'max' => 100],
            [['status'], 'in', 'range' => ['Active', 'Inactive']],
            [['name'], 'unique'],
            [['registration_number'], 'unique'],
            [['tax_id'], 'unique'],
            [['logo'], 'file', 'extensions' => 'png, jpg, jpeg, gif', 'skipOnEmpty' => true],
        ];
    }

    /**
     * Labels
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Company Name',
            'registration_number' => 'Registration Number',
            'tax_id' => 'Tax ID',
            'industry' => 'Industry',
            'headquarters' => 'Headquarters',
            'contact_phone' => 'Contact Phone',
            'contact_email' => 'Contact Email',
            'website' => 'Website',
            'logo' => 'Logo',
            'description' => 'Description',
            'size' => 'Company Size',
            'incorporation_date' => 'Incorporation Date',
            'status' => 'Status',
            'parent_id' => 'Parent Company',
            'group_id' => 'Group',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Relation to creator
     */
    public function getCreator()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Relation to updater
     */
    public function getUpdater()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    /**
     * Get company members
     */
    public function getMembers()
    {
        return $this->hasMany(\app\models\User::class, ['id' => 'user_id'])
            ->viaTable('company_members', ['company_id' => 'id']);
    }

    /**
     * Get company member records
     */
    public function getCompanyMembers()
    {
        return $this->hasMany(\app\models\CompanyMember::class, ['company_id' => 'id']);
    }

    /**
     * Get the group this company belongs to
     */
    public function getGroup()
    {
        return $this->hasOne(Group::class, ['id' => 'group_id']);
    }

    /**
     * Get all branches (child companies) of this company
     */
    public function getBranches()
    {
        return $this->hasMany(Company::class, ['parent_id' => 'id']);
    }

    /**
     * Get the parent company (headquarters)
     */
    public function getParentCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'parent_id']);
    }

    /**
     * Get subsidiaries (alias for branches)
     */
    public function getSubsidiaries()
    {
        return $this->hasMany(Company::class, ['parent_id' => 'id']);
    }
}