<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Company */

$this->title = 'Add Company';
?>

<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-2"><i class="fas fa-building"></i> <?= Html::encode($this->title) ?></h3>
                    <p class="text-muted mb-4">Fill in the details below to register a new company</p>

                    <?php $form = ActiveForm::begin([
                        'options' => ['enctype' => 'multipart/form-data'],
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'placeholder' => 'e.g., Wingar Technologies Ltd']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'registration_number')->textInput(['maxlength' => true, 'placeholder' => 'e.g., REG-2025-001']) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'tax_id')->textInput(['maxlength' => true, 'placeholder' => 'e.g., TIN-12345678']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'industry')->textInput(['maxlength' => true, 'placeholder' => 'e.g., Technology, Manufacturing, Finance']) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'headquarters')->textInput(['maxlength' => true, 'placeholder' => 'e.g., Kampala, Uganda']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'contact_phone')->textInput(['maxlength' => true, 'placeholder' => '+256 785 380 800']) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'contact_email')->textInput(['maxlength' => true, 'placeholder' => 'info@company.com']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'website')->textInput(['maxlength' => true, 'placeholder' => 'https://company.com']) ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'logo')->fileInput(['class' => 'form-control']) ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'description')->textarea([
                            'rows' => 4,
                            'placeholder' => 'Provide a short description about the company...'
                        ]) ?>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <?= $form->field($model, 'size')->textInput(['placeholder' => 'e.g., 50'])->label('Company Size (Employees)') ?>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($model, 'incorporation_date')->input('date') ?>
                        </div>
                        <div class="col-md-4">
                            <?= $form->field($model, 'status')->dropDownList([
                                'Active' => 'Active',
                                'Inactive' => 'Inactive',
                            ], ['class' => 'form-select']) ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top gap-2">
                        <?= Html::a('<i class="fas fa-times"></i> Cancel', ['index'], ['class' => 'btn btn-secondary btn-lg px-4']) ?>
                        <?= Html::submitButton('<i class="fas fa-save"></i> Save Company', ['class' => 'btn btn-primary btn-lg px-4']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Optional inline style for card and form controls -->
<style>
    .card { border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .form-control, .form-select { border-radius: 6px; border: 1px solid #d1d5db; padding: 0.6rem 0.75rem; transition: 0.2s; }
    .form-control:focus, .form-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59,130,246,0.2); }
    .btn { border-radius: 6px; font-weight: 500; display: inline-flex; align-items: center; gap: 0.5rem; transition: 0.2s; }
    .btn-primary { background-color: #2563eb; color: #fff; border: none; }
    .btn-primary:hover { background-color: #1d4ed8; transform: translateY(-1px); }
    .btn-secondary { background-color: #6b7280; color: #fff; border: none; }
    .btn-secondary:hover { background-color: #4b5563; transform: translateY(-1px); }
</style>
