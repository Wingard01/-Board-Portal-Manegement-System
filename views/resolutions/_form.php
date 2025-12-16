<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Resolutions */
/* @var $form yii\widgets\ActiveForm */
/* @var $agendaItems array */ // Already mapped [id => label]
/* @var $users array */ // Already mapped [id => label]

$this->title = $model->isNewRecord ? 'Create New Resolution' : 'Update Resolution';
$this->params['breadcrumbs'][] = ['label' => 'Resolutions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Inline CSS for double line and compact inputs -->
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

    /* Make all form labels bold */
    label {
        font-weight: 700;
        color: #4b4a4aff;
    }
    
    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10,12,14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-header i { font-size: 1.1rem; color: rgb(10,12,14); }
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
    .icon-circle i { font-size: 10px; color: #000; }
    .form-control:not(textarea),
    .form-select { height: 32px !important; padding: 4px 8px !important; font-size: 0.9rem; }
    textarea.form-control { min-height: 150px !important; }
    .form-group.d-flex { gap: 8px; justify-content: flex-start; }
    .form-group.d-flex .btn { width: 140px; text-align: center; }
    ::placeholder { color: #6c757d !important; opacity: 1 !important; }
    ::-webkit-input-placeholder { color: #6c757d !important; }
    :-ms-input-placeholder { color: #6c757d !important; }
    ::-ms-input-placeholder { color: #6c757d !important; }
    
    /* Additional styles */
    .field-hint {
        font-size: 12px;
        color: #6c757d;
        margin-top: 4px;
        font-style: italic;
    }
    
    .form-actions {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #dee2e6;
        display: flex;
        gap: 10px;
    }
    
    .btn-submit {
        background-color: #1a73e8;
        border-color: #1a73e8;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-submit:hover {
        background-color: #0d62d9;
        border-color: #0d62d9;
        color: white;
    }
    
    .btn-cancel {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #495057;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-cancel:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #495057;
        text-decoration: none;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .form-actions {
            flex-direction: column;
        }
        
        .btn-submit, .btn-cancel {
            width: 100%;
        }
    }
</style>

<div class="resolutions-create">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with plus icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa <?= $model->isNewRecord ? 'fa-plus' : 'fa-edit' ?>"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <?php $form = ActiveForm::begin([
                    'options' => [
                        'class' => 'resolutions-form',
                        'id' => 'resolution-form'
                    ],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                        'options' => ['class' => 'form-group mb-3']
                    ]
                ]); ?>

                <!-- Two Column Layout -->
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <!-- Agenda Item Dropdown -->
                        <div class="form-group">
                            <?= $form->field($model, 'agenda_item_id')
                                ->dropDownList(
                                    $agendaItems, // Already mapped, use directly
                                    [
                                        'prompt' => 'Select an Agenda Item',
                                        'class' => 'form-control form-select',
                                        'required' => true
                                    ]
                                )->label('Agenda Item') ?>
                            <div class="field-hint">Select the agenda item this resolution relates to</div>
                        </div>

                        <!-- Resolution Date -->
                        <div class="form-group">
                            <?= $form->field($model, 'resolution_date')
                                ->textInput([
                                    'type' => 'date',
                                    'class' => 'form-control',
                                    'required' => true
                                ])
                                ->label('Resolution Date') ?>
                            <div class="field-hint">Date when this resolution was made</div>
                        </div>

                        <!-- Status Dropdown -->
                        <!-- <div class="form-group">
                            < ?= $form->field($model, 'status')
                                ->dropDownList([
                                    'proposed' => 'Proposed',
                                    'approved' => 'Approved',
                                    'rejected' => 'Rejected',
                                ], [
                                    'class' => 'form-control form-select',
                                    'required' => true,
                                    'id' => 'resolution-status'
                                ])->label('Status') ?>
                            <div class="field-hint">Current status of this resolution</div>
                        </div> -->
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <!-- Priority Dropdown - Using integer values -->
                        <div class="form-group">
                            <?= $form->field($model, 'priority')
                                ->dropDownList([
                                    1 => 'Normal Priority',
                                    2 => 'Urgent Priority',
                                ], [
                                    'class' => 'form-control form-select',
                                    'required' => true
                                ])->label('Priority') ?>
                            <div class="field-hint">Urgent resolutions require immediate attention</div>
                        </div>

                        <!-- Approved By Dropdown -->
                        <!-- <div class="form-group approved-by-field" id="approved-by-container">
                            < ?php 
                            // Prepare users dropdown - $users is already mapped [id => label]
                            $approvedByOptions = $users ?? [];
                            
                            // Add "Not Approved" option at the beginning
                            $approvedByOptions = ['' => '-- Not Approved --'] + $approvedByOptions;
                            ?>
                            
                            < ?= $form->field($model, 'approved_by')
                                ->dropDownList(
                                    $approvedByOptions,
                                    [
                                        'class' => 'form-control form-select',
                                        'id' => 'resolution-approved_by'
                                    ]
                                )->label('Approved By') ?>
                            <div class="field-hint">Select the company member who approved this resolution (optional)</div>
                            
                            <?php if (empty($users)): ?>
                            <div class="alert alert-warning mt-2" style="font-size: 12px;">
                                <i class="fa fa-exclamation-triangle"></i> 
                                No company members found. Please check:
                                <ul class="mb-0 mt-1">
                                    <li>Users are assigned to the company</li>
                                    <li>Users have status = 10 (active)</li>
                                    <li>Meeting has a company_id assigned</li>
                                </ul>
                            </div>
                            <?php endif; ?>
                        </div> -->
                    </div>
                </div>

                <!-- Resolution Text -->
                <div class="form-group">
                    <?= $form->field($model, 'resolution_text')
                        ->textarea([
                            'rows' => 6,
                            'class' => 'form-control',
                            'placeholder' => 'Enter the full text of the resolution...',
                            'required' => true
                        ])
                        ->label('Resolution Text') ?>
                    <div class="field-hint">Be clear and specific about the decision being made</div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <?= Html::a(
                        '<i class="fa fa-times"></i> Cancel',
                        ['index'],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                    
                    <?= Html::submitButton(
                        '<i class="fa fa-save"></i> ' . 
                        ($model->isNewRecord ? 'Create Resolution' : 'Update Resolution'), 
                        [
                            'class' => 'btn btn-submit',
                            'id' => 'submit-btn'
                        ]
                    ) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
// JavaScript for dynamic behavior
$js = <<<JS
$(document).ready(function() {
    // Show/hide approved_by field based on status
    function toggleApprovedByField() {
        const status = $('#resolution-status').val();
        const approvedByContainer = $('#approved-by-container');
        const approvedByField = $('#resolution-approved_by');
        
        if (status === 'approved') {
            approvedByContainer.show();
            // Make field required when status is approved
            approvedByField.prop('required', true);
        } else {
            approvedByContainer.hide();
            approvedByField.prop('required', false);
            approvedByField.val(''); // Clear value when hidden
        }
    }
    
    // Initial toggle
    toggleApprovedByField();
    
    // Toggle on status change
    $('#resolution-status').on('change', toggleApprovedByField);
    
    // Form submission handling
    $('#resolution-form').on('submit', function(e) {
        // Show loading state
        const submitBtn = $('#submit-btn');
        const originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Processing...').prop('disabled', true);
        
        // Validate approved_by field when status is approved
        const status = $('#resolution-status').val();
        const approvedBy = $('#resolution-approved_by').val();
        
        if (status === 'approved' && !approvedBy) {
            alert('Please select an approver when status is "Approved"');
            submitBtn.html(originalText).prop('disabled', false);
            e.preventDefault();
            return false;
        }
        
        return true;
    });
});
JS;

$this->registerJs($js);
?>