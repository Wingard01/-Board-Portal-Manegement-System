<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="role-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

    <div class="form-group">
    <?= Html::submitButton(
    $model->isNewRecord ? 'Create Role' : 'Update Role',
    ['class' => 'btn btn-primary']
) ?>

        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
