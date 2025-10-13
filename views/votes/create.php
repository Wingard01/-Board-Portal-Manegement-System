<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $model->isNewRecord ? 'Add Vote' : 'Update Vote';
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="votes-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'agenda_item_id')->dropDownList(
        \yii\helpers\ArrayHelper::map($agendaItems, 'id', 'title'),
        ['prompt' => 'Select Agenda Item']
    ) ?>

    <?= $form->field($model, 'user_id')->dropDownList(
        \yii\helpers\ArrayHelper::map($users, 'id', 'username'),
        ['prompt' => 'Select User']
    ) ?>

    <?= $form->field($model, 'vote')->dropDownList([
        'Yes' => 'Yes',
        'No' => 'No',
        'Abstain' => 'Abstain'
    ], ['prompt' => 'Select Vote']) ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Add Vote' : 'Update Vote', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
