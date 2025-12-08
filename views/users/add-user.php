<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\bootstrap5\ActiveForm as Bootstrap5ActiveForm;
use app\models\Company;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $roles array */

$this->title = 'Add User';
$companyList = ArrayHelper::map(Company::find()->all(), 'id', 'name');
$isSuperAdmin = ($currentUser && $currentUser->role === 'superadmin');
?>

<style>
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
        position: relative;
    }

    .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }

    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }

    .icon-circle i {
        color: #000;
        font-size: 10px;
    }

    .form-control:not(textarea),
    .form-select {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }

    textarea.form-control {
        min-height: 100px;
    }

    label {
        font-weight: 700;
        color: #4b4a4aff;
        margin-bottom: 4px;
    }

    ::placeholder {
        color: #6c757d !important;
    }

    .btn-lg {
        height: 36px !important;
        padding: 4px 14px !important;
        font-size: 0.85rem !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .form-group.d-flex {
        justify-content: flex-start;
        gap: 8px;
    }

    .form-group.d-flex .btn {
        width: 140px;
        text-align: center;
    }
</style>


<div class="user-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-plus"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <hr class="double-line">

            <?php $form = Bootstrap5ActiveForm::begin([
                'options' => ['autocomplete' => 'off'],
                'enableAjaxValidation' => false,
                'enableClientValidation' => true,
                'fieldConfig' => ['labelOptions' => ['class' => 'fw-bold']],
            ]); ?>

            <?php if ($model->hasErrors()): ?>
                <div class="alert alert-danger">
                    <?= $form->errorSummary($model); ?>
                </div>
            <?php endif; ?>
            
            <!-- First + Last Name -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'first_name')->textInput(['placeholder' => 'Enter first name']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'last_name')->textInput(['placeholder' => 'Enter last name']) ?>
                </div>
            </div>

            <!-- Username + Email -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'username')->textInput(['placeholder' => 'Enter username']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'email')->textInput(['placeholder' => 'Enter email']) ?>
                </div>
            </div>

            <!-- Phone + NIN -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'phone_number')->textInput(['placeholder' => 'Enter phone number']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'nin')->textInput(['placeholder' => 'Enter NIN']) ?>
                </div>
            </div>

            <!-- Residence + District -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'residence')->textInput(['placeholder' => 'Enter residence']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'home_district')->textInput(['placeholder' => 'Enter home district']) ?>
                </div>
            </div>

            <!-- Next of Kin -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'next_of_kin_name')->textInput(['placeholder' => 'Enter next of kin name']) ?>
                </div>
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'next_of_kin_phone')->textInput(['placeholder' => 'Enter next of kin phone']) ?>
                </div>
            </div>

            <!-- Company + Role -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?php if ($isSuperAdmin): ?>

                        <!-- Hide company_id completely for superadmin -->
                        <?= $form->field($model, 'company_id')->hiddenInput(['value' => null])->label(false) ?>

                    <?php else: ?>

                        <!-- Company users must select or be assigned a company -->
                        <?= $form->field($model, 'company_id')->dropDownList(
                            $companyList,
                            ['prompt' => 'Select Company']
                        )->label('Company') ?>

                    <?php endif; ?>

                </div>

                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'role_name')->dropDownList(
                        ArrayHelper::map($roles, 'name', 'name'),
                        ['prompt' => 'Select Role']
                    )->label('Assign Role') ?>
                </div>
            </div>

             <!-- Gender -->
             <div class="row">
                <?= $form->field($model, 'gender')->dropDownList([
                    'Male' => 'Male',
                    'Female' => 'Female',
                    'Other' => 'Other',
                ], ['prompt' => 'Select Gender']) ?>
            </div>

            <!-- Password + Confirm Password -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'password')->passwordInput([
                        'placeholder' => 'Enter password',
                        'autocomplete' => 'new-password'
                    ]) ?>
                </div>

                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'password_confirmation')->passwordInput([
                        'placeholder' => 'Confirm password'
                    ]) ?>
                </div>
            </div>

            <!-- Buttons -->
            <div class="form-group d-flex mt-3">
                <?= Html::submitButton('Create User', ['class' => 'btn btn-outline-primary']) ?>

                <?= Html::a(
                    'Cancel',
                    Yii::$app->request->referrer ?: ['all-users'],
                    ['class' => 'btn btn-outline-secondary']
                ) ?>
            </div>

            <?php Bootstrap5ActiveForm::end(); ?>
        </div>
    </div>
</div>