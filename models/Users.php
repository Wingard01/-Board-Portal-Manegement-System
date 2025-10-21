<?php
namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * Users model
 *
 * @property int $id
 * @property string $username
 * @property string $email
 * @property string $password_hash
 * @property string|null $auth_key
 * @property string|null $password_reset_token
 * @property int|null $role_id
 * @property int|null $status
 * @property string|null $created_at
 * @property string|null $updated_at
 */
class Users extends \yii\db\ActiveRecord implements IdentityInterface
{
    public $password; // virtual field for new password
    public $password_confirmation; // virtual field
    public $role;
   
    public static function tableName()
    {
        return 'users';
    }

    public function rules()
    {
        return [
            [['username', 'email'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['username'], 'string', 'max' => 50],
            [['email'], 'string', 'max' => 100],
            [['password_hash', 'auth_key', 'password_reset_token'], 'string', 'max' => 255],
            [['role_id', 'status'], 'integer'],
            [['email'], 'unique'],
            [['username'], 'unique'],
            ['password', 'string', 'min' => 6],
            ['password_confirmation', 'compare', 'compareAttribute' => 'password', 'message' => "Passwords don't match"],
        // New fields
        [['phone_number', 'residence', 'home_district', 'next_of_kin_name', 'next_of_kin_phone', 'nin'], 'string', 'max' => 255],
        [['phone_number', 'next_of_kin_phone'], 'match', 'pattern' => '/^[0-9+\-\s]+$/', 'message' => 'Invalid phone number.'],
        
        [['username', 'email', 'phone_number', 'password_hash', 'company_id'], 'safe'],
        [['company_id'], 'integer'],
    ];

    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'email' => 'Email',
            'password_hash' => 'Password',
            'password' => 'Password',
            'password_confirmation' => 'Confirm Password',
            'role_id' => 'Role',
            'status' => 'Status',
            'password_reset_token' => 'Password Reset Token',
            'auth_key' => 'Auth Key',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'phone_number' => 'Phone Number',
            'residence' => 'Place of Residence',
            'home_district' => 'Home District',
            'next_of_kin_name' => 'Next of Kin Name',
            'next_of_kin_phone' => 'Next of Kin Phone',
            'nin' => 'National ID (NIN)',
            'company_id' => 'Company',
        ];
    }

    /* IdentityInterface */
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public static function findByPasswordResetToken($token)
    {
        return static::findOne(['password_reset_token' => $token]);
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

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (!empty($this->password)) {
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            }
            if ($this->isNewRecord && empty($this->auth_key)) {
                $this->auth_key = Yii::$app->security->generateRandomString();
            }
            return true;
        }
        return false;
    }

    /* ======================
       Password reset helpers
    ====================== */

    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    /* ======================
       RBAC helpers
    ====================== */

    public function getRoles()
    {
        return Yii::$app->authManager->getRolesByUser($this->id);
    }

    public function hasRole($roleName)
    {
        return Yii::$app->authManager->getAssignment($roleName, $this->id) !== null;
    }

    public function getCompany()
{
    return $this->hasOne(\app\models\Company::class, ['id' => 'company_id']);
}

public function getCompanyName()
{
    return $this->company ? $this->company->name : 'N/A';
}
}
