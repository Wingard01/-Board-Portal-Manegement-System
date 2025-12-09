<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * ExecutiveManagement model
 *
 * @property int $id
 * @property int $user_id
 * @property int $company_id
 * @property string $position
 * @property int|null $reports_to_user_id
 * @property int|null $reports_to_board_id
 * @property int|null $department_id
 * @property string $appointment_date
 * @property string|null $term_end_date
 * @property bool $is_active
 * @property string|null $responsibilities
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 * @property Company $company
 * @property User $reportsToUser
 * @property Board $reportsToBoard
 * @property Department $department
 * @property ExecutiveManagement[] $directReports
 */
class ExecutiveManagement extends ActiveRecord
{
    // Position constants
    const POSITION_CEO = 'CEO';
    const POSITION_CFO = 'CFO';
    const POSITION_COO = 'COO';
    const POSITION_CTO = 'CTO';
    const POSITION_CHRO = 'CHRO';
    const POSITION_CMO = 'CMO';
    const POSITION_GENERAL_COUNSEL = 'General Counsel';

    public static function tableName()
    {
        return 'executive_management';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules()
    {
        return [
            [['user_id', 'company_id', 'position', 'appointment_date'], 'required'],
            [['user_id', 'company_id', 'reports_to_user_id', 'reports_to_board_id', 'department_id'], 'integer'],
            [['appointment_date', 'term_end_date'], 'date', 'format' => 'php:Y-m-d'],
            [['is_active'], 'boolean'],
            [['responsibilities'], 'string'],
            [['position'], 'string', 'max' => 255],
            [['term_end_date'], 'validateTermEndDate'],
            [['reports_to_user_id'], 'validateReportingStructure'],
            [['reports_to_user_id'], 'compare', 'compareAttribute' => 'user_id', 'operator' => '!=', 'message' => 'Cannot report to yourself.'],
            
            // Unique constraint
            [['user_id'], 'unique', 'targetAttribute' => ['user_id', 'company_id', 'is_active'], 'when' => function($model) {
                return $model->is_active == true;
            }, 'message' => 'This user already has an active executive role.'],

            // Foreign keys
            ['user_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
            ['company_id', 'exist', 'targetClass' => Company::class, 'targetAttribute' => 'id'],
            ['reports_to_user_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
            ['reports_to_board_id', 'exist', 'targetClass' => Board::class, 'targetAttribute' => 'id'],
            ['department_id', 'exist', 'targetClass' => Department::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User',
            'company_id' => 'Company',
            'position' => 'Position',
            'reports_to_user_id' => 'Reports To',
            'reports_to_board_id' => 'Board',
            'department_id' => 'Department',
            'appointment_date' => 'Appointment Date',
            'term_end_date' => 'Term End Date',
            'is_active' => 'Active',
            'responsibilities' => 'Responsibilities',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    // Validation methods
    public function validateTermEndDate($attribute, $params)
    {
        if ($this->term_end_date && $this->appointment_date) {
            if (strtotime($this->term_end_date) <= strtotime($this->appointment_date)) {
                $this->addError($attribute, 'Term end date must be after appointment date.');
            }
        }
    }

    public function validateReportingStructure($attribute, $params)
    {
        if (!$this->reports_to_user_id) {
            return;
        }

        // CEO cannot report to anyone
        if ($this->position === self::POSITION_CEO && $this->reports_to_user_id) {
            $this->addError($attribute, 'CEO cannot report to another executive.');
            return;
        }

        // Check for circular reporting
        if (!self::isValidReportingStructure($this->user_id, $this->reports_to_user_id, $this->id)) {
            $this->addError($attribute, 'Circular reporting structure detected.');
        }
    }

    // Relationships
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    public function getReportsToUser()
    {
        return $this->hasOne(User::class, ['id' => 'reports_to_user_id']);
    }

    public function getReportsToBoard()
    {
        return $this->hasOne(Board::class, ['id' => 'reports_to_board_id']);
    }

    public function getDepartment()
    {
        return $this->hasOne(Department::class, ['id' => 'department_id']);
    }

    public function getDirectReports()
    {
        return $this->hasMany(self::class, ['reports_to_user_id' => 'user_id'])
            ->andWhere(['is_active' => true]);
    }

    public function getManagedDepartments()
    {
        return $this->hasMany(Department::class, ['head_user_id' => 'user_id']);
    }

    // Helper methods
    public static function getPositions()
    {
        return [
            self::POSITION_CEO => 'Chief Executive Officer',
            self::POSITION_CFO => 'Chief Financial Officer',
            self::POSITION_COO => 'Chief Operating Officer',
            self::POSITION_CTO => 'Chief Technology Officer',
            self::POSITION_CHRO => 'Chief Human Resources Officer',
            self::POSITION_CMO => 'Chief Marketing Officer',
            self::POSITION_GENERAL_COUNSEL => 'General Counsel',
        ];
    }

    public function getPositionLabel()
    {
        $positions = self::getPositions();
        return isset($positions[$this->position]) ? $positions[$this->position] : $this->position;
    }

    public function getIsCeo()
    {
        return $this->position === self::POSITION_CEO;
    }

    public function getIsActive()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->term_end_date && strtotime($this->term_end_date) < time()) {
            return false;
        }

        return true;
    }

    public function getReportingChain()
    {
        $chain = [];
        $current = $this;
        $visited = [];

        while ($current && count($chain) < 10) {
            if (in_array($current->id, $visited)) {
                break; // Prevent infinite loops
            }

            $visited[] = $current->id;
            $chain[] = [
                'id' => $current->id,
                'user_id' => $current->user_id,
                'user_name' => $current->user ? $current->user->name : 'Unknown',
                'position' => $current->position,
                'position_label' => $current->getPositionLabel(),
            ];

            if ($current->reports_to_user_id) {
                $current = self::find()
                    ->where(['user_id' => $current->reports_to_user_id, 'is_active' => true])
                    ->one();
            } else {
                break;
            }
        }

        return $chain;
    }

    public function getDirectReportsCount()
    {
        return $this->getDirectReports()->count();
    }

    public function getAllSubordinates()
    {
        $subordinates = [];
        $this->collectSubordinates($this, $subordinates);
        return $subordinates;
    }

    private function collectSubordinates($executive, &$subordinates)
    {
        foreach ($executive->directReports as $report) {
            $subordinates[] = $report;
            $this->collectSubordinates($report, $subordinates);
        }
    }

    public function getFunctionalCommittee()
    {
        // Map executive positions to their functional committees
        $mapping = [
            self::POSITION_CFO => 'Finance Committee',
            self::POSITION_CHRO => 'HR & Admin Committee',
            self::POSITION_CTO => 'Technical Committee',
        ];

        if (!isset($mapping[$this->position])) {
            return null;
        }

        return Committee::find()
            ->where(['company_id' => $this->company_id, 'name' => $mapping[$this->position]])
            ->one();
    }

    public static function isValidReportingStructure($userId, $reportsToUserId, $currentId = null)
    {
        if (!$reportsToUserId) {
            return true;
        }

        $current = self::find()
            ->where(['user_id' => $reportsToUserId, 'is_active' => true])
            ->one();

        $visited = [$userId];

        while ($current) {
            // Skip the current record being edited
            if ($currentId && $current->id == $currentId) {
                break;
            }

            if (in_array($current->user_id, $visited)) {
                return false; // Circular reference detected
            }

            $visited[] = $current->user_id;

            if (!$current->reports_to_user_id) {
                break;
            }

            $current = self::find()
                ->where(['user_id' => $current->reports_to_user_id, 'is_active' => true])
                ->one();
        }

        return true;
    }

    // Query scopes
    public static function find()
    {
        return new ExecutiveManagementQuery(get_called_class());
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        // Auto-set company_id from current user if not set
        if ($insert && !$this->company_id) {
            $this->company_id = Yii::$app->user->identity->company_id;
        }

        return true;
    }

    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }

        // Check if has direct reports
        if ($this->getDirectReportsCount() > 0) {
            Yii::$app->session->setFlash('error', 'Cannot delete executive with active direct reports.');
            return false;
        }

        return true;
    }
}


// ============================================
// app/models/ExecutiveManagementQuery.php
// ============================================

namespace app\models;

use yii\db\ActiveQuery;

class ExecutiveManagementQuery extends ActiveQuery
{
    public function active()
    {
        return $this->andWhere(['is_active' => true]);
    }

    public function forCompany($companyId)
    {
        return $this->andWhere(['company_id' => $companyId]);
    }

    public function byPosition($position)
    {
        return $this->andWhere(['position' => $position]);
    }

    public function ceo()
    {
        return $this->andWhere(['position' => ExecutiveManagement::POSITION_CEO]);
    }

    public function withRelations()
    {
        return $this->with([
            'user',
            'company',
            'reportsToUser',
            'reportsToBoard',
            'department',
            'directReports.user'
        ]);
    }
}