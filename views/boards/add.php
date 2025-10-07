<?php

use app\models\Company;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Add Board';
?>

<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-2"><i class="fas fa-chess-board"></i> <?= Html::encode($this->title) ?></h3>
                    <p class="text-muted mb-4">Fill in the details below to create a new board for a company</p>

                    <?php $form = ActiveForm::begin([
                        'id' => 'board-form',
                        'options' => ['enctype' => 'multipart/form-data'],
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'company_id')->dropDownList(
                            ArrayHelper::map(Company::find()->all(), 'id', 'name'),
                            ['prompt' => 'Select a Company', 'class' => 'form-select form-select-lg']
                        )->label('Company') ?>
                        <div class="form-text">Select the company this board belongs to</div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'name')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'e.g., Board of Directors, Advisory Board',
                            'class' => 'form-control form-control-lg'
                        ])->label('Board Name') ?>
                        <div class="form-text">Provide a clear and descriptive board name</div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'description')->textarea([
                            'rows' => 4,
                            'placeholder' => 'Describe the board’s responsibilities, roles, and objectives...',
                            'class' => 'form-control'
                        ])->label('Board Description') ?>
                        <div class="form-text">Outline the purpose and main functions of this board</div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top gap-2">
                        <?= Html::a('<i class="fas fa-times"></i> Cancel', ['boards/index'], ['class' => 'btn btn-secondary btn-lg px-4']) ?>
                        <?= Html::submitButton('<i class="fas fa-save"></i> Save Board', ['class' => 'btn btn-primary btn-lg px-4']) ?>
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
