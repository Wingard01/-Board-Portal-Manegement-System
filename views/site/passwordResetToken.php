<!-- <?php
/* use yii\helpers\Html; */

/** @var yii\web\View $this */
/** @var app\models\User $user */
?>
<h2>Password Reset Request</h2>

<p>Hello < ?= Html::encode($user->username) ?>,</p>

<p>You have requested to reset your password for the Service COPS Board Portal.</p>

<p>Please click the link below to reset your password:</p>

<p>< ?= Html::a('Reset Your Password', 
    Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token])
) ?></p>

<p>If you cannot click the link, copy and paste this URL into your browser:</p>
<p><?= Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]) ?></p>

<p>This link will expire in 1 hour.</p>

<p>If you did not request a password reset, please ignore this email.</p>

<hr>
<p>Service COPS Board Portal<br>
IT Support: +256 414 597 599<br>
Email: customerservice@servicecops.com</p> -->
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\PasswordResetRequestForm $model */

$this->title = 'Request Password Reset';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-request-password-reset">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please fill out your email. A link to reset your password will be sent there.</p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>

                <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Send', ['class' => 'btn btn-primary']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>