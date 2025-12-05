<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm as Bootstrap5ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Departments */
/* @var $companies array */
/* @var $users array */

$this->title = 'Add Department';
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
        position: relative;
    }

    .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }

    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }

    .icon-circle i {
        color: #000;
        font-size: 10px;
    }

    .form-control:not(textarea),
    .form-select {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }

    textarea.form-control {
        min-height: 100px;
    }

    label {
        font-weight: 700;
        color: #4b4a4aff;
        margin-bottom: 4px;
    }

    ::placeholder {
        color: #6c757d !important;
    }

    .btn-lg {
        height: 36px !important;
        padding: 4px 14px !important;
        font-size: 0.85rem !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .form-group.d-flex {
        justify-content: flex-start;
        gap: 8px;
    }

    .form-group.d-flex .btn {
        width: 140px;
        text-align: center;
    }
</style>

<div class="department-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-building"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <hr class="double-line">

            <?php $form = Bootstrap5ActiveForm::begin([
                'id' => 'add-department-form',
                'options' => ['autocomplete' => 'off'],
                'fieldConfig' => ['labelOptions' => ['class' => 'fw-bold']],
            ]); ?>

            <!-- Company -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <?php if (Yii::$app->user->identity->isSuperAdmin()): ?>
                        <?= $form->field($model, 'company_id')->dropDownList(
                            $companies,
                            ['prompt' => 'Select a Company', 'id' => 'company-select']
                        )->label('Company') ?>
                    <?php else: ?>
                        <?= $form->field($model, 'company_id')->dropDownList(
                            $companies,
                            ['disabled' => true, 'id' => 'company-select']
                        )->label('Company') ?>
                    <?php endif; ?>
                </div>

                <!-- Department Head -->
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'department_head')->dropDownList(
                        $users,
                        ['prompt' => 'Select Department Head', 'id' => 'department-head-select']
                    )->label('Department Head') ?>
                </div>
            </div>

            <!-- Department Name -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <?= $form->field($model, 'name')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'e.g., Human Resources, Finance, IT',
                    ])->label('Department Name') ?>
                </div>
            </div>

            <!-- Department Description -->
            <div class="row">
                <div class="col-md-12 mb-3">
                    <?= $form->field($model, 'description')->textarea([
                        'rows' => 4,
                        'placeholder' => 'Describe the department responsibilities, scope, and objectives...',
                    ])->label('Department Description') ?>
                </div>
            </div>

            <!-- Buttons -->
            <div class="form-group d-flex mt-3">
                <?= Html::submitButton('Add Department', ['class' => 'btn btn-outline-primary']) ?>

                <?= Html::a(
                    'Cancel',
                    Yii::$app->request->referrer ?: ['all-departments'],
                    ['class' => 'btn btn-outline-secondary']
                ) ?>
            </div>

            <?php Bootstrap5ActiveForm::end(); ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Function to load users based on selected company
    function loadUsersByCompany(companyId) {
        if (!companyId) {
            $('#department-head-select').html('<option value="">Select Department Head</option>');
            return;
        }

        $.ajax({
            url: '<?= yii\helpers\Url::to(['departments/get-company-users']) ?>',
            type: 'GET',
            data: { company_id: companyId },
            dataType: 'json',
            success: function(data) {
                var options = '<option value="">Select Department Head</option>';
                $.each(data, function(id, name) {
                    options += '<option value="' + id + '">' + name + '</option>';
                });
                $('#department-head-select').html(options);
            },
            error: function() {
                alert('Error loading users. Please try again.');
            }
        });
    }

    // On company change
    $('#company-select').on('change', function() {
        var companyId = $(this).val();
        loadUsersByCompany(companyId);
    });

    // Load users on page load if company is already selected
    var initialCompanyId = $('#company-select').val();
    if (initialCompanyId) {
        loadUsersByCompany(initialCompanyId);
    }
});
</script>