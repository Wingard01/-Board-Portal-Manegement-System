<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm as Bootstrap5ActiveForm;

/* @var $this yii\web\View */
/* @var $model yii\rbac\Permission */
/* @var $buttonLabel string */
?>

<div class="permission-form">

    <?php $form = Bootstrap5ActiveForm::begin([
        'options' => ['autocomplete' => 'off'],
        'fieldConfig' => ['labelOptions' => ['class' => 'fw-bold']],
    ]); ?>

    <div class="mb-3">
        <?= $form->field($model, 'name')->textInput([
            'placeholder' => 'Enter permission name (e.g., manage.posts)',
        ]) ?>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'description')->textarea([
            'placeholder' => 'Enter permission description',
            'rows' => 4
        ]) ?>
    </div>

    <div class="form-group d-flex mt-3">
        <?= Html::submitButton($buttonLabel, ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php Bootstrap5ActiveForm::end(); ?>

</div>
