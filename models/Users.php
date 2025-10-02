<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property string $username
 * @property string $email
 * @property string $password_hash
 * @property int|null $role_id
 * @property string|null $created_at
 *
 * @property Roles $role
 */
class Users extends \yii\db\ActiveRecord
{

    public $password_confirmation;
    public $password;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'users';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['role_id'], 'default', 'value' => null],
            [['id', 'username', 'email', 'password_hash'], 'required'],
            [['id', 'role_id'], 'default', 'value' => null],
            [['id', 'role_id'], 'integer'],
            [['created_at'], 'safe'],
            [['username'], 'string', 'max' => 50],
            [['email'], 'string', 'max' => 100],
            [['password_hash'], 'string', 'max' => 255],
            [['email'], 'unique'],
            ['password', 'required'],
            ['password', 'string', 'min' => 2],
            ['password_confirmation', 'compare', 
            'compareAttribute' => 'password', 'message' => "Passwords don't match" ],
            [['username'], 'unique'],
            [['id'], 'unique'],
            [['role_id'], 'exist', 'skipOnError' => true, 'targetClass' => Roles::class, 'targetAttribute' => ['role_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'email' => 'Email',
            'password_hash' => 'Password Hash',
            'role_id' => 'Role ID',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Role]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRole()
    {
        return $this->hasOne(Roles::class, ['id' => 'role_id']);
    }

}
