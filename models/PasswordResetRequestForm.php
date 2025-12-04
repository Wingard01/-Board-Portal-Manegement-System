<?php

namespace app\models;

use Yii;
use yii\base\Model;
use app\models\User;

class PasswordResetRequestForm extends Model
{
    public $email;

    public function rules()
    {
        return [
            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 
                'exist', 
                'targetClass' => User::class, 
                'message' => 'No user found with this email.'
            ],
        ];
    }

    public function sendEmail()
    {
        $user = User::findOne(['email' => $this->email]);
        if (!$user) return false;

        $user->generatePasswordResetToken();

        if (!$user->save(false)) return false;

        return Yii::$app->mailer
            ->compose('passwordResetToken', ['user' => $user])
            ->setFrom([Yii::$app->params['adminEmail'] => Yii::$app->name])
            ->setTo($this->email)
            ->setSubject('Password reset for ' . Yii::$app->name)
            ->send();
    }
}
