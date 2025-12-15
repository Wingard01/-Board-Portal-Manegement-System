<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="management-committee-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput([
    'maxlength' => true,
    'placeholder' => 'Full Committee Name (e.g. Audit & Risk Committee, Executive Committee)',
]) ?>

<?= $form->field($model, 'type')->textInput([
    'maxlength' => true,
    'placeholder' => 'Short Code  (e.g. AUDIT, FIN, HR, EXCO)',
]) ?>

<?= $form->field($model, 'description')->textarea([
    'rows' => 6,
    'placeholder' => 'Brief description of this committee’s purpose and responsibilities...',
]) ?>


    <div class="form-group">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Create Committee' : 'Update Committee',
            ['class' => 'btn btn-primary']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>



