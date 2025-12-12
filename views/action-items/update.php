<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Edit Action Item';
$this->params['breadcrumbs'][] = ['label' => 'Action Items', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Edit';

// Check if meeting is passed, otherwise try to get it from model
$meeting = $meeting ?? $model->meeting ?? null;
?>

<style>
    /* Unified design styles */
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
    textarea.form-control { min-height: 100px !important; }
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
    
    .btn-outline-danger {
        border-color: #dc3545;
        color: #dc3545;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-outline-danger:hover {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
    
    /* Alert styling */
    .alert-info {
        background-color: #e7f1ff;
        border-color: #c2d9ff;
        color: #0a53be;
        padding: 12px 15px;
    }
    
    .alert-light {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #495057;
    }
    
    /* Meeting info box */
    .meeting-info {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }
    
    .meeting-info label {
        font-weight: 600;
        color: #495057;
        display: block;
        margin-bottom: 4px;
    }
    
    .meeting-info .value {
        color: #6c757d;
    }
    
    /* Item info box */
    .item-info {
        background-color: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 15px;
    }
    
    .item-info .title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a73e8;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .item-info .title i {
        color: #1a73e8;
    }
    
    .item-info .content {
        font-size: 0.85rem;
    }
    
    .item-info .row {
        margin-bottom: 5px;
    }
    
    .item-info .label {
        font-weight: 600;
        color: #495057;
        display: inline-block;
        min-width: 120px;
    }
    
    /* Section styling */
    .section-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a73e8;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .section-title i {
        color: #1a73e8;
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

<div class="action-items-update">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with edit icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-edit"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Meeting Information -->
                <?php if ($meeting): ?>
                    <div class="alert alert-info mb-3">
                        <i class="fa fa-calendar-alt"></i> 
                        Meeting: <strong><?= Html::encode($meeting->title) ?></strong> | 
                        <i class="fa fa-building"></i> 
                        Company: <strong><?= $meeting->company->name ?? 'Unknown Company' ?></strong>
                    </div>
                <?php endif; ?>

                <!-- Action Item Information -->
                <div class="item-info mb-3">
                    <div class="title">
                        <i class="fa fa-info-circle"></i>
                        Action Item Information
                    </div>
                    <div class="content">
                        <div class="row mb-2">
                          
                            <div class="col-md-4">
                                <span class="label">Created:</span> 
                                <?= $model->created_at ? Yii::$app->formatter->asDatetime($model->created_at, 'short') : 'N/A' ?>
                            </div>
                            <div class="col-md-4">
                                <span class="label">Last Updated:</span> 
                                <?= $model->updated_at ? Yii::$app->formatter->asDatetime($model->updated_at, 'short') : 'N/A' ?>
                            </div>
                        </div>
                        <?php if (isset($model->createdBy) && $model->createdBy): ?>
                            <div class="row mb-2">
                                <div class="col-md-6">
                                    <span class="label">Created By:</span> <?= Html::encode($model->createdBy->username) ?>
                                </div>
                                <?php if (isset($model->assignedTo) && $model->assignedTo): ?>
                                    <div class="col-md-6">
                                        <span class="label">Assigned To:</span> <?= Html::encode($model->assignedTo->username) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php $form = ActiveForm::begin([
                    'options' => [
                        'class' => 'action-items-form'
                    ],
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                        'options' => ['class' => 'form-group mb-3']
                    ]
                ]); ?>

                <!-- Hidden field for meeting_id -->
                <?= $form->field($model, 'meeting_id')->hiddenInput()->label(false) ?>

                <!-- Two Column Layout -->
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <!-- Company (read-only for update) -->
                        <div class="form-group">
                            <?= $form->field($model, 'company_id')
                                ->dropDownList(
                                    ArrayHelper::map($companies ?? [], 'id', 'name'),
                                    [
                                        'prompt' => 'Select Company',
                                        'class' => 'form-control form-select',
                                        'disabled' => true
                                    ]
                                )->label('Company') ?>
                            <div class="field-hint">Company cannot be changed after creation</div>
                        </div>

                        <!-- Meeting (read-only for update) -->
                        <div class="form-group">
                            <?= $form->field($model, 'meeting_id')
                                ->dropDownList(
                                    ArrayHelper::map($meetings ?? [], 'id', 'title'),
                                    [
                                        'prompt' => 'Select Meeting',
                                        'class' => 'form-control form-select',
                                        'disabled' => true
                                    ]
                                )->label('Meeting') ?>
                            <div class="field-hint">Meeting cannot be changed after creation</div>
                        </div>

                        <!-- Assigned User -->
                        <div class="form-group">
                            <?= $form->field($model, 'assigned_to')
                                ->dropDownList(
                                    ArrayHelper::map($users ?? [], 'id', 'username'),
                                    [
                                        'prompt' => 'Assign to User (optional)',
                                        'class' => 'form-control form-select'
                                    ]
                                )->label('Assigned To') ?>
                            <div class="field-hint">Change assignment if needed</div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <!-- Agenda Item -->
                        <div class="form-group">
                            <?= $form->field($model, 'agenda_item_id')
                                ->dropDownList(
                                    ArrayHelper::map($agendaItems ?? [], 'id', 'title'),
                                    [
                                        'prompt' => 'Select Agenda Item (optional)',
                                        'class' => 'form-control form-select'
                                    ]
                                )->label('Agenda Item') ?>
                            <div class="field-hint">Select agenda item this relates to</div>
                        </div>

                        <!-- Status -->
                        <div class="form-group">
                            <?= $form->field($model, 'status')
                                ->dropDownList([
                                    'pending' => 'Pending',
                                    'in_progress' => 'In Progress',
                                    'completed' => 'Completed'
                                ], ['class' => 'form-control form-select'])->label('Status') ?>
                            <div class="field-hint">Update the current status</div>
                        </div>

                        <!-- Due Date -->
                        <div class="form-group">
                            <?= $form->field($model, 'due_date')
                                ->input('date', ['class' => 'form-control'])
                                ->label('Due Date') ?>
                            <div class="field-hint">Update the due date if needed</div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <?= $form->field($model, 'description')
                        ->textarea([
                            'rows' => 4,
                            'placeholder' => 'Enter detailed description of the action item...',
                            'class' => 'form-control'
                        ])
                        ->label('Description') ?>
                    <div class="field-hint">Update the description as needed</div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <div>
                        <?php if ($meeting): ?>
                            <?= Html::a(
                                '<i class="fa fa-times"></i> Cancel',
                                ['meetings/view', 'id' => $meeting->id],
                                ['class' => 'btn btn-cancel']
                            ) ?>
                        <?php else: ?>
                            <?= Html::a(
                                '<i class="fa fa-times"></i> Cancel',
                                ['view', 'id' => $model->id],
                                ['class' => 'btn btn-cancel']
                            ) ?>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-2">
                        <?= Html::a(
                            '<i class="fa fa-eye"></i> View',
                            ['view', 'id' => $model->id],
                            ['class' => 'btn btn-cancel']
                        ) ?>
                        <?= Html::submitButton(
                            '<i class="fa fa-save"></i> Update',
                            ['class' => 'btn btn-submit']
                        ) ?>
                        <?= Html::a(
                            '<i class="fa fa-trash"></i> Delete',
                            ['delete', 'id' => $model->id],
                            [
                                'class' => 'btn btn-outline-danger',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this action item?',
                                    'method' => 'post',
                                ]
                            ]
                        ) ?>
                    </div>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
$(document).ready(function() {
    // Form validation
    $('.action-items-form').on('submit', function(e) {
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Updating...').prop('disabled', true);
        return true;
    });
    
    // Unsaved changes warning
    let formChanged = false;
    $('form.action-items-form').find('input, textarea, select').on('change keyup', function() {
        formChanged = true;
    });
    
    $(window).on('beforeunload', function() {
        if (formChanged) {
            return 'You have unsaved changes. Are you sure you want to leave?';
        }
    });
    
    $('form.action-items-form').on('submit', function() {
        formChanged = false;
    });
});
JS
);
?>