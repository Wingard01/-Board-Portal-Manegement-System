<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add Department Member';
?>

<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-3">
        <!-- Card Header -->
        <div class="card-header bg-primary text-white py-3 px-4 rounded-top-3">
            <h3 class="mb-0 fw-bold">
                <i class="fas fa-user-plus me-2"></i><?= Html::encode($this->title) ?>
            </h3>
        </div>

        <div class="card-body p-5">
            <?php $form = ActiveForm::begin([
                'id' => 'add-department-member-form',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                    'options' => ['class' => 'mb-4'],
                    'labelOptions' => ['class' => 'form-label fw-semibold text-dark'],
                    'errorOptions' => ['class' => 'text-danger small mt-1'],
                ],
            ]); ?>

            <!-- Department Selection -->
            <?= $form->field($model, 'department_id')->dropDownList(
                $departments,
                ['prompt' => 'Select Department', 'class' => 'form-select shadow-sm']
            ) ?>

            <!-- User Selection -->
            <?= $form->field($model, 'user_id')->dropDownList(
                $users,
                ['prompt' => 'Select User', 'class' => 'form-select shadow-sm']
            ) ?>

            <!-- Role Selection -->
            <?= $form->field($model, 'role')->dropDownList(
                $roles,
                ['prompt' => 'Select Role', 'class' => 'form-select shadow-sm']
            ) ?>

            <!-- Hidden company_id field -->
            <?= $form->field($model, 'company_id')->hiddenInput()->label(false) ?>

            <!-- Form Buttons -->
            <div class="mt-4 d-flex gap-3 flex-wrap">
                <?= Html::submitButton('<i class="fas fa-save me-2"></i>Save', [
                    'class' => 'btn btn-primary px-5 py-2 shadow-sm'
                ]) ?>
                <?= Html::a('<i class="fas fa-times me-2"></i>Cancel', ['all-members'], [
                    'class' => 'btn btn-outline-secondary px-5 py-2 shadow-sm'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
$this->registerCss(<<<CSS
.card {
    border-radius: 12px;
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.2);
}
.card-header {
    border-bottom: none;
}
.form-control, .form-select {
    border-radius: 8px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
.btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
    font-weight: 500;
}
.btn-primary:hover {
    background-color: #0b5ed7;
    border-color: #0b5ed7;
}
.btn-outline-secondary {
    border-color: #6c757d;
    color: #6c757d;
}
.btn-outline-secondary:hover {
    background-color: #6c757d;
    color: #fff;
}
@media (max-width: 576px) {
    .d-flex.flex-wrap {
        flex-direction: column;
    }
    .btn {
        width: 100%;
    }
}
CSS
);

// JavaScript to auto-set company_id when department is selected
$this->registerJs(<<<JS
    // When department is selected, ensure company_id is set
    $('#departmentmembers-department_id').on('change', function() {
        var departmentId = $(this).val();
        if (departmentId) {
            // You can add AJAX here if you need to fetch department details
            // For now, the company_id is handled in the controller
        }
    });
    
    // Form validation
    $('#add-department-member-form').on('submit', function(e) {
        var departmentId = $('#departmentmembers-department_id').val();
        var userId = $('#departmentmembers-user_id').val();
        
        if (!departmentId) {
            alert('Please select a department');
            e.preventDefault();
            return false;
        }
        
        if (!userId) {
            alert('Please select a user');
            e.preventDefault();
            return false;
        }
    });
JS);
?>