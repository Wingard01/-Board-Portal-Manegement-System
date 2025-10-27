<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use app\models\Company;

$user = Yii::$app->user->identity;

// Superadmin can select company, else show readonly company
$companyList = ArrayHelper::map(Company::find()->all(), 'id', 'name');
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <!-- Row 1: Username + Email -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'username')->textInput([
                'placeholder' => 'Enter username'
            ]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'email')->textInput([
                'placeholder' => 'Enter email'
            ]) ?>
        </div>
    </div>

    <!-- Row 2: Company + Role -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?php if (Yii::$app->user->can('superadmin')): ?>
                <?= $form->field($model, 'company_id')->dropDownList(
                    $companyList,
                    ['prompt' => 'Select Company']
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
                ['prompt' => 'Select Role']
            ) ?>
        </div>
    </div>

    <!-- Row 3: Status + Phone -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'status')->dropDownList([
                'Active' => 'Active',
                'Inactive' => 'Inactive',
            ], ['prompt' => 'Select Status']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'phone_number')->textInput(['placeholder' => 'Enter phone number']) ?>
        </div>
    </div>

    <!-- Row 4: Residence + Home District -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'residence')->textInput(['placeholder' => 'Enter place of residence']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'home_district')->textInput(['placeholder' => 'Enter home district']) ?>
        </div>
    </div>

    <!-- NIN -->
    <div class="mb-2">
        <?= $form->field($model, 'nin')->textInput(['placeholder' => 'Enter NIN (National ID Number)']) ?>
    </div>

    <!-- Next of Kin -->
    <h5 class="mt-3 mb-2 text-primary fw-bold">Next of Kin Details</h5>
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'next_of_kin_name')->textInput(['placeholder' => 'Enter next of kin name']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'next_of_kin_phone')->textInput(['placeholder' => 'Enter next of kin phone']) ?>
        </div>
    </div>

    <!-- Password -->
    <div class="mb-3">
        <?= $form->field($model, 'password_hash')->passwordInput(['placeholder' => 'Enter password']) ?>
    </div>

    <!-- Buttons -->
    <div class="form-group d-flex gap-2">
        <?= Html::submitButton($model->isNewRecord ? 'Create User' : 'Update User', ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('Cancel', ['all-users'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
