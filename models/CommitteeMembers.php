<?php

namespace app\models;

use Yii;

class CommitteeMembers extends \yii\db\ActiveRecord
{
    public $role;
    public static function tableName()
    {
        return 'committee_members';
    }

    public function rules()
    {
        return [
            //  [['company_id', 'meeting_id'], 'required'],
            [['committee_id', 'user_id'], 'required'],
            [['committee_id', 'user_id', 'created_by', 'updated_by'], 'integer'],
            [['joined_at', 'updated_at'], 'safe'],
            [['committee_id'], 'exist', 'skipOnError' => true, 'targetClass' => Committees::class, 'targetAttribute' => ['committee_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => Users::class, 'targetAttribute' => ['user_id' => 'id']],        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'committee_id' => 'Committee',
            'user_id' => 'User',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'joined_at' => 'Joined At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getCommittee()
    {
        return $this->hasOne(Committees::class, ['id' => 'committee_id']);
    }

    public function getUser()
    {
        return $this->hasOne(Users::class, ['id' => 'user_id']);
    }

}
