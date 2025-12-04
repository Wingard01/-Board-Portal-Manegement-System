<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add Agenda Item to ' . $meeting->title;
?>

<h3><?= Html::encode($this->title) ?></h3>

<div class="agenda-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
    <?= $form->field($model, 'priority')->dropDownList([
        1 => 'Low',
        2 => 'Medium',
        3 => 'High',
    ], ['prompt' => 'Select Priority']) ?>
    <?= $form->field($model, 'status')->dropDownList([
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'completed' => 'Completed'
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index', 'meeting_id' => $meeting->id], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
