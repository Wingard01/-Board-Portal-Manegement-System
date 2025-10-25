<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Company;
use app\models\Departments;
use app\models\BoardMembers;

/* @var $this yii\web\View */
/* @var $model app\models\PlanningTools */

$this->title = 'Add Planning Tool (System)';
$this->params['breadcrumbs'][] = ['label' => 'All Planning Tools', 'url' => ['all-tools']];
$this->params['breadcrumbs'][] = $this->title;

// Pre-load all data
$allCompanies = Company::find()->all();
$allDepartments = Departments::find()->all();

// Load board members with user information
$allBoardMembers = BoardMembers::find()
    ->joinWith(['user'])
    ->all();

// Create options for board members dropdown
$boardMemberOptions = [];
foreach ($allBoardMembers as $member) {
    if ($member->user) {
        $boardMemberOptions[$member->id] = $member->user->username . 
            ($member->board ? ' - ' . $member->board->name : '');
    }
}
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="mdi mdi-tools me-2"></i>Add Planning Tool (System)</h4>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <!-- Basic Information -->
                    <div class="mb-4">
                        <?= $form->field($model, 'title')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'Enter planning tool title',
                            'class' => 'form-control form-control-lg',
                        ]) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'description')->textarea([
                            'rows' => 4,
                            'placeholder' => 'Enter detailed description of the planning tool...',
                            'class' => 'form-control form-control-lg',
                        ]) ?>
                    </div>

                    <!-- Date Range -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <?= $form->field($model, 'start_date')->input('date', [
                                'class' => 'form-control form-control-lg',
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'end_date')->input('date', [
                                'class' => 'form-control form-control-lg',
                            ]) ?>
                        </div>
                    </div>

                    <!-- Company Selection -->
                    <div class="mb-4">
                        <?= $form->field($model, 'company_id')->dropDownList(
                            ArrayHelper::map($allCompanies, 'id', 'name'),
                            [
                                'prompt' => 'Select Company',
                                'class' => 'form-select form-select-lg',
                            ]
                        ) ?>
                    </div>

                    <!-- Department Selection -->
                    <div class="mb-4">
                        <?= $form->field($model, 'department_id')->dropDownList(
                            ArrayHelper::map($allDepartments, 'id', 'name'),
                            [
                                'prompt' => 'Select Department (optional)',
                                'class' => 'form-select form-select-lg',
                            ]
                        ) ?>
                    </div>

                    <!-- Board Member Selection -->
                    <div class="mb-4">
                        <?= $form->field($model, 'board_member_id')->dropDownList(
                            $boardMemberOptions,
                            [
                                'prompt' => 'Select Board Member (optional)',
                                'class' => 'form-select form-select-lg',
                            ]
                        ) ?>
                        <div class="form-text">
                            <small class="text-muted">Select a board member to assign this planning tool to.</small>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <?= $form->field($model, 'status')->dropDownList([
                            'Pending' => 'Pending',
                            'In Progress' => 'In Progress',
                            'Completed' => 'Completed',
                        ], [
                            'prompt' => 'Select Status',
                            'class' => 'form-select form-control-lg',
                        ]) ?>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a(
                            '<i class="mdi mdi-arrow-left me-2"></i> Cancel',
                            ['all-tools'],
                            ['class' => 'btn btn-secondary btn-lg me-2']
                        ) ?>
                        <?= Html::submitButton(
                            '<i class="mdi mdi-tools me-2"></i> Create Planning Tool', 
                            ['class' => 'btn btn-primary btn-lg px-4']
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-control-lg, .form-select-lg {
    border-radius: 0.5rem;
    border: 1px solid #dee2e6;
}

.form-control-lg:focus, .form-select-lg:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
</style>