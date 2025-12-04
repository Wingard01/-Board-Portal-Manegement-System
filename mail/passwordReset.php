<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\User $user */
?>
<h2>Password Reset Request</h2>

<p>Hello <?= Html::encode($user->username ?? $user->email) ?>,</p>

<p>You have requested to reset your password for <?= Yii::$app->name ?>.</p>

<p>Please click the link below to reset your password:</p>

<p><?= Html::a('Reset Password', Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token])) ?></p>

<p>If you cannot click the link, copy and paste this URL into your browser:</p>
<p><?= Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]) ?></p>

<p>This link will expire in 1 hour.</p>

<p>If you did not request a password reset, please ignore this email.</p>

<hr>
<p>This is an automated message from <?= Yii::$app->name ?>.</p>