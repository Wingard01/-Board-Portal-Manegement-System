<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "management_committee_members".
 *
 * @property int $id
 * @property int $committee_id
 * @property int $user_id
 * @property string $role
 * @property string|null $date_joined
 * @property string|null $date_left
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property ManagementCommittee $committee
 * @property Users $user
 */
class ManagementCommitteeMembers extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'management_committee_members';
    }

    public function rules()
    {
        return [
            [['committee_id', 'user_id', 'role'], 'required'],
            [['committee_id', 'user_id'], 'integer'],
            [['date_joined', 'date_left', 'created_at', 'updated_at'], 'safe'],
            [['role'], 'string', 'max' => 50],
            [['committee_id'], 'exist', 'skipOnError' => true,
                'targetClass' => ManagementCommittee::class,
                'targetAttribute' => ['committee_id' => 'id']
            ],
            [['user_id'], 'exist', 'skipOnError' => true,
                'targetClass' => Users::class,
                'targetAttribute' => ['user_id' => 'id']
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'committee_id' => 'Committee',
            'user_id' => 'User',
            'role' => 'Role',
            'date_joined' => 'Date Joined',
            'date_left' => 'Date Left',
        ];
    }

    public function getCommittee()
    {
        return $this->hasOne(ManagementCommittee::class, ['id' => 'committee_id']);
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }
}
