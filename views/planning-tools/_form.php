<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Company;
use app\models\Departments;
use app\models\BoardMembers;

/* @var $this yii\web\View */
/* @var $model app\models\PlanningTools */
/* @var $form yii\widgets\ActiveForm */

// Load dropdown data
$allCompanies = Company::find()->all();
$allDepartments = Departments::find()->all();
$allBoardMembers = BoardMembers::find()->joinWith(['user', 'board'])->all();

$boardMemberOptions = [];
foreach ($allBoardMembers as $member) {
    if ($member->user) {
        $boardMemberOptions[$member->id] =
            $member->user->username . ($member->board ? ' - ' . $member->board->name : '');
    }
}
?>

<div class="planning-tools-form">

    <?php $form = ActiveForm::begin([
        'id' => 'planning-tools-form',
        'options' => ['data-pjax' => true],
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{hint}\n{error}",
            'options' => ['class' => 'mb-3'],
            'labelOptions' => ['class' => 'form-label'],
            'errorOptions' => ['class' => 'text-danger small'],
        ],
    ]); ?>

    <!-- Title -->
    <?= $form->field($model, 'title')->textInput([
        'maxlength' => true,
        'class' => 'form-control',
        'placeholder' => 'Enter planning tool title'
    ])->label('Planning Tool Title') ?>

    <!-- Description -->
    <?= $form->field($model, 'description')->textarea([
        'rows' => 3,
        'class' => 'form-control',
        'placeholder' => 'Enter detailed description of the planning tool...'
    ])->label('Description') ?>

    <!-- Date Range -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'start_date')->input('date', [
                'class' => 'form-control'
            ])->label('Start Date') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'end_date')->input('date', [
                'class' => 'form-control'
            ])->label('End Date') ?>
        </div>
    </div>

    <!-- Company and Department on same row -->
    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'company_id')->dropDownList(
                ArrayHelper::map($allCompanies, 'id', 'name'),
                ['prompt' => 'Select company', 'class' => 'form-select']
            )->label('Company') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'department_id')->dropDownList(
                ArrayHelper::map($allDepartments, 'id', 'name'),
                ['prompt' => 'Select department (optional)', 'class' => 'form-select']
            )->label('Department') ?>
        </div>
    </div>

    <!-- Board Member -->
    <?= $form->field($model, 'board_member_id')->dropDownList(
        $boardMemberOptions,
        ['prompt' => 'Select board member (optional)', 'class' => 'form-select']
    )->label('Board Member') ?>

    <!-- Status -->
    <!-- < ?= $form->field($model, 'status')->dropDownList([
        'Pending' => 'Pending',
        'In Progress' => 'In Progress',
        'Completed' => 'Completed'
    ], [
        'prompt' => 'Select status',
        'class' => 'form-select'
    ])->label('Status') ?> -->

    <!-- Buttons -->
    <div class="form-group mt-4 d-flex gap-2">
        <?= Html::submitButton(
            $model->isNewRecord ? 'Create Tool' : 'Update Tool',
            ['class' => 'btn btn-primary px-4']
        ) ?>
        <?= Html::a('Cancel', ['all-tools'], ['class' => 'btn btn-outline-secondary px-4']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>