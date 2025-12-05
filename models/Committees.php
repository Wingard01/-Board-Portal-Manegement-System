<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use app\models\Company;
use app\models\Departments;
use app\models\CommitteeMembers;
use app\models\Users;

/**
 * This is the model class for table "committees".
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property int $company_id
 * @property int|null $department_id
 * @property string $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Company $company
 * @property Departments $department
 * @property CommitteeMembers[] $members
 * @property Users $createdBy
 * @property Users $updatedBy
 */
class Committees extends ActiveRecord
{
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'committees';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'company_id'], 'required'],
            [['company_id', 'department_id', 'created_by', 'updated_by'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'status'], 'string', 'max' => 100],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Committee Name',
            'description' => 'Description',
            'company_id' => 'Company',
            'department_id' => 'Department',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /* -----------------------------
     *        RELATIONSHIPS
     * ----------------------------- */

    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }

    public function getDepartment()
    {
        return $this->hasOne(Departments::class, ['id' => 'department_id']);
    }

    public function getMembers()
    {
        return $this->hasMany(CommitteeMembers::class, ['committee_id' => 'id']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

    /* -----------------------------
     *       MODEL HOOKS
     * ----------------------------- */

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $userId = Yii::$app->user->id ?? null;
            $now = date('Y-m-d H:i:s');

            if ($insert) {
                $this->created_by = $userId;
                $this->created_at = $now;
            }

            $this->updated_by = $userId;
            $this->updated_at = $now;

            return true;
        }
        return false;
    }

    /* -----------------------------
     *     UTILITY FUNCTIONS
     * ----------------------------- */

    /**
     * Get status options for dropdown
     */
    public static function getStatusOptions()
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
        ];
    }

    /**
     * Get committees count for dashboard
     *
     * @param int|null $companyId
     * @return array
     */
    public static function getDashboardStats($companyId = null)
    {
        $query = self::find();

        if ($companyId !== null) {
            $query->andWhere(['company_id' => $companyId]);
        }

        $total = $query->count();
        $active = self::find()
            ->andFilterWhere(['company_id' => $companyId])
            ->andWhere(['status' => self::STATUS_ACTIVE])
            ->count();

        return [
            'total' => (int) $total,
            'active' => (int) $active,
        ];
    }
}
