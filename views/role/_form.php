<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\AuthItem */
/* @var $buttonLabel string */
?>

<div class="auth-item-form">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <?php $form = ActiveForm::begin(['options' => ['class' => 'formprocess']]); ?>

            <div class="mb-3">
                <?= $form->field($model, 'name')->textInput([
                    'maxlength' => true,
                    'placeholder' => $model->type == 1 ? 'e.g., admin' : 'e.g., manage.posts',
                    'class' => 'form-control',
                ])->label($model->type == 1 ? 'Role Name' : 'Permission Name') ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'description')->textarea([
                    'rows' => 4,
                    'placeholder' => $model->type == 1 ? 'e.g., Administrator role' : 'e.g., Manage all blog posts',
                    'class' => 'form-control',
                ]) ?>
            </div>

            <div class="d-flex justify-content-end border-top pt-3 mt-4 gap-2">
                <?= Html::submitButton($buttonLabel ?? ($model->isNewRecord ? 'Create' : 'Update'), ['class' => 'btn btn-outline-primary']) ?>
                <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<style>
.form-control:not(textarea) {
    height: 32px !important;
    padding: 4px 8px !important;
    font-size: 0.9rem;
}
textarea.form-control {
    height: auto !important;
    min-height: 100px;
}
::placeholder {
    color: #6c757d !important;
    opacity: 1 !important;
}
</style>