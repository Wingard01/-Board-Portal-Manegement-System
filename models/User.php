<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\rbac\Role;
use yii\web\IdentityInterface;
use yii\web\UploadedFile;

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
 * @property string $first_name
 * @property string $last_name
 * @property string $phone
 * @property string $profile_picture
 * @property string $bio
 * @property string $phone_number
 * @property string $residence
 * @property string $home_district
 * @property string $next_of_kin_name
 * @property string $next_of_kin_phone
 * @property string $nin
 * @property string $role_name
 * @property string $role_level
 */
class User extends ActiveRecord implements IdentityInterface
{
    const ROLE_SUPERADMIN = 1;
    const ROLE_GROUP_CEO = 2;
    const ROLE_COMPANY_CEO = 3;
    const ROLE_GROUP_BM = 4;
    const ROLE_COMPANY_BM = 5;
    const ROLE_ADMIN = 6;

    // Virtual fields
    public $password;
    public $password_confirmation;
    public $current_password;
    public $new_password;
    public $confirm_password;
    public $role;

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
            [['username', 'password_hash', 'auth_key', 'email'], 'string', 'max' => 255],
            [['username', 'email'], 'unique'],
            [['role_id', 'company_id', 'branch_id'], 'integer'],
            
            // Profile fields
            [['first_name', 'last_name', 'phone', 'profile_picture'], 'string', 'max' => 255],
            [['bio'], 'string'],
            [['phone_number', 'residence', 'home_district', 'next_of_kin_name', 'next_of_kin_phone', 'nin'], 'string', 'max' => 255],
            [['role_name', 'role_level'], 'string', 'max' => 50],
            ['profile_picture', 'file', 'extensions' => 'png, jpg, jpeg', 'maxSize' => 2 * 1024 * 1024],
            // Password rules
            ['password', 'string', 'min' => 6],
            ['password_confirmation', 'compare', 'compareAttribute' => 'password', 'message' => "Passwords don't match"],
            
            // Password change rules
            [['current_password', 'new_password', 'confirm_password'], 'required', 'on' => 'changePassword'],
            ['new_password', 'string', 'min' => 6, 'on' => 'changePassword'],
            ['confirm_password', 'compare', 'compareAttribute' => 'new_password', 'on' => 'changePassword'],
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
            'auth_key' => 'Auth Key',
            'access_token' => 'Access Token',
            'role_id' => 'Role ID',
            'company_id' => 'Company',
            
            
            // Profile labels
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'phone' => 'Phone',
            'profile_picture' => 'Profile Picture',
            'bio' => 'Bio',
            'phone_number' => 'Phone Number',
            'residence' => 'Residence',
            'home_district' => 'Home District',
            'next_of_kin_name' => 'Next of Kin Name',
            'next_of_kin_phone' => 'Next of Kin Phone',
            'nin' => 'NIN',
            'role_name' => 'Role Name',
            'role_level' => 'Role Level',
            
            // Virtual fields
            'password' => 'Password',
            'password_confirmation' => 'Confirm Password',
            'current_password' => 'Current Password',
            'new_password' => 'New Password',
            'confirm_password' => 'Confirm New Password',
        ];
    }

    // public function scenarios()
    // {
    //     $scenarios = parent::scenarios();
    //     $scenarios['changePassword'] = ['current_password', 'new_password', 'confirm_password'];
    //     return $scenarios;
    // }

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

    public static function findByPasswordResetToken($token)
    {
        return static::findOne(['password_reset_token' => $token]);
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

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (!empty($this->password)) {
                $this->setPassword($this->password);
            }
            if ($this->isNewRecord && empty($this->auth_key)) {
                $this->generateAuthKey();
            }
            return true;
        }
        return false;
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin()
    {
        return $this->role_id == self::ROLE_SUPERADMIN || $this->role_name === 'superadmin';
    }

    /**
     * Check if user is group CEO
     */
    public function isGroupCeo()
    {
        return $this->role_id == self::ROLE_GROUP_CEO || $this->role_name === 'GroupCEO';
    }

    // /**
    //  * Check if user is company CEO
    //  */
    public function isCompanyCeo()
    {
        return $this->role_id == self::ROLE_COMPANY_CEO || $this->role_name === 'CompanyCEO';
    }

    // /**
    //  * Check if user is group board member
    //  */
    public function isGroupBoardMember()
    {
        return $this->role_id == self::ROLE_GROUP_BM || $this->role_name === 'GroupBM';
    }

    // /**
    //  * Check if user is company board member
    //  */
    public function isCompanyBoardMember()
    {
        return $this->role_id == self::ROLE_COMPANY_BM || $this->role_name === 'CompanyBM';
    }

    /**
     * Check if user is company admin
     */
    public function isCompanyAdmin()
    {
        return $this->role_id == self::ROLE_ADMIN || $this->role_name === 'admin';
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
    public function setPassword($password)
{
    $this->password = Yii::$app->security->generatePasswordHash($password);
}
public function generatePasswordResetToken()
{
    $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
}
public function removePasswordResetToken()
{
    $this->password_reset_token = null;
}
    // Profile picture methods
   public function uploadProfilePicture($file)
    {
        if ($file instanceof UploadedFile) {
            $fileName = Yii::$app->security->generateRandomString() . '.' . $file->extension;
            $path = Yii::getAlias('@webroot/uploads/profile-pictures/' . $fileName);
            if (!is_dir(dirname($path))) mkdir(dirname($path), 0755, true);

            if ($file->saveAs($path)) {
                if ($this->profile_picture && file_exists(Yii::getAlias('@webroot/uploads/profile-pictures/' . $this->profile_picture))) {
                    unlink(Yii::getAlias('@webroot/uploads/profile-pictures/' . $this->profile_picture));
                }
                $this->profile_picture = $fileName;
                return true;
            }
        }
        return false;

    }

    public function getFullName()
    {
        return trim($this->first_name . ' ' . $this->last_name) ?: $this->username;
    }

    public function validateCurrentPassword($attribute, $params)
    {
        if (!$this->validatePassword($this->current_password)) {
            $this->addError($attribute, 'Current password is incorrect.');
        }
    }

    // RBAC methods
    public function getRoles()
    {
        return Yii::$app->authManager->getRolesByUser($this->id);
    }

    public function hasRole($roleName)
    {
        return Yii::$app->authManager->getAssignment($roleName, $this->id) !== null;
    }

    public function isRole($roleName)
    {
        return $this->role_name === $roleName;
    }

    public function isLevel($level)
    {
        return $this->role_level === $level;
    }
    public function getProfilePictureUrl()
{
    if ($this->profile_picture) {
        return Yii::getAlias('@web/uploads/profile-pictures/') . $this->profile_picture;
    }
    return Yii::getAlias('@web/uploads/profile-pictures/avatar.png');
}


// 


public function scenarios()
{
    $scenarios = parent::scenarios();
    $scenarios['profileUpdate'] = ['first_name', 'last_name', 'username', 'email', 'phone', 'bio', 'profile_picture'];
    return $scenarios;
}


public function isBranch(): bool
{
    if (!$this->company_id) {
        return false;
    }

    $company = \app\models\Company::findOne($this->company_id);
    return $company && $company->parent_id !== null;
}





}