<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add Resolution';
?>

<div class="container mt-4">
    <h3><?= Html::encode($this->title) ?></h3>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'agenda_item_id')->dropDownList($agendaItems, ['prompt' => 'Select an Agenda Item']) ?>

    <?= $form->field($model, 'resolution_text')->textarea(['rows' => 5]) ?>

    <?= $form->field($model, 'status')->dropDownList([
        'proposed' => 'Proposed',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save Resolution', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
