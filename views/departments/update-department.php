<?php

use app\models\Company;
use app\models\Users;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Departments */

$this->title = 'Update Department: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Departments List', 'url' => ['all-departments']];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="container-fluid py-5 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2"><?= Html::encode($this->title) ?></h3>
                        <p class="text-muted mb-0">Edit the details below to update the department</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'name')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'e.g., Human Resources, Finance, IT',
                            'class' => 'form-control form-control-lg',
                        ])->label('Department Name') ?>
                        <div class="form-text">
                        Choose the department this member will belong to
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'description')->textarea([
                            'rows' => 4,
                            'placeholder' => 'Describe the department’s purpose, responsibilities, and scope...',
                            'class' => 'form-control',
                        ])->label('Department Description') ?>
                        <div class="form-text">
                            Include any relevant information about its role in the company
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'company_id')->dropDownList(
                            \yii\helpers\ArrayHelper::map(\app\models\Company::find()->all(), 'id', 'name'),
                            ['prompt' => 'Select Company', 'class' => 'form-select form-select-lg']
                        )->label('Company') ?>
                        <div class="form-text">
                            Assign the department to a company
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'department_head')->dropDownList(
                            ArrayHelper::map(Users::find()->all(), 'id', 'username'),
                            ['prompt' => 'Select Department Head', 'class' => 'form-select form-select-lg']
                        )->label('Department Head') ?>
                        <div class="form-text">
                            Optionally assign a department manager
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['all-departments'], [
                            'class' => 'btn btn-secondary btn-lg me-2'
                        ]) ?>
                        <?= Html::submitButton(
                            '<i class="bi bi-pencil-square me-2 text-white"></i> Update Department',
                            ['class' => 'btn btn-primary btn-lg px-4', 'encode' => false]
                        ) ?>
                    </div>


                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>