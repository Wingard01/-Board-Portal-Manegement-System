<?php
use app\models\Departments;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Committee */
/* @var $form yii\widgets\ActiveForm */
/* @var $companyName string */
/* @var $departments array */

$user = Yii::$app->user->identity;

// Get company name for current user
$companyName = $user->company ? $user->company->name : '';

// Get departments for dropdown (example)
$departments = Departments::find()
    ->where(['company_id' => $user->company_id])
    ->select(['name', 'id'])
    ->indexBy('id')
    ->column();
?>

<div class="committee-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <!-- Row 1: Company (readonly) + Committee Name -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'company_id')->textInput([
                'value' => $companyName,
                'readonly' => true,
                'class' => 'form-control'
            ])->label('Company') ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'name')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter committee name'
            ]) ?>
        </div>
    </div>

    <!-- Row 2: Department + Status -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'department_id')->dropDownList(
                $departments,
                ['prompt' => 'Select Department', 'class' => 'form-select']
            ) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'status')->dropDownList([
                'Active' => 'Active',
                'Inactive' => 'Inactive',
            ], ['prompt' => 'Select Status', 'class' => 'form-select']) ?>
        </div>
    </div>

    <!-- Row 3: Description -->
    <div class="mb-3">
        <?= $form->field($model, 'description')->textarea([
            'rows' => 3,
            'placeholder' => 'Describe the committee’s responsibilities, roles, and objectives...'
        ]) ?>
    </div>

    <!-- Row 4: Buttons -->
    <div class="form-group d-flex gap-2">
        <?= Html::submitButton($model->isNewRecord ? 'Save Committee' : 'Update Committee', ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
