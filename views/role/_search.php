<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\ItemSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="auth-item-search">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => ['class' => 'formprocess'],
    ]); ?>

    <?= $form->field($model, 'name')->textInput(['placeholder' => 'Search by name']) ?>
    <?= $form->field($model, 'description')->textInput(['placeholder' => 'Search by description']) ?>
    <?= $form->field($model, 'type')->dropDownList([1 => 'Role', 2 => 'Permission'], ['prompt' => 'Select Type']) ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>