<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\ActionItems */
/* @var $agendaItems app\models\AgendaItems[] */
?>

<h3><?= Html::encode($model->isNewRecord ? 'Add Action Item' : 'Update Action Item') ?></h3>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>

<?= $form->field($model, 'agenda_item_id')->dropDownList(
    \yii\helpers\ArrayHelper::map($agendaItems, 'id', 'title'),
    ['prompt' => 'Select Agenda Item (optional)']
) ?>

<?= $form->field($model, 'assigned_to')->dropDownList(
    \yii\helpers\ArrayHelper::map(\app\models\Users::find()->all(), 'id', 'username'),
    ['prompt' => 'Assign to user']
) ?>

<?= $form->field($model, 'status')->dropDownList([
    'pending' => 'Pending',
    'in_progress' => 'In Progress',
    'completed' => 'Completed'
]) ?>

<?= $form->field($model, 'due_date')->input('date') ?>

<div class="form-group">
    <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
