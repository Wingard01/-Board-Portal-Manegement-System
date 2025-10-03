<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Companies;
use app\models\Users;

/* @var $this yii\web\View */
/* @var $model app\models\Departments */

$this->title = 'Add Department';

// Prepare dropdown data
$companies = ArrayHelper::map(Companies::find()->all(), 'id', 'name');
$users = ArrayHelper::map(Users::find()->all(), 'id', 'username');

?>

<div class="container-fluid py-5 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2"><?= Html::encode($this->title) ?></h3>
                        <p class="text-muted mb-0">Fill in the details below to create a new department under a company
                        </p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'company_id')->dropDownList(
                            $companies,
                            ['prompt' => 'Select a Company', 'class' => 'form-select form-select-lg']
                        )->label('Company') ?>
                        <div class="form-text">
                            Choose the company this department will belong to
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'name')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'e.g., Human Resources, Finance, IT',
                            'class' => 'form-control form-control-lg',
                        ])->label('Department Name') ?>
                        <div class="form-text">
                            Provide a clear and descriptive name for the department
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'description')->textarea([
                            'rows' => 4,
                            'placeholder' => 'Describe the department’s responsibilities, scope, and objectives...',
                            'class' => 'form-control',
                        ])->label('Department Description') ?>
                        <div class="form-text">
                            Outline the purpose and main functions of this department
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'department_head')->dropDownList(
                            $users,
                            ['prompt' => 'Select Department Head', 'class' => 'form-select form-select-lg']
                        )->label('Department Head') ?>
                        <div class="form-text">
                            Assign a department head (can be changed later if needed)
                        </div>
                    </div>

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