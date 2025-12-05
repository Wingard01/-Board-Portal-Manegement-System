<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Meetings */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="meeting-form">

    <?php $form = ActiveForm::begin([
        'id' => 'meeting-form',
        'options' => ['data-pjax' => true],
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{hint}\n{error}",
            'options' => ['class' => 'mb-3'],
            'labelOptions' => ['class' => 'form-label'],
            'errorOptions' => ['class' => 'text-danger small'],
        ],
    ]); ?>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'title')->textInput([
                'maxlength' => true,
                'class' => 'form-control',
                'placeholder' => 'Enter meeting title'
            ])->label('Meeting Title') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'location')->textInput([
                'maxlength' => true,
                'class' => 'form-control',
                'placeholder' => 'Enter meeting location (e.g., Conference Room A)'
            ])->label('Location') ?>
        </div>
    </div>

    <?= $form->field($model, 'description')->textarea([
        'rows' => 4,
        'class' => 'form-control',
        'placeholder' => 'Describe the meeting purpose'
    ])->label('Description') ?>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'start_time')->input('datetime-local', [
                'class' => 'form-control'
            ])->label('Start Time') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'end_time')->input('datetime-local', [
                'class' => 'form-control'
            ])->label('End Time') ?>
        </div>
    </div>

    <!-- < ?= $form->field($model, 'status')->dropDownList([
        'scheduled' => 'Scheduled',
        'cancelled' => 'Cancelled',
        'completed' => 'Completed'
    ], [
        'class' => 'form-select',
        'prompt' => 'Select status'
    ])->label('Status') ?> -->

    <div class="form-group mt-4 d-flex gap-2">
        <?= Html::submitButton('Create Meeting', ['class' => 'btn btn-primary px-4']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary px-4']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
