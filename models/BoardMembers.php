<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "board_members".
 *
 * @property int $id
 * @property int $board_id
 * @property int $user_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $joined_at
 * @property string|null $updated_at
 *
 * @property Boards $board
 * @property Users $user
 * @property Users $createdBy
 * @property Users $updatedBy
 */
class BoardMembers extends \yii\db\ActiveRecord
{
    // Virtual attribute for RBAC role
    public $role;

    public static function tableName()
    {
        return 'board_members';
    }

    public function rules()
    {
        return [
            //  [['company_id', 'meeting_id'], 'required'],
            [['board_id', 'user_id'], 'required'],
            [['board_id', 'user_id', 'created_by', 'updated_by'], 'integer'],
            [['joined_at', 'updated_at'], 'safe'],
            [['board_id'], 'exist', 'skipOnError' => true, 'targetClass' => Boards::class, 'targetAttribute' => ['board_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['created_by' => 'id']],
            [['updated_by'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['updated_by' => 'id']],
            [['role'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'board_id' => 'Board',
            'user_id' => 'User',
            'role' => 'Role',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'joined_at' => 'Joined At',
            'updated_at' => 'Updated At',
        ];
    }

    /** Relations */
    public function getBoard()
    {
        return $this->hasOne(Boards::class, ['id' => 'board_id']);
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'created_by']);
    }

    public function getUpdatedBy()
    {
        return $this->hasOne(Users::class, ['id' => 'updated_by']);
    }

    /**
     * Populate $role from authManager after fetching from DB
     */
    public function afterFind()
    {
        parent::afterFind();
        $roles = Yii::$app->authManager->getRolesByUser($this->user_id);
        $this->role = !empty($roles) ? array_keys($roles)[0] : null;
    }

    /**
     * Convenience method for displaying role name
     */
    public function getRoleName()
    {
        if (!$this->role) return null;
        $role = Yii::$app->authManager->getRole($this->role);
        return $role ? $role->description : null;
    }

    public function actionGetUserRole($id)
    {
        $user = \app\models\User::findOne($id);
        if ($user) {
            return $user->role_name; 
        }
        return '';
    }
    

}
