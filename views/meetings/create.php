<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Create Meeting';
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="meeting-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

    <?= $form->field($model, 'start_time')->input('datetime-local') ?>

    <?= $form->field($model, 'end_time')->input('datetime-local') ?>

    <?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->dropDownList([
        'scheduled' => 'Scheduled',
        'cancelled' => 'Cancelled',
        'completed' => 'Completed'
    ]) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Create', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
