<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add Vote';
?>

<div class="votes-form container mt-4">

    <h3><?= Html::encode($this->title) ?></h3>

    <?php $form = ActiveForm::begin(); ?>

    <!-- Agenda Items Dropdown -->
    <?= $form->field($model, 'agenda_item_id')->dropDownList(
        $agendaItems,
        ['prompt' => 'Select Agenda Item']
    ) ?>

    <!-- Users Dropdown -->
    <?= $form->field($model, 'user_id')->dropDownList(
        $users,
        ['prompt' => 'Select User']
    ) ?>

    <!-- Vote Selection -->
    <?= $form->field($model, 'vote')->dropDownList([
        'Yes' => 'Yes',
        'No' => 'No',
        'Abstain' => 'Abstain'
    ], ['prompt' => 'Select Vote']) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Save Vote', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['index', 'meeting_id' => $meeting->id], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
