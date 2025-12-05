<?php
/** @var yii\web\View $this */
/** @var app\models\User $user */
?>
Password Reset Request - Service COPS Board Portal

Hello <?= $user->username ?>,

You have requested to reset your password for the Service COPS Board Portal.

Please visit the following link to reset your password:

<?= Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]) ?>

This link will expire in 1 hour.

If you did not request a password reset, please ignore this email.

---
Service COPS Board Portal
IT Support: +256 414 597 599
Email: customerservice@servicecops.com