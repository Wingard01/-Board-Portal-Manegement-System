<?php

namespace app\models;

use Yii;
use yii\behaviors\BlameableBehavior;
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
class Users extends \yii\db\ActiveRecord
{
    public $password; // virtual field for new password
    public $password_confirmation; // virtual field
    public $role;
    public $new_password;

    const ROLE_SUPERADMIN = 'superadmin';    // Group admin
    const ROLE_GROUP_CEO = 'GroupCEO';     // CEO at group level
    const ROLE_COMPANY_CEO = 'CompanyCEO';   // CEO at company level
    const ROLE_GROUP_BM = 'GroupBM';      // Board member at group level
    const ROLE_COMPANY_BM = 'CompanyBM';    // Board member at company level
    const ROLE_ADMIN = 'admin';        // Company admin

    // Level constants (optional for hierarchy)
    const LEVEL_GROUP = 'group';
    const LEVEL_COMPANY = 'company';
    const LEVEL_BOARD = 'board';

    public static function tableName()
    {
        return 'users';
    }

    public function rules()
    {
        return [
            [['username', 'email', 'first_name', 'last_name'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['username'], 'string', 'max' => 50],
            [['email'], 'string', 'max' => 100],
            [['password_hash', 'auth_key', 'password_reset_token'], 'string', 'max' => 255],
            [['role_id'], 'integer'],
            [['email'], 'unique'],
            [['username'], 'unique'],
            ['password', 'string', 'min' => 6],
            ['password_confirmation', 'compare', 'compareAttribute' => 'password', 'on' => ['add-user', 'update'], 'message' => "Passwords don't match"],
            // New fields
            [['phone_number', 'residence', 'home_district', 'next_of_kin_name', 'next_of_kin_phone', 'nin'], 'string', 'max' => 255],
            [['phone_number', 'next_of_kin_phone'], 'match', 'pattern' => '/^[0-9+\-\s]+$/', 'message' => 'Invalid phone number.'],

            [['username', 'email', 'phone_number', 'company_id'], 'safe'],
            [['company_id'], 'integer'],

            ['gender', 'string', 'max' => 10],

            [['role_name', 'role_level'], 'string', 'max' => 50],
            [['role_name'], 'required'],
            [['profile_picture', 'first_name', 'last_name', 'phone'], 'string', 'max' => 255],
            [['bio'], 'string'],
            ['password', 'required', 'on' => 'add-user'],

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
            'gender' => 'Gender',
            'updated_at' => 'Updated At',
            'phone_number' => 'Phone Number',
            'residence' => 'Place of Residence',
            'home_district' => 'Home District',
            'next_of_kin_name' => 'Next of Kin Name',
            'next_of_kin_phone' => 'Next of Kin Phone',
            'nin' => 'National ID (NIN)',
            'company_id' => 'Company',
            // Add to attributeLabels()
            'first_name' => 'First Name',
            'last_name' => 'Last Name',

            'profile_picture' => 'Profile Picture',
            'bio' => 'Bio',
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

    public function getCompanies()
    {
        // If a user can belong to multiple companies via a pivot table
        return $this->hasMany(\app\models\Company::class, ['id' => 'company_id'])
            ->viaTable('user_companies', ['user_id' => 'id']);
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



    /**
     * Get the role level for a role name
     */
    public function getRoleLevel($roleName)
    {
        switch ($roleName) {
            case Users::ROLE_SUPERADMIN:
                return 1;
            case Users::ROLE_ADMIN:
                return 2;
            case Users::ROLE_GROUP_CEO:
                return 3;
            case Users::ROLE_COMPANY_CEO:
                return 4;
            case Users::ROLE_COMPANY_BM:
                return 5;
            case Users::ROLE_GROUP_CEO:
                return 6;
            default:
                return null;
        }
    }

    /**ll
     * Get group_id for a role (if you have groups)
     */
    public function getGroupIdForRole($roleName)
    {
        switch ($roleName) {
            case Users::ROLE_SUPERADMIN:
                return null;
            case Users::ROLE_ADMIN:
                return null;
            case Users::ROLE_GROUP_CEO:
                return null; // maybe you want to assign a specific group
            case Users::ROLE_COMPANY_BM:
                return null;
            case Users::ROLE_COMPANY_CEO:
                /** @var \app\models\Users $currentUser */
                $currentUser = Yii::$app->user->identity;
                return $currentUser->company_id ?? null;

            default:
                return null;
        }
    }

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }
    // Add this method for profile picture upload
    public function uploadProfilePicture($file)
    {
        if ($file) {
            $fileName = Yii::$app->security->generateRandomString() . '.' . $file->extension;
            $filePath = Yii::getAlias('@webroot/uploads/profile-pictures/') . $fileName;

            if ($file->saveAs($filePath)) {
                // Delete old profile picture if exists
                if ($this->profile_picture && file_exists(Yii::getAlias('@webroot/uploads/profile-pictures/') . $this->profile_picture)) {
                    unlink(Yii::getAlias('@webroot/uploads/profile-pictures/') . $this->profile_picture);
                }

                $this->profile_picture = $fileName;
                return true;
            }
        }
        return false;
    }

    // Add method to get full profile picture URL
    public function getProfilePictureUrl()
    {
        if ($this->profile_picture) {
            return Yii::getAlias('@web/uploads/profile-pictures/') . $this->profile_picture;
        }
        return Yii::getAlias('@web/assets/images/faces/face28.png'); // default image
    }

    // Add method to get full name
    public function getFullName()
    {
        return trim($this->first_name . ' ' . $this->last_name) ?: $this->username;
    }

    public function getGroup()
    {
        return $this->hasOne(\app\models\Group::class, ['id' => 'group_id']);
    }

    public function isBranch(): bool
    {
        if (!$this->company_id) {
            return false;
        }

        $company = \app\models\Company::findOne($this->company_id);
        return $company && $company->parent_id !== null;
    }

    public function behaviors()
    {
        return [
            [
                'class' => BlameableBehavior::class,
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
        ];
    }
}




// Add to your Users model rules()
