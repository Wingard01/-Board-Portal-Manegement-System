<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "boards".
 *
 * @property int $id
 * @property int|null $company_id
 * @property int|null $group_id
 * @property string $name
 * @property string|null $description
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property BoardMembers[] $boardMembers
 * @property Company $company
 * @property Group $group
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
            [['name'], 'required'],
            [['company_id', 'group_id', 'created_by', 'updated_by'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 100],

            // Ensure company exists if set
            ['company_id', 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Company::class, 'targetAttribute' => ['company_id' => 'id']],
            // Ensure group exists if set
            ['group_id', 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Group::class, 'targetAttribute' => ['group_id' => 'id']],
            // Ensure created_by exists
            ['created_by', 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Users::class, 'targetAttribute' => ['created_by' => 'id']],
            ['updated_by', 'exist', 'skipOnError' => true, 'targetClass' => \app\models\Users::class, 'targetAttribute' => ['updated_by' => 'id']],

            // ✅ Custom rule: one board per company or group, branch blocked
            ['company_id', function($attribute, $params) {
                $user = Yii::$app->user->identity;

                // Branches cannot have boards
                if ($user->isBranch()) {
                    $this->addError($attribute, 'Branches cannot have boards.');
                    return;
                }

                // Company user: check company board
                if ($user->company_id && !$user->group_id) {
                    if (Boards::find()->where(['company_id' => $user->company_id])->exists()) {
                        $this->addError($attribute, 'Your company already has a board.');
                    }
                }
            }],

            ['group_id', function($attribute, $params) {
                $user = Yii::$app->user->identity;

                // Group user: check group board
                if ($user->group_id) {
                    if (Boards::find()->where(['group_id' => $user->group_id])->exists()) {
                        $this->addError($attribute, 'Your group already has a board.');
                    }
                }
            }],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company_id' => 'Company',
            'group_id' => 'Group',
            'name' => 'Board Name',
            'description' => 'Description',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    // Relationships
    public function getBoardMembers()
    {
        return $this->hasMany(\app\models\BoardMembers::class, ['board_id' => 'id']);
    }

    public function getCompany()
    {
        return $this->hasOne(\app\models\Company::class, ['id' => 'company_id']);
    }

    public function getGroup()
    {
        return $this->hasOne(\app\models\Group::class, ['id' => 'group_id']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(\app\models\Users::class, ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(\app\models\Users::class, ['id' => 'updated_by']);
    }

    // Auto timestamps and user IDs
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $now = date('Y-m-d H:i:s');

        if ($insert) {
            $this->created_at = $now;
            $this->created_by = Yii::$app->user->id;
        }

        $this->updated_at = $now;
        $this->updated_by = Yii::$app->user->id;

        return true;
    }
}
