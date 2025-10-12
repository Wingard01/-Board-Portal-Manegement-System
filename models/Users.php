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
 * @property string|null $created_at
 */
class Users extends \yii\db\ActiveRecord
{
    public $role;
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
        [['username', 'email', 'password_hash'], 'required'],
        [['created_at'], 'safe'],
        [['username'], 'string', 'max' => 50],
        [['email'], 'string', 'max' => 100],
        [['password_hash'], 'string', 'max' => 255],
        [['email'], 'unique'],
        [['username'], 'unique'],
        ['password', 'string', 'min' => 2],
        ['password_confirmation', 'compare', 'compareAttribute' => 'password', 'message' => "Passwords don't match"],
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
            'password_hash' => 'Password',
            'created_at' => 'Created At',
        ];
    }

}
