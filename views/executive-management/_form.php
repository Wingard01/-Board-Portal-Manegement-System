<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\ExecutiveManagement;

/* @var $this yii\web\View */
/* @var $model app\models\ExecutiveManagement */
/* @var $form yii\widgets\ActiveForm */
/* @var $companyList array */
/* @var $usersList array */
/* @var $executivesList array */
/* @var $boardsList array */
/* @var $departmentsList array */

$user = Yii::$app->user->identity;
$isSuperAdmin = ($user->role === 'superadmin');

// Register JavaScript for dynamic dropdowns
$this->registerJs("
// URLs for AJAX calls
var getUsersUrl = '" . Url::to(['executive-management/get-users']) . "';
var getBoardsUrl = '" . Url::to(['executive-management/get-boards']) . "';
var getDepartmentsUrl = '" . Url::to(['executive-management/get-departments']) . "';

// When company changes (superadmin only)
$('#executivemanagement-company_id').change(function() {
    var companyId = $(this).val();
    
    // Clear all dependent dropdowns
    $('#executivemanagement-user_id').html('<option value=\"\">-- Select User --</option>');
    $('#executivemanagement-reports_to_user_id').html('<option value=\"\">Reports to Board of Directors</option>');
    $('#executivemanagement-reports_to_board_id').html('<option value=\"\">-- Select Board --</option>');
    $('#executivemanagement-department_id').html('<option value=\"\">-- Select Department --</option>');
    
    if (!companyId) {
        return;
    }
    
    // Load users
    $.ajax({
        url: getUsersUrl,
        type: 'GET',
        data: {company_id: companyId},
        dataType: 'json',
        success: function(data) {
            var options = '<option value=\"\">-- Select User --</option>';
            $.each(data.users, function(index, user) {
                options += '<option value=\"' + user.id + '\">' + user.text + '</option>';
            });
            $('#executivemanagement-user_id').html(options);
        }
    });
    
    // Load boards
    $.ajax({
        url: getBoardsUrl,
        type: 'GET',
        data: {company_id: companyId},
        dataType: 'json',
        success: function(data) {
            var options = '<option value=\"\">-- Select Board --</option>';
            $.each(data.boards, function(index, board) {
                options += '<option value=\"' + board.id + '\">' + board.text + '</option>';
            });
            $('#executivemanagement-reports_to_board_id').html(options);
        }
    });
    
    // Load departments
    $.ajax({
        url: getDepartmentsUrl,
        type: 'GET',
        data: {company_id: companyId},
        dataType: 'json',
        success: function(data) {
            var options = '<option value=\"\">-- Select Department --</option>';
            $.each(data.departments, function(index, dept) {
                options += '<option value=\"' + dept.id + '\">' + dept.text + '</option>';
            });
            $('#executivemanagement-department_id').html(options);
        }
    });
});

// Position change handler (hide/show CEO restrictions)
$('#executivemanagement-position').change(function() {
    var position = $(this).val();
    if (position === 'CEO') {
        $('#executivemanagement-reports_to_user_id').val('').prop('disabled', true);
        $('.field-executivemanagement-reports_to_user_id').find('.hint-block').html('<em>CEO reports directly to the Board</em>');
    } else {
        $('#executivemanagement-reports_to_user_id').prop('disabled', false);
        $('.field-executivemanagement-reports_to_user_id').find('.hint-block').html('Leave empty if reporting directly to the Board');
    }
});

// Trigger on page load
$('#executivemanagement-position').trigger('change');
");
?>

<style>
.executive-form-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.section-title {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #3498db;
}
.form-hint {
    font-size: 0.85rem;
    color: #6c757d;
    font-style: italic;
}
.current-user-info {
    background: #e3f2fd;
    padding: 15px;
    border-radius: 6px;
    border-left: 4px solid #2196f3;
}
</style>

<div class="executive-management-form">
    <div class="page-header">
        <h1>
            <i class="fas fa-user-tie"></i>
            <?= $model->isNewRecord ? 'Appoint Executive' : 'Update Executive' ?>
        </h1>
    </div>

    <div class="panel panel-default">
        <div class="panel-body">
            <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

            <?php if (!$model->isNewRecord): ?>
                <!-- Show current executive info -->
                <div class="current-user-info mb-4">
                    <h5><i class="fas fa-info-circle"></i> Current Executive</h5>
                    <p class="mb-1">
                        <strong>Name:</strong> 
                        <?php 
                            if ($model->user) {
                                $fullName = trim($model->user->first_name . ' ' . $model->user->last_name);
                                echo Html::encode(!empty($fullName) ? $fullName : $model->user->username);
                            } else {
                                echo 'Unknown';
                            }
                        ?>
                    </p>
                    <p class="mb-1">
                        <strong>Email:</strong> <?= Html::encode($model->user->email ?? '') ?>
                    </p>
                    <p class="mb-0">
                        <strong>Current Position:</strong> 
                        <span class="badge badge-primary"><?= Html::encode($model->getPositionLabel()) ?></span>
                    </p>
                </div>
            <?php endif; ?>

            <!-- Section 1: Basic Information -->
            <div class="executive-form-section">
                <h4 class="section-title">
                    <i class="fas fa-user"></i> Basic Information
                </h4>

                <div class="row">
                    <?php if ($isSuperAdmin && $model->isNewRecord): ?>
                        <!-- Company selection (superadmin only) -->
                        <div class="col-md-6">
                            <?= $form->field($model, 'company_id')->dropDownList(
                                $companyList,
                                ['prompt' => '-- Select Company --', 'class' => 'form-control']
                            )->label('Company <span class="text-danger">*</span>') ?>
                        </div>
                    <?php elseif (!$model->isNewRecord): ?>
                        <!-- Show company (read-only for update) -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Company</label>
                                <p class="form-control-static">
                                    <?= Html::encode($model->company->name ?? 'N/A') ?>
                                </p>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Hidden company field for non-superadmin -->
                        <?= $form->field($model, 'company_id')->hiddenInput()->label(false) ?>
                    <?php endif; ?>

                    <?php if ($model->isNewRecord): ?>
                        <!-- User selection (create only) -->
                        <div class="col-md-6">
                            <?= $form->field($model, 'user_id')->dropDownList(
                                ArrayHelper::map($usersList, 'id', function($user) {
                                    $fullName = trim($user->first_name . ' ' . $user->last_name);
                                    $displayName = !empty($fullName) ? $fullName : $user->username;
                                    return $displayName . ' (' . $user->email . ')';
                                }),
                                ['prompt' => '-- Select User --', 'class' => 'form-control']
                            )->label('User <span class="text-danger">*</span>')->hint('Select user to appoint as executive') ?>
                        </div>
                    <?php endif; ?>

                    <!-- Position -->
                    <div class="col-md-6">
                        <?= $form->field($model, 'position')->dropDownList(
                            ExecutiveManagement::getPositions(),
                            ['prompt' => '-- Select Position --', 'class' => 'form-control']
                        )->label('Position <span class="text-danger">*</span>') ?>
                    </div>
                </div>

                <?php if (!$model->isNewRecord): ?>
                    <div class="row">
                        <div class="col-md-6">
                            <?= $form->field($model, 'is_active')->checkbox(['label' => 'Active']) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Section 2: Reporting Structure -->
            <div class="executive-form-section">
                <h4 class="section-title">
                    <i class="fas fa-sitemap"></i> Reporting Structure
                </h4>

                <div class="row">
                    <!-- Reports To (Executive) -->
                    <div class="col-md-6">
                        <?= $form->field($model, 'reports_to_user_id')->dropDownList(
                            ArrayHelper::map($executivesList, 'user_id', function($exec) {
                                $fullName = trim($exec->user->first_name . ' ' . $exec->user->last_name);
                                $displayName = !empty($fullName) ? $fullName : $exec->user->username;
                                return $displayName . ' (' . $exec->position . ')';
                            }),
                            ['prompt' => 'Reports to Board of Directors', 'class' => 'form-control']
                        )->hint('Leave empty if reporting directly to the Board') ?>
                    </div>

                    <!-- Reports To Board -->
                    <div class="col-md-6">
                        <?= $form->field($model, 'reports_to_board_id')->dropDownList(
                            ArrayHelper::map($boardsList, 'id', 'name'),
                            ['prompt' => '-- Select Board --', 'class' => 'form-control']
                        )->hint('Which board this executive reports to') ?>
                    </div>
                </div>

                <div class="row">
                    <!-- Primary Department -->
                    <div class="col-md-6">
                        <?= $form->field($model, 'department_id')->dropDownList(
                            ArrayHelper::map($departmentsList, 'id', 'name'),
                            ['prompt' => '-- Select Department --', 'class' => 'form-control']
                        )->hint('Primary department this executive oversees') ?>
                    </div>
                </div>
            </div>

            <!-- Section 3: Appointment Details -->
            <div class="executive-form-section">
                <h4 class="section-title">
                    <i class="fas fa-calendar-alt"></i> Appointment Details
                </h4>

                <div class="row">
                    <!-- Appointment Date -->
                    <div class="col-md-6">
                        <?= $form->field($model, 'appointment_date')->input('date', [
                            'class' => 'form-control',
                            'max' => date('Y-m-d')
                        ])->label('Appointment Date <span class="text-danger">*</span>') ?>
                    </div>

                    <!-- Term End Date -->
                    <div class="col-md-6">
                        <?= $form->field($model, 'term_end_date')->input('date', [
                            'class' => 'form-control',
                            'min' => date('Y-m-d')
                        ])->hint('Leave empty for indefinite term') ?>
                    </div>
                </div>

                <div class="row">
                    <!-- Responsibilities -->
                    <div class="col-md-12">
                        <?= $form->field($model, 'responsibilities')->textarea([
                            'rows' => 6,
                            'class' => 'form-control',
                            'placeholder' => 'Enter key responsibilities and areas of oversight...'
                        ])->hint('Describe the executive\'s key responsibilities and duties') ?>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-group d-flex gap-2 mt-4">
                <?= Html::submitButton(
                    '<i class="fas fa-check"></i> ' . ($model->isNewRecord ? 'Appoint Executive' : 'Update Executive'),
                    ['class' => 'btn btn-primary btn-lg']
                ) ?>
                <?= Html::a(
                    '<i class="fas fa-times"></i> Cancel',
                    $model->isNewRecord ? ['index'] : ['view', 'id' => $model->id],
                    ['class' => 'btn btn-secondary btn-lg']
                ) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>