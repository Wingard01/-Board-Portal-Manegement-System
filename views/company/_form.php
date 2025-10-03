<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Company */

$this->title = 'Add Company';
?>

<div class="container-fluid py-5 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2"><?= Html::encode($this->title) ?></h3>
                        <p class="text-muted mb-0">Fill in the details below to register a new company</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'options' => ['enctype' => 'multipart/form-data'],
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <?= $form->field($model, 'name')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'e.g., Wingar Technologies Ltd',
                                'class' => 'form-control form-control-lg',
                            ])->label('Company Name') ?>
                        </div>

                        <div class="col-md-6 mb-4">
                            <?= $form->field($model, 'registration_number')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'e.g., REG-2025-001',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <?= $form->field($model, 'tax_id')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'e.g., TIN-12345678',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                        <div class="col-md-6 mb-4">
                            <?= $form->field($model, 'industry')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'e.g., Technology, Manufacturing, Finance',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <?= $form->field($model, 'headquarters')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'e.g., Kampala, Uganda',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                        <div class="col-md-6 mb-4">
                            <?= $form->field($model, 'contact_phone')->textInput([
                                'maxlength' => true,
                                'placeholder' => '+256 785 380 800',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <?= $form->field($model, 'contact_email')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'info@company.com',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                        <div class="col-md-6 mb-4">
                            <?= $form->field($model, 'website')->textInput([
                                'maxlength' => true,
                                'placeholder' => 'https://company.com',
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'logo')->fileInput(['class' => 'form-control']) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'description')->textarea([
                            'rows' => 4,
                            'placeholder' => 'Provide a short description about the company...',
                            'class' => 'form-control',
                        ]) ?>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <?= $form->field($model, 'size')->textInput([
                                'placeholder' => 'e.g., 50',
                                'class' => 'form-control',
                            ])->label('Company Size (Employees)') ?>
                        </div>
                        <div class="col-md-4 mb-4">
                            <?= $form->field($model, 'incorporation_date')->input('date', [
                                'class' => 'form-control'
                            ]) ?>
                        </div>
                        <div class="col-md-4 mb-4">
                            <?= $form->field($model, 'status')->dropDownList([
                                'Active' => 'Active',
                                'Inactive' => 'Inactive',
                            ], ['class' => 'form-select']) ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary btn-lg me-2']) ?>
                        <?= Html::submitButton('Save Company', [
                            'class' => 'btn btn-primary btn-lg px-4'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

