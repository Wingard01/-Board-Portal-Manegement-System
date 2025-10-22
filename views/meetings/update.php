<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Update Meeting: ' . $model->title;
?>

<!-- Page title with consistent typography -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-primary"><?= Html::encode($this->title) ?></h1>
    <a href="<?= Html::encode(Url::to(['view', 'id' => $model->id])) ?>" class="btn btn-light btn-sm" data-toggle="tooltip" title="Back to meeting view" aria-label="Back to meeting view">
        <i class="mdi mdi-arrow-left"></i> Back
    </a>
</div>

<!-- Card-based container for the update form -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Update Meeting Details</h5>
    </div>
    <div class="card-body p-4">
        <?php $form = ActiveForm::begin([
            'options' => ['class' => 'needs-validation', 'novalidate' => true],
            'fieldConfig' => [
                'options' => ['class' => 'mb-3'],
                'errorOptions' => ['class' => 'invalid-feedback'],
                'inputOptions' => ['class' => 'form-control'],
            ],
        ]); ?>

        <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Enter meeting title', 'class' => 'form-control']) ?>
        <?= $form->field($model, 'description')->textarea(['rows' => 4, 'placeholder' => 'Enter meeting description', 'class' => 'form-control']) ?>
        <?= $form->field($model, 'start_time')->input('datetime-local', [
            'value' => date('Y-m-d\TH:i', strtotime($model->start_time)),
            'class' => 'form-control'
        ]) ?>
        <?= $form->field($model, 'end_time')->input('datetime-local', [
            'value' => date('Y-m-d\TH:i', strtotime($model->end_time)),
            'class' => 'form-control'
        ]) ?>
        <?= $form->field($model, 'location')->textInput(['maxlength' => true, 'placeholder' => 'Enter meeting location', 'class' => 'form-control']) ?>
        <?= $form->field($model, 'status')->dropDownList(
            ['scheduled' => 'Scheduled', 'completed' => 'Completed', 'cancelled' => 'Cancelled'],
            ['prompt' => 'Select status', 'class' => 'form-select']
        ) ?>

        <div class="form-group d-flex gap-2">
            <?= Html::submitButton('Update', [
                'class' => 'btn btn-primary',
                'data-toggle' => 'tooltip',
                'title' => 'Save changes to the meeting',
                'aria-label' => 'Update meeting'
            ]) ?>
            <?= Html::a('Cancel', ['view', 'id' => $model->id], [
                'class' => 'btn btn-secondary',
                'data-toggle' => 'tooltip',
                'title' => 'Cancel and return to meeting view',
                'aria-label' => 'Cancel update'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php
// Register custom CSS for the blue color scheme and professional styling
$this->registerCss(<<<CSS
/* Card styling */
.card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Blue color scheme for card header and title */
.card-header.bg-primary {
    background-color: #007bff !important;
    border-bottom: none;
}
.text-primary {
    color: #007bff !important;
}

/* Form styling */
.form-control, .form-select {
    border-radius: 6px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}
.form-label {
    font-weight: 500;
    color: #333;
}
.invalid-feedback {
    font-size: 0.875rem;
}

/* Button styling */
.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
    transform: translateY(-1px);
}
.btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.btn-secondary:hover {
    background-color: #5a6268;
    border-color: #5a6268;
    transform: translateY(-1px);
}
.btn-light {
    background-color: #fff;
    border-color: #fff;
    color: #007bff;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.btn-light:hover {
    background-color: #f8f9fa;
    border-color: #f8f9fa;
    color: #0056b3;
    transform: translateY(-1px);
}

/* Button group spacing */
.d-flex.gap-2 {
    gap: 0.5rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem;
    }
    .h3 {
        font-size: 1.5rem;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    .d-flex.gap-2 {
        flex-wrap: wrap;
    }
}
CSS
);

// Register JavaScript for tooltips and basic form validation feedback
$this->registerJs(<<<JS
$(document).ready(function() {
    // Initialize Bootstrap tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Add Bootstrap validation classes on form submission
    $('form.needs-validation').on('submit', function(event) {
        if (!this.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        $(this).addClass('was-validated');
    });
});
JS
);
?>