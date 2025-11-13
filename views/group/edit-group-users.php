<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $roles array */
/* @var $groupList array */

$this->title = 'Edit Group User';
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'first_name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'last_name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'email')->input('email') ?>
    <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
    
    <?php if (!empty($groupList)) : ?>
        <?= $form->field($model, 'group_id')->dropDownList($groupList, ['prompt' => 'Select Group']) ?>
    <?php endif; ?>

    <?= $form->field($model, 'role_name')->dropDownList($roles, ['prompt' => 'Select Role']) ?>
    <?= $form->field($model, 'password')->passwordInput()->hint('Leave blank to keep current password') ?>

    <?= Html::submitButton('Update', ['class' => 'btn btn-primary']) ?>
    <?= Html::a('Cancel', ['all-group-users', 'group_id' => $model->group_id], ['class' => 'btn btn-default']) ?>

    <?php ActiveForm::end(); ?>

</div>
