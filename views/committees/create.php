<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = $model->isNewRecord ? 'Add Committee' : 'Edit Committee';
?>

<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-primary text-white py-3 px-4 rounded-top-3">
            <h3 class="mb-0 fw-bold">
                <i class="fas fa-users-cog me-2"></i><?= Html::encode($this->title) ?>
            </h3>
        </div>

        <div class="card-body p-5">
            <?php $form = ActiveForm::begin([
                'id' => 'committee-form',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                    'options' => ['class' => 'mb-4'],
                    'labelOptions' => ['class' => 'form-label fw-semibold text-dark'],
                    'errorOptions' => ['class' => 'text-danger small mt-1'],
                ],
            ]); ?>

            <!-- Committee Name -->
            <?= $form->field($model, 'name')->textInput([
                'maxlength' => true,
                'class' => 'form-control shadow-sm',
                'placeholder' => 'Enter committee name'
            ]) ?>

            <!-- Description -->
            <?= $form->field($model, 'description')->textarea([
                'rows' => 4,
                'class' => 'form-control shadow-sm',
                'placeholder' => 'Enter committee description'
            ]) ?>

            <!-- Company Selection (superadmin) or hidden for regular users -->
            <?php if (Yii::$app->user->identity->isSuperAdmin()): ?>
                <?= $form->field($model, 'company_id')->dropDownList(
                    $companies,
                    ['prompt' => 'Select Company', 'class' => 'form-select shadow-sm']
                ) ?>
            <?php else: ?>
                <?= $form->field($model, 'company_id')->hiddenInput([
                    'value' => $model->company_id
                ])->label(false) ?>
            <?php endif; ?>

            <!-- Department Selection -->
            <?= $form->field($model, 'department_id')->dropDownList(
                $departments,
                ['prompt' => 'Select Department', 'class' => 'form-select shadow-sm']
            ) ?>

            <!-- Status -->
            <?= $form->field($model, 'status')->dropDownList([
                'Active' => 'Active',
                'Inactive' => 'Inactive',
            ], ['prompt' => 'Select Status', 'class' => 'form-select shadow-sm']) ?>

            <!-- Buttons -->
            <div class="mt-4 d-flex gap-3 flex-wrap">
                <?= Html::submitButton('<i class="fas fa-save me-2"></i>' . ($model->isNewRecord ? 'Save' : 'Update'), [
                    'class' => 'btn btn-primary px-5 py-2 shadow-sm'
                ]) ?>
                <?= Html::a('<i class="fas fa-times me-2"></i>Cancel', ['index'], [
                    'class' => 'btn btn-outline-secondary px-5 py-2 shadow-sm'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
