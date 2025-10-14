<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property string $username
 * @property string $email
 * @property string $password_hash
 * @property string|null $created_at
 * @property string|null $auth_key
 */
class Users extends \yii\db\ActiveRecord implements IdentityInterface
{
    public $role;
    public $password_confirmation;
    public $password; // virtual field (not stored directly in DB)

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
            [['username', 'email'], 'required'],
            [['created_at'], 'safe'],
            [['username'], 'string', 'max' => 50],
            [['email'], 'string', 'max' => 100],
            [['password_hash'], 'string', 'max' => 255],
            [['email'], 'unique'],
            [['username'], 'unique'],
            ['password', 'string', 'min' => 6],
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
            'password' => 'Password',
            'password_confirmation' => 'Confirm Password',
            'created_at' => 'Created At',
        ];
    }

    /* ==========================
     *  IdentityInterface methods
     * ========================== */

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null; // You can implement this if using API tokens
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /* ==========================
     *  Utility methods
     * ========================== */

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Hash password if provided
            if (!empty($this->password)) {
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            }

            // Generate auth key for login session security
            if ($this->isNewRecord) {
                $this->auth_key = Yii::$app->security->generateRandomString();
            }
            return true;
        }
        return false;
    }
}
