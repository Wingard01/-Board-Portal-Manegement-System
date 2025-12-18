<?php
/** @var $this yii\web\View */
/** @var $user app\models\Users */
/** @var $password string */
?>

<h3>Hello <?= htmlspecialchars($user->first_name) ?>,</h3>

<p>Your account on <strong>Service COPS Board Portal</strong> has been created.</p>

<p>Here are your login credentials:</p>
<ul>
    <li><strong>Email:</strong> <?= htmlspecialchars($user->email) ?></li>
    <li><strong>Password:</strong> <?= htmlspecialchars($password) ?></li>
</ul>

<p>Please <a href="<?= Yii::$app->urlManager->createAbsoluteUrl(['site/index']) ?>">login here</a> and change your password after first login.</p>

<p>Regards,<br>Service COPS Team</p>
