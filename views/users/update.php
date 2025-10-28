<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use app\models\Company;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $roles array */

$this->title = 'Update User';
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$user = Yii::$app->user->identity;
$companyList = ArrayHelper::map(Company::find()->all(), 'id', 'name');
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

    .form-header i {
        font-size: 1.1rem;
        color: rgb(10, 12, 14);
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
        font-size: 10px;
        color: #000;
    }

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

    /* Validation styles */
    .has-error .help-block {
        color: #d93025 !important;
        font-size: 0.85rem;
        margin-top: 2px;
    }

    .has-error .form-control {
        border-color: #d93025 !important;
        box-shadow: none !important;
    }

    /* Red alert for validation summary */
    .alert-danger {
        background-color: #f8d7da !important;
        border-color: #f5c2c7 !important;
        color: #842029 !important;
        padding: 10px 15px;
        border-radius: 6px;
        font-size: 0.9rem;
    }
</style>

<div class="user-update">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-edit"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <hr class="double-line">

            <div class="user-form">
                <?php $form = ActiveForm::begin([
                    'enableClientValidation' => true,
                    'enableAjaxValidation' => false,
                ]); ?>

                <!-- Validation Summary -->
                <?= $form->errorSummary($model, [
                    'class' => 'alert alert-danger',
                    'header' => '<strong>Please fix the following errors:</strong>',
                ]) ?>

                <!-- Row 1: Username + Email -->
                <div class="row mb-2">
                    <div class="col-md-6">
                        <?= $form->field($model, 'username')->textInput([
                            'placeholder' => 'Enter username',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'email')->input('email', [
                            'placeholder' => 'Enter email',
                            'required' => true
                        ]) ?>
                    </div>
                </div>

                <!-- Row 2: Company + Role -->
                <div class="row mb-2">
                    <div class="col-md-6">
                        <?php if (Yii::$app->user->can('superadmin')): ?>
                            <?= $form->field($model, 'company_id')->dropDownList(
                                $companyList,
                                ['prompt' => 'Select Company', 'required' => true]
                            ) ?>
                        <?php else: ?>
                            <?= $form->field($model, 'company_id')->textInput([
                                'value' => $user->company ? $user->company->name : '',
                                'readonly' => true
                            ])->label('Company') ?>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'role_name')->dropDownList(
                            ArrayHelper::map($roles, 'name', 'name'),
                            ['prompt' => 'Select Role', 'required' => true]
                        ) ?>
                    </div>
                </div>

                <!-- Row 3: Phone + NIN -->
                <div class="row mb-2">
                    <div class="col-md-6">
                        <?= $form->field($model, 'phone_number')->textInput([
                            'placeholder' => 'Enter phone number',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'nin')->textInput([
                            'placeholder' => 'Enter NIN (National ID Number)',
                            'required' => true
                        ]) ?>
                    </div>
                </div>

                <!-- Row 4: Residence + Home District -->
                <div class="row mb-2">
                    <div class="col-md-6">
                        <?= $form->field($model, 'residence')->textInput([
                            'placeholder' => 'Enter place of residence',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'home_district')->textInput([
                            'placeholder' => 'Enter home district',
                            'required' => true
                        ]) ?>
                    </div>
                </div>

                <!-- Next of Kin -->
                <h5 class="mt-3 mb-2 text-primary fw-bold">Next of Kin Details</h5>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <?= $form->field($model, 'next_of_kin_name')->textInput([
                            'placeholder' => 'Enter next of kin name',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'next_of_kin_phone')->textInput([
                            'placeholder' => 'Enter next of kin phone',
                            'required' => true
                        ]) ?>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <?= $form->field($model, 'password_hash')->hiddenInput()->label(false) ?>
                </div>


                <!-- Buttons -->
                <div class="form-group d-flex">
                    <?= Html::submitButton(
                        'Update User',
                        ['class' => 'btn btn-outline-primary']
                    ) ?>
                    <?= Html::a('Cancel', ['all-users'], ['class' => 'btn btn-outline-secondary']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>