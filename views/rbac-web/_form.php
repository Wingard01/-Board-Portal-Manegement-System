<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model yii\rbac\Permission */
/* @var $buttonLabel string */
?>

<div class="permission-form">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

            <div class="mb-3">
                <?= $form->field($model, 'name')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g., manage.posts',
                    'class' => 'form-control'
                ]) ?>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'description')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'e.g., Manage all blog posts',
                    'class' => 'form-control'
                ]) ?>
            </div>

            <div class="d-flex justify-content-end border-top pt-3 mt-4 gap-2">
                <?= Html::submitButton($buttonLabel, ['class' => 'btn btn-outline-primary']) ?>
                <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>
</div>
