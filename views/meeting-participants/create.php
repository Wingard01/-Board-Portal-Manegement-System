<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = "Add Participant to " . $meeting->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['view', 'id' => $meeting->id]];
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
    
    /* Statistics styles */
    .stats-container {
        margin-top: 20px;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #dee2e6;
    }
    
    .stat-item {
        text-align: center;
        margin-bottom: 10px;
    }
    
    .stat-number {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1a73e8;
    }
    
    .stat-label {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    .alert-info {
        padding: 8px 12px;
        font-size: 0.9rem;
        margin-bottom: 15px;
    }
    
    .user-search {
        margin-top: 8px;
    }
    
    .user-search input {
        height: 32px;
        padding: 4px 8px;
        font-size: 0.9rem;
    }
</style>

<div class="participant-create">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with plus icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-user-plus"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Company Info -->
                <div class="alert alert-info mb-3">
                    <i class="fa fa-info-circle"></i> This meeting belongs to: <strong><?= $meeting->company->name ?? 'Unknown Company' ?></strong>
                </div>

                <?php $form = ActiveForm::begin([
                    'id' => 'meeting-participant-form',
                    'fieldConfig' => [
                        'template' => "{label}\n{input}\n{hint}\n{error}",
                        'options' => ['class' => 'form-group mb-3']
                    ]
                ]); ?>

                <!-- Select User -->
                <div class="form-group">
                    <?= $form->field($model, 'user_id')->dropDownList(
                        \yii\helpers\ArrayHelper::map($users, 'id', function($user) use ($existingParticipantIds) {
                            $label = Html::encode($user->username);
                            
                            // Safely check for email if it exists
                            if (property_exists($user, 'email') && $user->email) {
                                $label .= ' <small class="text-muted">(' . Html::encode($user->email) . ')</small>';
                            }
                            
                            // Mark existing participants
                            if (in_array($user->id, $existingParticipantIds)) {
                                $label .= ' <span class="badge bg-warning text-dark">Already Added</span>';
                            }
                            
                            return $label;
                        }),
                        [
                            'prompt' => '-- Select User --',
                            'class' => 'form-control form-select',
                            'encode' => false,
                            'options' => array_map(function($user) use ($existingParticipantIds) {
                                $options = [];
                                if (in_array($user->id, $existingParticipantIds)) {
                                    $options['disabled'] = 'disabled';
                                    $options['style'] = 'background-color: #fff3cd; opacity: 0.7;';
                                }
                                return $options;
                            }, $users)
                        ]
                    )->label('Select User') ?>
                    
                    <!-- User Search -->
                    <div class="user-search">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text"><i class="fa fa-search"></i></span>
                            <input type="text" id="user-search" class="form-control" placeholder="Type to filter users...">
                        </div>
                    </div>
                </div>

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

                <!-- Statistics -->
                <div class="stats-container">
                    <div class="row">
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <div class="stat-number"><?= count($users) ?></div>
                                <div class="stat-label">Total Users</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <div class="stat-number"><?= count($existingParticipantIds) ?></div>
                                <div class="stat-label">Already Added</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <div class="stat-number"><?= count($users) - count($existingParticipantIds) ?></div>
                                <div class="stat-label">Available</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <div class="stat-number">
                                    <?= count($users) > 0 ? round((count($existingParticipantIds) / count($users)) * 100) : 0 ?>%
                                </div>
                                <div class="stat-label">Participation Rate</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <?= Html::a('<i class="fa fa-arrow-left"></i> Back', 
                        ['index', 'meeting_id' => $meeting->id], 
                        ['class' => 'btn btn-cancel']
                    ) ?>
                    
                    <?= Html::submitButton(
                        '<i class="fa fa-user-check"></i> Add Participant', 
                        ['class' => 'btn btn-submit']
                    ) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
$(document).ready(function() {
    // User search functionality
    $('#user-search').on('keyup', function() {
        var searchTerm = $(this).val().toLowerCase();
        var hasVisibleOptions = false;
        
        $('#meetingparticipants-user_id option').each(function() {
            var optionText = $(this).text().toLowerCase();
            var optionValue = $(this).val();
            
            // Always show the prompt option
            if (optionValue === '') {
                $(this).show();
                return;
            }
            
            if (optionText.indexOf(searchTerm) > -1) {
                $(this).show();
                hasVisibleOptions = true;
            } else {
                $(this).hide();
            }
        });
    });
    
    // Show warning if trying to select already added user
    $('#meetingparticipants-user_id').on('change', function() {
        var selectedOption = $(this).find('option:selected');
        if (selectedOption.prop('disabled')) {
            alert('⚠️ This user is already added to the meeting. Please select another user.');
            $(this).val('');
        }
    });
    
    // Clear search when dropdown is focused
    $('#meetingparticipants-user_id').on('focus', function() {
        $('#user-search').val('');
        $(this).find('option').show();
    });
});
JS
);
?>