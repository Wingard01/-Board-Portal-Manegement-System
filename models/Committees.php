<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use app\models\Boards;
use app\models\CommitteeMembers;
use app\models\Users;

/**
 * This is the model class for table "committees".
 *
 * @property int $id
 * @property int $board_id
 * @property string $name
 * @property string|null $description
 * @property string $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Boards $board
 * @property CommitteeMembers[] $members
 * @property Users $createdBy
 * @property Users $updatedBy
 */
class Committees extends ActiveRecord
{
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    public static function tableName()
    {
        return 'committees';
    }

    public function rules()
    {
        return [
            [['name', 'board_id'], 'required'],
            [['board_id', 'created_by', 'updated_by'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name', 'status'], 'string', 'max' => 100],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE]],

            // Ensure board exists
            ['board_id', 'exist', 'skipOnError' => true, 'targetClass' => Boards::class, 'targetAttribute' => ['board_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'board_id' => 'Board',
            'name' => 'Committee Name',
            'description' => 'Description',
            'status' => 'Status',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /* -----------------------------
     * RELATIONSHIPS
     * ----------------------------- */

    public function getBoard()
    {
        return $this->hasOne(Boards::class, ['id' => 'board_id']);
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
     * MODEL HOOKS
     * ----------------------------- */

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) return false;

        $now = date('Y-m-d H:i:s');
        $userId = Yii::$app->user->id ?? null;

        if ($insert) {
            $this->created_by = $userId;
            $this->created_at = $now;
        }

        $this->updated_by = $userId;
        $this->updated_at = $now;

        return true;
    }

    /* -----------------------------
     * UTILITY FUNCTIONS
     * ----------------------------- */

    public static function getStatusOptions()
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_INACTIVE => 'Inactive',
        ];
    }

    // In Committees.php model
    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id'])
            ->via('board');
    }

    // In Committees.php
public function getDepartment()
{
    return $this->hasOne(Departments::class, ['id' => 'department_id'])
                ->via('board'); // Assuming Board has a department_id
}

public function getCommitteeMembers()
{
    return $this->hasMany(\app\models\CommitteeMembers::class, ['committee_id' => 'id']);
}


}
