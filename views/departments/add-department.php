<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Departments */
/* @var $companies array */
/* @var $users array */

$this->title = 'Add Department';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2"><i class="fas fa-building"></i> <?= Html::encode($this->title) ?></h3>
                        <p class="text-muted mb-0">Fill in the details below to create a new department under a company</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'id' => 'add-department-form',
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                            'inputOptions' => ['class' => 'form-control form-control-lg'],
                        ]
                    ]); ?>

                    <!-- Company -->
                    <div class="mb-4">
                        <?= $form->field($model, 'company_id')->dropDownList(
                            $companies,
                            [
                                'prompt' => Yii::$app->user->identity->isSuperAdmin() ? 'Select a Company' : null,
                                'disabled' => !Yii::$app->user->identity->isSuperAdmin(),
                                'class' => 'form-select form-select-lg'
                            ]
                        )->label('Company') ?>
                        <div class="form-text text-muted">Choose the company this department will belong to</div>
                    </div>

                    <!-- Department Name -->
                    <div class="mb-4">
                        <?= $form->field($model, 'name')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'e.g., Human Resources, Finance, IT',
                        ])->label('Department Name') ?>
                        <div class="form-text text-muted">Provide a clear and descriptive name for the department</div>
                    </div>

                    <!-- Department Description -->
                    <div class="mb-4">
                        <?= $form->field($model, 'description')->textarea([
                            'rows' => 4,
                            'placeholder' => 'Describe the department’s responsibilities, scope, and objectives...',
                        ])->label('Department Description') ?>
                        <div class="form-text text-muted">Outline the purpose and main functions of this department</div>
                    </div>

                    <!-- Department Head -->
                    <div class="mb-4">
                        <?= $form->field($model, 'department_head')->dropDownList(
                            $users,
                            ['prompt' => 'Select Department Head', 'class' => 'form-select form-select-lg']
                        )->label('Department Head') ?>
                        <div class="form-text text-muted">Assign a department head (can be changed later if needed)</div>
                    </div>

                    <!-- Form Buttons -->
                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['all-departments'], [
                            'class' => 'btn btn-secondary btn-lg me-2'
                        ]) ?>
                        <?= Html::submitButton('Add Department', [
                            'class' => 'btn btn-primary btn-lg px-4'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card { background-color: #fff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
.form-control, .form-select { border-radius: 6px; border: 1px solid #d1d5db; padding: 0.6rem 0.75rem; transition: 0.2s; }
.form-control:focus, .form-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 2px rgba(59,130,246,0.2); outline: none; }
.btn { display: inline-flex; align-items: center; gap: 0.5rem; font-weight: 500; border-radius: 6px; padding: 0.5rem 1.2rem; transition: 0.2s; }
.btn-primary { background-color: #2563eb; color: #fff; border: none; }
.btn-primary:hover { background-color: #1d4ed8; transform: translateY(-1px); }
.btn-secondary { background-color: #6b7280; color: #fff; border: none; }
.btn-secondary:hover { background-color: #4b5563; transform: translateY(-1px); }
.form-text { font-size: 0.875rem; color: #6b7280; }
</style>
