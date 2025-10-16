<?php

namespace app\models;

use Yii;
use yii\base\Model;
use app\models\User;

/**
 * ResetPasswordForm form
 */
class ResetPasswordForm extends Model
{
    
    public $password;
    public $password_repeat;
    public $user; // Store the user object
        
    /**
     * Constructor - optionally accept token
     */
    public function __construct($token = null, $config = [])
    {
        if ($token !== null) {
            $this->user = Users::findByPasswordResetToken($token);
            if (!$this->user) {
                throw new \InvalidArgumentException('Invalid or expired password reset token.');
            }
        }
        parent::__construct($config);
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['password', 'password_repeat'], 'required'],
            ['password', 'string', 'min' => 8],
            ['password', 'match', 
                'pattern' => '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/',
                'message' => 'Password must contain at least one uppercase letter, one lowercase letter, one number and one special character.'
            ],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Passwords do not match.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'password' => 'New Password',
            'password_repeat' => 'Confirm New Password',
        ];
    }

    /**
     * Resets password.
     *
     * @return bool if password was reset.
     */
    public function resetPassword()
    {
       
        if (!$this->validate()) {
            return false;
        }
        
        $this->user->setPassword($this->password);
        $this->user->removePasswordResetToken();
        $this->user->generateAuthKey();
        
        return $this->user->save(false);
    }
}