<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * User model for database-backed authentication
 *
 * @property int $id
 * @property string $username
 * @property string $password_hash
 * @property string $auth_key
 * @property string $access_token
 * @property int $role_id
 * @property int $company_id
 * @property string $email
 */
class User extends ActiveRecord implements IdentityInterface
{
    const ROLE_SUPERADMIN = 1;
    const ROLE_GROUP_CEO = 2;
    const ROLE_COMPANY_CEO = 3;
    const ROLE_GROUP_BM = 4;
    const ROLE_COMPANY_BM = 5;
    const ROLE_ADMIN = 6;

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
            [['username', 'password_hash', 'auth_key', 'role_id'], 'required'],
            [['username', 'password_hash', 'auth_key', 'email'], 'string', 'max' => 255],
            [['username', 'email'], 'unique'],
            [['role_id', 'company_id'], 'integer'],
        ];
    }

    /**
     * Finds identity by ID
     */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    /**
     * Finds identity by access token
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    /**
     * Finds user by username
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    /**
     * Validates password
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Sets password hash from plain password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates a new auth key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates a new access token
     */
    public function generateAccessToken()
    {
        $this->access_token = Yii::$app->security->generateRandomString();
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin()
    {
        return $this->role_id == self::ROLE_SUPERADMIN;
    }

    /**
     * Check if user is group CEO
     */
    public function isGroupCeo()
    {
        return $this->role_id == self::ROLE_GROUP_CEO;
    }

    /**
     * Check if user is company CEO
     */
    public function isCompanyCeo()
    {
        return $this->role_id == self::ROLE_COMPANY_CEO;
    }

    /**
     * Check if user is group board member
     */
    public function isGroupBoardMember()
    {
        return $this->role_id == self::ROLE_GROUP_BM;
    }

    /**
     * Check if user is company board member
     */
    public function isCompanyBoardMember()
    {
        return $this->role_id == self::ROLE_COMPANY_BM;
    }

    /**
     * Check if user is company admin
     */
    public function isCompanyAdmin()
    {
        return $this->role_id == self::ROLE_ADMIN;
    }

    // Example combined check
    public function canManageCompany()
    {
        return $this->isCompanyCeo() || $this->isCompanyAdmin();
    }

    public function canManageGroup()
    {
        return $this->isSuperAdmin() || $this->isGroupCeo();
    }

    public function getCompany()
    {
        return $this->hasOne(Company::class, ['id' => 'company_id']);
    }
    
    public function getCompanyName()
    {
        return $this->company ? $this->company->name : null;
    }
}