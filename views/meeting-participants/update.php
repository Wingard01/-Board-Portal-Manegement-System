<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = "Edit Participant: " . $model->user->username;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->meeting->title, 'url' => ['view', 'id' => $model->meeting_id]];
$this->params['breadcrumbs'][] = ['label' => 'Participants', 'url' => ['index', 'meeting_id' => $model->meeting_id]];
$this->params['breadcrumbs'][] = $this->title;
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
    
    /* Form controls */
    .form-control:not(textarea),
    .form-select { 
        height: 32px !important; 
        padding: 4px 8px !important; 
        font-size: 0.9rem; 
    }
    
    /* Button styles */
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
    
    /* Form actions */
    .form-actions {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #dee2e6;
        display: flex;
        gap: 10px;
        justify-content: space-between;
    }
    
    /* Field hint */
    .field-hint {
        font-size: 12px;
        color: #6c757d;
        margin-top: 4px;
        font-style: italic;
    }
    
    /* User info card */
    .user-info-card {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 15px;
        margin-bottom: 20px;
    }
    
    .user-info-icon {
        background-color: #1a73e8;
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
</style>

<div class="participant-update">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with edit icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-user-edit"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Meeting Info -->
                <div class="alert alert-info mb-3">
                    <i class="fa fa-calendar-alt"></i> 
                    Meeting: <strong><?= Html::encode($model->meeting->title) ?></strong> | 
                    <i class="fa fa-building"></i> 
                    Company: <strong><?= $model->meeting->company->name ?? 'Unknown Company' ?></strong>
                </div>

                <?php $form = ActiveForm::begin([
                    'id' => 'meeting-participant-update-form',
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                        'options' => ['class' => 'form-group mb-3']
                    ]
                ]); ?>

                <!-- User Info (Read-only) -->
                <div class="user-info-card">
                    <div class="d-flex align-items-center">
                        <div class="user-info-icon me-3">
                            <i class="fa fa-user"></i>
                        </div>
                        <div>
                            <h6 class="mb-1" style="color: #1a73e8; font-weight: 600;">Participant Information</h6>
                            <div class="mb-1">
                                <strong>Name:</strong> <?= Html::encode($model->user->username) ?>
                            </div>
                            <?php if (property_exists($model->user, 'email') && $model->user->email): ?>
                                <div class="mb-1">
                                    <strong>Email:</strong> <?= Html::encode($model->user->email) ?>
                                </div>
                            <?php endif; ?>
                            <div class="small text-muted">
                                <i class="fa fa-info-circle"></i> User information cannot be edited here
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Editable Fields -->
                <div class="row">
                    <div class="col-md-6">
                        <!-- Select Role (RBAC) -->
                        <?= $form->field($model, 'role_name')->dropDownList(
                            yii\helpers\ArrayHelper::map(
                                Yii::$app->authManager->getRoles(),
                                'name',
                                'description'
                            ),
                            [
                                'prompt' => '-- Select Role (optional) --',
                                'class' => 'form-control form-select'
                            ]
                        )->label('Role') ?>
                    </div>
                    <div class="col-md-6">
                        <!-- RSVP Status -->
                        <?= $form->field($model, 'rsvp_status')->dropDownList([
                            'tentative' => 'Tentative',
                            'accepted' => 'Accepted',
                            'declined' => 'Declined'
                        ], [
                            'prompt' => '-- Select RSVP Status --',
                            'class' => 'form-control form-select'
                        ]) ?>
                    </div>
                </div>

                <!-- Attendance Status -->
                <div class="form-group">
                    <?= $form->field($model, 'attendance_status')->dropDownList([
                        '' => 'Not Set',
                        'absent' => 'Absent',
                        'present' => 'Present'
                    ], ['class' => 'form-control form-select'])->label('Attendance Status') ?>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <div>
                        <?= Html::a('<i class="fa fa-arrow-left"></i> Back to Participants', 
                            ['index', 'meeting_id' => $model->meeting_id], 
                            ['class' => 'btn btn-cancel']
                        ) ?>
                    </div>
                    <div class="d-flex gap-2">
                        <?= Html::a('<i class="fa fa-trash"></i> Delete', 
                            ['delete', 'id' => $model->id], 
                            [
                                'class' => 'btn btn-outline-danger',
                                'data' => [
                                    'confirm' => 'Are you sure you want to remove this participant from the meeting?',
                                    'method' => 'post',
                                ]
                            ]
                        ) ?>
                        <?= Html::submitButton('<i class="fa fa-save"></i> Save Changes', 
                            ['class' => 'btn btn-submit']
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
    // Focus on first form field
    $('#meetingparticipants-role_name').focus();
    
    // Confirmation before leaving page if changes were made
    let formChanged = false;
    $('form :input').on('change', function() {
        formChanged = true;
    });
    
    $('form').on('submit', function() {
        formChanged = false;
    });
    
    $(window).on('beforeunload', function() {
        if (formChanged) {
            return 'You have unsaved changes. Are you sure you want to leave?';
        }
    });
    
    // Add keyboard shortcut for save (Ctrl+S)
    $(document).on('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            $('form').submit();
        }
    });
});
JS
);
?>