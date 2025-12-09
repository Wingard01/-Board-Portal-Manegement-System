<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use app\models\Committees;
use app\models\BoardMembers;
use app\models\Users;

/**
 * This is the model class for table "committee_members".
 *
 * @property int $id
 * @property int $committee_id
 * @property int $board_member_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $joined_at
 * @property string|null $updated_at
 *
 * @property Committees $committee
 * @property BoardMembers $boardMember
 * @property Users $user
 */
class CommitteeMembers extends ActiveRecord
{
    public $role; // global RBAC role of the board member

    public static function tableName()
    {
        return 'committee_members';
    }

    public function rules()
    {
        return [
            [['committee_id', 'board_member_id'], 'required'],
            [['committee_id', 'board_member_id', 'created_by', 'updated_by'], 'integer'],
            [['joined_at', 'updated_at'], 'safe'],

            // Relationships
            [['committee_id'], 'exist', 'skipOnError' => true, 'targetClass' => Committees::class, 'targetAttribute' => ['committee_id' => 'id']],
            [['board_member_id'], 'exist', 'skipOnError' => true, 'targetClass' => BoardMembers::class, 'targetAttribute' => ['board_member_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'committee_id' => 'Committee',
            'board_member_id' => 'Board Member',
            'role' => 'Role',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'joined_at' => 'Joined At',
            'updated_at' => 'Updated At',
        ];
    }

    /* -----------------------------
     * RELATIONS
     * ----------------------------- */
    public function getCommittee()
    {
        return $this->hasOne(Committees::class, ['id' => 'committee_id']);
    }

    public function getBoardMember()
    {
        return $this->hasOne(BoardMembers::class, ['id' => 'board_member_id']);
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id'])->via('boardMember');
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
     * HOOKS
     * ----------------------------- */
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) return false;

        $now = date('Y-m-d H:i:s');
        $userId = Yii::$app->user->id ?? null;

        if ($insert) {
            $this->joined_at = $now;
            $this->created_by = $userId;
        }

        $this->updated_at = $now;
        $this->updated_by = $userId;

        return true;
    }

    public function afterFind()
    {
        parent::afterFind();
        if ($this->user) {
            $roles = Yii::$app->authManager->getRolesByUser($this->user->id);
            $this->role = !empty($roles) ? array_keys($roles)[0] : null;
        }
    }

    public function getRoleName()
    {
        if (!$this->role) return null;
        $role = Yii::$app->authManager->getRole($this->role);
        return $role ? $role->description : null;
    }
}
