<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "boards".
 *
 * @property int $id
 * @property int|null $company_id
 * @property string $name
 * @property string|null $description
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BoardMembers[] $boardMembers
 * @property Committees[] $committees
 * @property Company $company
 * @property Users $createdBy
 * @property Users $updatedBy
 */
class Boards extends ActiveRecord
{
    public static function tableName()
    {
        return 'boards';
    }

    public function rules()
    {
        return [
            [['company_id', 'name'], 'required'],
            [['company_id', 'created_by', 'updated_by'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 100],

            // Ensure company exists if set
            ['company_id', 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Company::class, 'targetAttribute' => ['company_id' => 'id']],

            // Ensure created_by/updated_by exist
            ['created_by', 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Users::class, 'targetAttribute' => ['created_by' => 'id']],
            ['updated_by', 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Users::class, 'targetAttribute' => ['updated_by' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company_id' => 'Company',
            'name' => 'Board Name',
            'description' => 'Description',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /* -----------------------------
     * RELATIONSHIPS
     * ----------------------------- */

    public function getBoardMembers()
    {
        return $this->hasMany(\app\models\BoardMembers::class, ['board_id' => 'id']);
    }

    public function getCommittees()
    {
        return $this->hasMany(\app\models\Committees::class, ['board_id' => 'id']);
    }

    public function getCompany()
    {
        return $this->hasOne(\app\models\Company::class, ['id' => 'company_id']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(\app\models\Users::class, ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(\app\models\Users::class, ['id' => 'updated_by']);
    }

    /* -----------------------------
     * HOOKS
     * ----------------------------- */

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $now = date('Y-m-d H:i:s');
        $userId = Yii::$app->user->id ?? null;

        if ($insert) {
            $this->created_at = $now;
            $this->created_by = $userId;
        }

        $this->updated_at = $now;
        $this->updated_by = $userId;

        return true;
    }
}
