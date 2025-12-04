<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $model->isNewRecord ? 'Add Resolution' : 'Update Resolution';
?>

<div class="container mt-4">
    <h3><?= Html::encode($this->title) ?></h3>

    <?php $form = ActiveForm::begin(); ?>

    <!-- Agenda Item Dropdown -->
    <?= $form->field($model, 'agenda_item_id')->dropDownList(
        $agendaItems,
        ['prompt' => 'Select an Agenda Item']
    ) ?>

    <!-- Resolution Text -->
    <?= $form->field($model, 'resolution_text')->textarea(['rows' => 5]) ?>

    <!-- Status Dropdown -->
    <?= $form->field($model, 'status')->dropDownList([
        'proposed' => 'Proposed',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ]) ?>

    <!-- Priority Dropdown -->
    <?= $form->field($model, 'priority')->dropDownList([
        'Normal' => 'Normal',
        'Urgent' => 'Urgent',
    ]) ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Save Resolution', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Cancel', ['meetings/view', 'id' => $meeting->id], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
