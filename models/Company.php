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

    /**
     * Display company name with hierarchy
     * Shows: Group → Company → Branch structure
     */
    public function getHierarchyDisplay()
    {
        $prefix = '';
        $name = $this->name;
        
        // If this is a branch (has parent_id)
        if ($this->parent_id) {
            $prefix = '└── ';
            
            // Get parent company name
            if ($this->parentCompany) {
                // Show as: "└── Kenya Branch (under Service Cops Limited)"
                return $prefix . $this->name;
            }
        } else {
            // If it's a main company (not a branch)
            if ($this->group_id && $this->group) {
                // Show group name with company
                // Example: "Service Cops Limited (SERVICE COPS GROUP)"
                return $this->name;
            }
        }
        
        return $name;
    }

    /**
     * Get full hierarchy path as string
     * Example: "SERVICE COPS GROUP → Service Cops Limited → Kenya Branch"
     */
    public function getFullHierarchyPath()
    {
        $path = [$this->name];
        
        // Add parent company if this is a branch
        if ($this->parent_id && $this->parentCompany) {
            array_unshift($path, $this->parentCompany->name);
            
            // Add group if parent has one
            if ($this->parentCompany->group_id && $this->parentCompany->group) {
                array_unshift($path, $this->parentCompany->group->name);
            }
        } elseif ($this->group_id && $this->group) {
            // This is a main company, add its group
            array_unshift($path, $this->group->name);
        }
        
        return implode(' → ', $path);
    }

    /**
     * Get hierarchy level 
     * 0 = Group level
     * 1 = Company level (no parent)
     * 2 = Branch level (has parent)
     */
    public function getHierarchyLevel()
    {
        if ($this->parent_id) {
            return 2; // Branch
        }
        return 1; // Main company
    }

    /**
     * Check if this is a branch (has parent company)
     */
    public function isBranch()
    {
        return $this->parent_id !== null;
    }

    /**
     * Check if this is a parent company (has branches)
     */
    public function isParentCompany()
    {
        return $this->getBranches()->count() > 0;
    }

    /**
     * Get display name with group info
     * For dropdowns and listings
     */
    public function getDisplayName()
    {
        if ($this->parent_id && $this->parentCompany) {
            // Branch: show "└── Kenya Branch (Service Cops Limited)"
            return '└── ' . $this->name . ' (' . $this->parentCompany->name . ')';
        } elseif ($this->group_id && $this->group) {
            // Company: show "Service Cops Limited (SERVICE COPS GROUP)"
            return $this->name . ' (' . $this->group->name . ')';
        }
        
        return $this->name;
    }

    /**
     * Get all companies and branches for dropdown
     * Organized by group
     */
    public static function getHierarchicalList()
    {
        $list = [];
        
        // Get all groups
        $groups = \app\models\Group::find()->orderBy(['name' => SORT_ASC])->all();
        
        foreach ($groups as $group) {
            // Get companies in this group
            $companies = self::find()
                ->where(['group_id' => $group->id, 'parent_id' => null])
                ->orderBy(['name' => SORT_ASC])
                ->all();
            
            foreach ($companies as $company) {
                // Add the main company
                $list[$company->id] = $company->name . ' (' . $group->name . ')';
                
                // Add its branches
                $branches = $company->branches;
                foreach ($branches as $branch) {
                    $list[$branch->id] = '  └── ' . $branch->name;
                }
            }
        }
        
        // Get companies without a group (if any)
        $orphanCompanies = self::find()
            ->where(['group_id' => null, 'parent_id' => null])
            ->orderBy(['name' => SORT_ASC])
            ->all();
        
        foreach ($orphanCompanies as $company) {
            $list[$company->id] = $company->name;
            
            // Add its branches
            $branches = $company->branches;
            foreach ($branches as $branch) {
                $list[$branch->id] = '  └── ' . $branch->name;
            }
        }
        
        return $list;
    }
}