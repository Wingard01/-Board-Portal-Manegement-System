<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Company */
/* @var $form yii\widgets\ActiveForm */
/* @var $disableGroupSelect bool */
?>

<style>
    .form-control:not(textarea),
    .form-select {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }

    textarea.form-control {
        height: auto !important;
        min-height: 100px;
    }

    label {
        font-weight: 700;
        color: #4b4a4a;
    }

    .btn {
        height: 36px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .form-group.d-flex {
        justify-content: flex-start;
        gap: 8px;
    }

    .form-group.d-flex .btn {
        width: 140px;
        text-align: center;
    }

    ::placeholder {
        color: #6c757d !important;
        opacity: 1 !important;
    }

    .group-display-box {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 12px 16px;
        margin-bottom: 20px;
    }

    .group-display-box .group-label {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 4px;
        font-weight: 600;
    }

    .group-display-box .group-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #212529;
        margin: 0;
    }

    .section-divider {
        border-bottom: 2px solid #dee2e6;
        margin: 20px 0 16px 0;
        padding-bottom: 8px;
        font-weight: 600;
        color: #212529;
        font-size: 0.95rem;
    }
</style>

<div class="company-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
        'enableClientValidation' => true,
        'validateOnSubmit' => true,
    ]); ?>

    <!-- Hidden Group ID -->
    <?= $form->field($model, 'group_id')->hiddenInput()->label(false) ?>

    <!-- Display Selected Group -->
    <?php if (!empty($model->group_id)): ?>
        <div class="group-display-box">
            <div class="group-label">
                <i class="fa fa-layer-group"></i> Selected Group
            </div>
            <h5 class="group-name">
                <?php 
                    $group = \app\models\Group::findOne($model->group_id);
                    echo $group ? Html::encode($group->name) : 'Unknown Group';
                ?>
            </h5>
        </div>
    <?php endif; ?>

    <!-- Company Details Section -->
    <div class="section-divider">
        <i class="fa fa-building"></i> Company Details
    </div>

    <!-- Basic Information -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter company name',
                'autofocus' => true
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'registration_number')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter registration number'
            ]) ?>
        </div>
    </div>

    <!-- Tax and Industry -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'tax_id')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter tax ID'
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'industry')->textInput([
                'maxlength' => true,
                'placeholder' => 'e.g., Technology, Finance, Healthcare'
            ]) ?>
        </div>
    </div>

    <!-- Location and Contact -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'headquarters')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter headquarters location'
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'contact_phone')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter contact phone'
            ]) ?>
        </div>
    </div>

    <!-- Email and Website -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'contact_email')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter contact email',
                'type' => 'email'
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'website')->textInput([
                'maxlength' => true,
                'placeholder' => 'https://www.example.com'
            ]) ?>
        </div>
    </div>

    <!-- Logo and Status -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'logo')->fileInput() ?>
            <small class="form-text text-muted">Accepted formats: JPG, PNG, GIF (Max 2MB)</small>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'status')->dropDownList([
                'Active' => 'Active',
                'Inactive' => 'Inactive',
            ], ['prompt' => 'Select Status']) ?>
        </div>
    </div>

    <!-- Size and Incorporation Date -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'size')->textInput([
                'type' => 'number',
                'placeholder' => 'Number of employees',
                'min' => 1
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'incorporation_date')->input('date') ?>
        </div>
    </div>

    <!-- Description -->
    <div class="mb-3">
        <?= $form->field($model, 'description')->textarea([
            'rows' => 4,
            'placeholder' => 'Enter company description...'
        ]) ?>
    </div>

    <!-- Submit Buttons -->
    <div class="form-group d-flex">
        <?= Html::submitButton('<i class="fa fa-save"></i> Save Company', [
            'class' => 'btn btn-outline-primary',
            'id' => 'submit-btn'
        ]) ?>
        <?= Html::a('<i class="fa fa-times"></i> Cancel', ['group/all-groups'], [
            'class' => 'btn btn-outline-secondary'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>