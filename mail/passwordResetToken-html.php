<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\User $user */
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Password Reset Request</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            line-height: 1.6; 
            color: black; 
            margin: 0;
            padding: 0;
        }
        .container { 
            max-width: 600px; 
            margin: 0 auto; 
            padding: 20px; 
        }
        .header { 
            background: #1a73e8; 
            color: white; 
            padding: 20px; 
            text-align: center; 
            border-radius: 5px 5px 0 0;
        }
        .content { 
            padding: 30px; 
            background: #f9f9f9; 
            border: 1px solid #ddd;
            border-top: none;
        }
        .button { 
            /* background: #1a73e8;  */
            color: #f9f9f9; 
            padding: 12px 24px; 
            text-decoration: none; 
            border-radius: 5px; 
            display: inline-block;
            margin: 15px 0;
        }
        .footer { 
            padding: 20px; 
            text-align: center; 
            font-size: 12px; 
            color: #666;
            background: #f5f5f5;
            border-radius: 0 0 5px 5px;
            border: 1px solid #ddd;
            border-top: none;
        }
        .url-box {
            background: #eee; 
            padding: 15px; 
            border-radius: 3px;
            word-break: break-all;
            font-size: 14px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Service COPS Board Portal</h1>
            <h2>Password Reset Request</h2>
        </div>
        
        <div class="content">
            <p>Hello <strong><?= Html::encode($user->username) ?></strong>,</p>

            <p>You have requested to reset your password for the Service COPS Board Portal.</p>

            <p>Please click the button below to reset your password:</p>

            <p style="text-align: center;">
                <?= Html::a('Reset Your Password', 
                    Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]),
                    ['class' => 'button']
                ) ?>
            </p>

            <p>If you cannot click the button, copy and paste this URL into your browser:</p>
            <div class="url-box">
                <?= Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]) ?>
            </div>

            <p><strong>Important:</strong> This reset link will expire in 1 hour for security reasons.</p>

            <p>If you did not request a password reset, please ignore this email and your account will remain secure.</p>
        </div>
        
        <div class="footer">
            <p><strong>Service COPS Board Portal</strong><br>
            IT Support: +256 414 597 599<br>
            Email: customerservice@servicecops.com</p>
            <p>&copy; <?= date('Y') ?> Service COPS. All rights reserved.</p>
        </div>
    </div>
</body>
</html>