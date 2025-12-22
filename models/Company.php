<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

class Company extends ActiveRecord
{
    public $memberIds = [];

    public static function tableName()
    {
        return 'companies';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => function () {
                    return date('Y-m-d H:i:s');
                },
            ],
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
        ];
    }

    public function rules()
    {
        return [
            [['name'], 'required'],
            [['description'], 'string'],
            [['size', 'parent_id'], 'integer'],
            [['incorporation_date'], 'safe'],

            // strings
            [['name', 'industry'], 'string', 'max' => 100],
            [['registration_number', 'tax_id', 'contact_phone'], 'string', 'max' => 50],
            [['headquarters', 'logo'], 'string', 'max' => 255],
            [['contact_email', 'website'], 'string', 'max' => 100],

            [['status'], 'in', 'range' => ['Active', 'Inactive']],

            // Unique fields
            [['name'], 'unique'],
            [['registration_number'], 'unique'],
            [['tax_id'], 'unique'],

            // Logo
            [
                ['logo'],
                'file',
                'extensions' => 'png, jpg, jpeg, gif',
                'skipOnEmpty' => true
            ],
        ];
    }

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

            // REMOVED: 'group_id' => 'Group',

            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getCreator()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getUpdater()
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    public function getMembers()
    {
        return $this->hasMany(User::class, ['id' => 'user_id'])
            ->viaTable('company_members', ['company_id' => 'id']);
    }

    public function getCompanyMembers()
    {
        return $this->hasMany(CompanyMember::class, ['company_id' => 'id']);
    }
    /**
     * Parent company
     */
    public function getParentCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'parent_id']);
    }

    /**
     * Child companies (subsidiaries)
     */
    public function getSubsidiaries()
    {
        return $this->hasMany(Company::class, ['parent_id' => 'id']);
    }

    public static function getUserAllowedCompanies($userId, $permission = 'board.create')
{
    $user = \app\models\Users::findOne($userId);
    if (!$user) return [];

    // Example: get user's company and its subsidiaries/child companies
    $companyIds = [$user->company_id];
    
    // Suppose you have a parent_id column for subsidiaries
    $childCompanies = self::find()->where(['parent_id' => $user->company_id])->all();
    foreach ($childCompanies as $c) {
        $companyIds[] = $c->id;
    }

    $companies = self::find()->where(['id' => $companyIds])->all();

    // Filter by RBAC permission
    $allowed = [];
    foreach ($companies as $company) {
        if (Yii::$app->user->can($permission, ['company' => $company])) {
            $allowed[] = $company;
        }
    }

    return $allowed;
}

}
