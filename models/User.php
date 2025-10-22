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
 * @property string $role
 */
class User extends ActiveRecord implements IdentityInterface
{



    const ROLE_SUPERADMIN   = 'superadmin';    // Group admin
    const ROLE_GROUP_CEO    = 'GroupCEO';     // CEO at group level
    const ROLE_COMPANY_CEO  = 'CompanyCEO';   // CEO at company level
    const ROLE_GROUP_BM     = 'GroupBM';      // Board member at group level
    const ROLE_COMPANY_BM   = 'CompanyBM';    // Board member at company level
    const ROLE_ADMIN        = 'admin';        // Company admin

    // Level constants (optional for hierarchy)
    const LEVEL_GROUP   = 'group';
    const LEVEL_COMPANY = 'company';
    const LEVEL_BOARD   = 'board';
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
    // rules()
return [
    [['username', 'password_hash', 'auth_key', 'role_id'], 'required'],
    [['username', 'password_hash', 'auth_key'], 'string', 'max' => 255],
    [['username'], 'unique'],
    [['role_id'], 'integer'],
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

    public function getCompany()
    {
        return $this->hasOne(\app\models\Company::class, ['id' => 'company_id']);
    }
    
    public function getCompanyName()
    {
        return $this->company ? $this->company->name : 'N/A';
    }

   /**
     * Check if user has a specific role
     */
    public function isRole($roleName)
    {
        return $this->role_name === $roleName;
    }

    /**
     * Check if user is at a certain level
     */
    public function isLevel($level)
    {
        return $this->role_level === $level;
    }

    // Convenience helper functions

    public function isSuperAdmin()
    {
        return $this->role_name === self::ROLE_SUPERADMIN;
    }

    public function isGroupCeo()
    {
        return $this->role_name === self::ROLE_GROUP_CEO;
    }

    public function isCompanyCeo()
    {
        return $this->role_name === self::ROLE_COMPANY_CEO;
    }

    public function isGroupBoardMember()
    {
        return $this->role_name === self::ROLE_GROUP_BM;
    }

    public function isCompanyBoardMember()
    {
        return $this->role_name === self::ROLE_COMPANY_BM;
    }

    public function isCompanyAdmin()
    {
        return $this->role_name === self::ROLE_ADMIN;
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

}


