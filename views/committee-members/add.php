<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add Committee Member';
?>

<div class="container mt-4">
    <h2><?= Html::encode($this->title) ?></h2>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'committee_id')->dropDownList($committees, ['prompt' => 'Select Committee']) ?>
    <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Select User']) ?>
    <!-- < ?= $form->field($model, 'role_id')->dropDownList($roles, ['prompt' => 'Select Role']) ?> -->

    <div class="form-group mt-3">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
