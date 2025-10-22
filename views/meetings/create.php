<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Create Meeting';
?>

<!-- Card-based container for the form -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
        <h2 class="mb-0"><?= Html::encode($this->title) ?></h2>
    </div>
    <div class="card-body p-4">
        <div class="meeting-form">
            <?php $form = ActiveForm::begin([
                'id' => 'meeting-form',
                'options' => ['data-pjax' => true], // Enable PJAX for the form
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                    'options' => ['class' => 'mb-3'],
                    'labelOptions' => ['class' => 'form-label'],
                    'errorOptions' => ['class' => 'text-danger small'],
                ],
            ]); ?>

            <!-- Title Field -->
            <?= $form->field($model, 'title')->textInput([
                'maxlength' => true,
                'class' => 'form-control',
                'placeholder' => 'Enter meeting title'
            ])->label('Meeting Title') ?>

            <!-- Description Field -->
            <?= $form->field($model, 'description')->textarea([
                'rows' => 4,
                'class' => 'form-control',
                'placeholder' => 'Describe the meeting purpose'
            ])->label('Description') ?>

            <!-- Start Time Field -->
            <?= $form->field($model, 'start_time')->input('datetime-local', [
                'class' => 'form-control'
            ])->label('Start Time') ?>

            <!-- End Time Field -->
            <?= $form->field($model, 'end_time')->input('datetime-local', [
                'class' => 'form-control'
            ])->label('End Time') ?>

            <!-- Location Field -->
            <?= $form->field($model, 'location')->textInput([
                'maxlength' => true,
                'class' => 'form-control',
                'placeholder' => 'Enter meeting location (e.g., Conference Room A)'
            ])->label('Location') ?>

            <!-- Status Field -->
            <?= $form->field($model, 'status')->dropDownList([
                'scheduled' => 'Scheduled',
                'cancelled' => 'Cancelled',
                'completed' => 'Completed'
            ], [
                'class' => 'form-select',
                'prompt' => 'Select status'
            ])->label('Status') ?>

            <!-- Form Buttons -->
            <div class="form-group mt-4 d-flex gap-2">
                <?= Html::submitButton('Create Meeting', ['class' => 'btn btn-primary px-4']) ?>
                <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary px-4']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<?php
// Register custom CSS for the blue color scheme and additional styling
$this->registerCss(<<<CSS
/* Card styling */
.card {
    border-radius: 8px;
    overflow: hidden;
}

/* Blue color scheme for card header */
.card-header.bg-primary {
    background-color: #007bff !important;
    border-bottom: none;
}

/* Form inputs */
.form-control, .form-select {
    border-radius: 6px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #0056b3;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* Error messages */
.text-danger {
    font-size: 0.875rem;
}

/* Button styling */
.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    transition: background-color 0.3s ease;
}
.btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
}
.btn-outline-secondary {
    border-color: #6c757d;
    color: #6c757d;
}
.btn-outline-secondary:hover {
    background-color: #6c757d;
    color: #fff;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .card-body {
        padding: 1.5rem;
    }
    .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    .d-flex.gap-2 {
        flex-direction: column;
    }
}
CSS
);

// Register JavaScript for PJAX and form enhancements
$this->registerJs(<<<JS
$(document).on('pjax:success', function() {
    // Re-initialize any form-specific JavaScript if needed
    console.log('PJAX content loaded successfully');
});
$(document).on('pjax:error', function(event) {
    console.error('PJAX error:', event);
    // Fallback to full page reload if PJAX fails
    window.location.href = event.target.href;
});
JS
);
?>