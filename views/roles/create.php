<?php

use yii\bootstrap5\ActiveForm as Bootstrap5ActiveForm;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Create Role';
?>

<style>
    /* Card & Form Header */
    .role-create .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .role-create .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }

    .role-create .icon-circle i {
        color: #000;
        font-size: 10px;
    }

    /* Card */
    .role-create .card {
        border: 0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    /* Double line under header */
    .role-create .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
        position: relative;
    }

    .role-create .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }

    /* Form controls */
    .role-create .form-control,
    .role-create textarea.form-control {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }

    .role-create textarea.form-control {
        min-height: 100px;
    }

    /* Labels */
    .role-create label {
        font-weight: 700;
        color: #4b4a4aff;
        margin-bottom: 4px;
    }

    /* Buttons */
    .role-create .form-group.d-flex {
        justify-content: flex-start;
        gap: 8px;
    }

    .role-create .form-group.d-flex .btn {
        width: 140px;
        text-align: center;
    }

    .role-create .btn-primary {
        background-color: #1a73e8 !important;
        border-color: #1a73e8 !important;
    }

    .role-create .btn-primary:hover {
        background-color: #155ab6 !important;
        border-color: #155ab6 !important;
    }
</style>

<div class="role-create">
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-plus"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>
            <hr class="double-line">

            <?php $form = Bootstrap5ActiveForm::begin([
                'options' => ['autocomplete' => 'off'],
                'fieldConfig' => ['labelOptions' => ['class' => 'fw-bold']],
            ]); ?>

            <!-- Role Name -->
            <div class="mb-3">
                <?= $form->field($model, 'name')->textInput(['placeholder' => 'Enter role name']) ?>
            </div>

            <!-- Role Description -->
            <div class="mb-3">
                <?= $form->field($model, 'description')->textarea([
                    'placeholder' => 'Enter role description',
                    'rows' => 4
                ]) ?>
            </div>

            <!-- Buttons -->
            <div class="form-group d-flex mt-3">
                <?= Html::submitButton('Create Role', ['class' => 'btn btn-outline-primary']) ?>
                <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?php Bootstrap5ActiveForm::end(); ?>
        </div>
    </div>
</div>