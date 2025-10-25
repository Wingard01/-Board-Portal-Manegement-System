<?php
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Users */
/* @var $roles array */
/* @var $currentUser app\models\Users */
/* @var $companyName string */

$this->title = 'Add User to ' . $companyName;
?>

<div class="container-fluid py-5 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2"><?= Html::encode($this->title) ?></h3>
                        <p class="text-muted mb-0">Fill in the details below to create a new user for your company</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <!-- Basic Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <?= $form->field($model, 'username')->textInput([
                                    'placeholder' => 'Enter username',
                                    'class' => 'form-control form-control-lg',
                                ]) ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <?= $form->field($model, 'email')->textInput([
                                    'placeholder' => 'Enter email address',
                                    'class' => 'form-control form-control-lg',
                                ]) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <?= $form->field($model, 'phone_number')->textInput([
                                    'placeholder' => 'Enter phone number',
                                    'class' => 'form-control form-control-lg',
                                ]) ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <?= $form->field($model, 'nin')->textInput([
                                    'placeholder' => 'Enter NIN (National ID Number)',
                                    'class' => 'form-control form-control-lg',
                                ]) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Location Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <?= $form->field($model, 'residence')->textInput([
                                    'placeholder' => 'Enter place of residence',
                                    'class' => 'form-control form-control-lg',
                                ]) ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <?= $form->field($model, 'home_district')->textInput([
                                    'placeholder' => 'Enter home district',
                                    'class' => 'form-control form-control-lg',
                                ]) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Next of Kin Information -->
                    <h5 class="mt-4 mb-3 text-primary fw-bold border-bottom pb-2">Next of Kin Details</h5>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <?= $form->field($model, 'next_of_kin_name')->textInput([
                                    'placeholder' => 'Enter next of kin name',
                                    'class' => 'form-control form-control-lg',
                                ]) ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <?= $form->field($model, 'next_of_kin_phone')->textInput([
                                    'placeholder' => 'Enter next of kin phone number',
                                    'class' => 'form-control form-control-lg',
                                ]) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Company and Role Information -->
                    <h5 class="mt-4 mb-3 text-primary fw-bold border-bottom pb-2">Company & Role Information</h5>
                    
                    <!-- Company Display (Readonly for Company Admin) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-2">Company</label>
                        <input type="text" class="form-control form-control-lg"
                            value="<?= Html::encode($companyName) ?>" readonly>
                        <div class="form-text">
                            <small class="text-muted">User will be automatically added to your company.</small>
                        </div>
                        <?= $form->field($model, 'company_id')->hiddenInput(['value' => $currentUser->company_id])->label(false) ?>
                    </div>

                    <!-- Role Selection -->
                    <div class="mb-4">
                        <?= $form->field($model, 'role_name')->dropDownList(
                            $roles,
                            [
                                'prompt' => 'Select Role',
                                'class' => 'form-select form-select-lg',
                            ]
                        )->label('Assign Role') ?>
                        <div class="form-text">
                            <small class="text-muted">Select the appropriate role for this user within your company.</small>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <?= $form->field($model, 'password')->passwordInput([
                            'placeholder' => 'Enter password',
                            'class' => 'form-control form-control-lg',
                        ]) ?>
                        <div class="form-text">
                            <small class="text-muted">Password must be at least 6 characters long.</small>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a(
                            '<i class="mdi mdi-arrow-left"></i> Cancel',
                            ['index'],
                            ['class' => 'btn btn-secondary btn-lg me-2']
                        ) ?>
                        <?= Html::submitButton(
                            '<i class="mdi mdi-account-plus"></i> Create User', 
                            ['class' => 'btn btn-primary btn-lg px-4']
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>