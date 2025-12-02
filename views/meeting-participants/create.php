<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = "Add Participant to " . $meeting->title;
?>

<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-3">
        <!-- Card Header -->
        <div class="card-header bg-primary text-white py-3 px-4 rounded-top-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fw-bold">
                        <i class="fas fa-user-plus me-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                    <small class="opacity-75">
                        <i class="fas fa-filter me-1"></i>
                        Showing users from: <?= $meeting->company->name ?? 'Company' ?>
                    </small>
                </div>
                <span class="badge bg-light text-dark">
                    <?= count($users) ?> available users
                </span>
            </div>
        </div>

        <div class="card-body p-4 p-md-5">
            <?php $form = ActiveForm::begin([
                'id' => 'meeting-participant-form',
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{hint}\n{error}",
                    'options' => ['class' => 'mb-4'],
                    'labelOptions' => ['class' => 'form-label fw-semibold text-dark mb-2'],
                    'errorOptions' => ['class' => 'text-danger small mt-1'],
                ],
            ]); ?>

            <!-- Company Info -->
            <div class="alert alert-info mb-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle me-2 fs-4"></i>
                    <div>
                        <h6 class="mb-1">Company Context</h6>
                        <small class="mb-0">
                            This meeting belongs to: <strong><?= $meeting->company->name ?? 'Unknown Company' ?></strong>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Select User -->
            <div class="mb-4">
                <?= $form->field($model, 'user_id')->dropDownList(
                    \yii\helpers\ArrayHelper::map($users, 'id', function($user) use ($existingParticipantIds) {
                        $label = Html::encode($user->username);
                        
                        // Safely check for email if it exists
                        if (property_exists($user, 'email') && $user->email) {
                            $label .= ' <small class="text-muted ms-2">(' . Html::encode($user->email) . ')</small>';
                        }
                        
                        // Mark existing participants
                        if (in_array($user->id, $existingParticipantIds)) {
                            $label .= ' <span class="badge bg-warning text-dark ms-2">Already Added</span>';
                        }
                        
                        return $label;
                    }),
                    [
                        'prompt' => '-- Select User --',
                        'class' => 'form-select shadow-sm form-select-lg',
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
                )->label('Select User <small class="text-muted fw-normal">(Filtered by meeting company)</small>') ?>
                
                <!-- User Search -->
                <div class="mt-2">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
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
                            'class' => 'form-select shadow-sm'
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
                        'class' => 'form-select shadow-sm'
                    ]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <!-- Attendance Status -->
                    <?= $form->field($model, 'attendance_status')->dropDownList([
                        '' => 'Not Set',
                        'absent' => 'Absent',
                        'present' => 'Present'
                    ], ['class' => 'form-select shadow-sm']) ?>
                </div>
            </div>

            <!-- Form Buttons -->
            <div class="mt-5 pt-3 border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <?= Html::a('<i class="fas fa-arrow-left me-2"></i>Back to Participants', 
                            ['index', 'meeting_id' => $meeting->id], 
                            ['class' => 'btn btn-outline-secondary']
                        ) ?>
                    </div>
                    <div class="d-flex gap-3">
                        <?= Html::a('<i class="fas fa-times me-2"></i>Cancel', 
                            ['index', 'meeting_id' => $meeting->id], 
                            ['class' => 'btn btn-outline-danger']
                        ) ?>
                        <?= Html::submitButton('<i class="fas fa-user-check me-2"></i>Add Participant', [
                            'class' => 'btn btn-primary px-5'
                        ]) ?>
                    </div>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <!-- Statistics Card -->
    <div class="card shadow-sm border-0 rounded-3 mt-4">
        <div class="card-header bg-light py-3">
            <h6 class="mb-0 fw-bold">
                <i class="fas fa-chart-bar me-2"></i>Participant Statistics
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 col-6 mb-3">
                    <div class="text-center">
                        <div class="display-6 fw-bold text-primary"><?= count($users) ?></div>
                        <small class="text-muted">Total Users in Company</small>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="text-center">
                        <div class="display-6 fw-bold text-warning"><?= count($existingParticipantIds) ?></div>
                        <small class="text-muted">Already Participating</small>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="text-center">
                        <div class="display-6 fw-bold text-success"><?= count($users) - count($existingParticipantIds) ?></div>
                        <small class="text-muted">Available to Add</small>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="text-center">
                        <div class="display-6 fw-bold text-info">
                            <?= count($users) > 0 ? round((count($existingParticipantIds) / count($users)) * 100) : 0 ?>%
                        </div>
                        <small class="text-muted">Participation Rate</small>
                    </div>
                </div>
            </div>
            
            <!-- Progress Bar -->
            <?php if (count($users) > 0): ?>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Participation Progress</small>
                        <small class="text-muted"><?= count($existingParticipantIds) ?> of <?= count($users) ?></small>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" 
                             role="progressbar" 
                             style="width: <?= (count($existingParticipantIds) / count($users)) * 100 ?>%"
                             aria-valuenow="<?= (count($existingParticipantIds) / count($users)) * 100 ?>" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                        </div>
                    </div>
                </div>
            <?php endif; ?>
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
    box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.1);
}
.card-header {
    border-bottom: none;
}
.form-control, .form-select {
    border-radius: 8px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    padding: 0.75rem 1rem;
}
.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
.btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
    font-weight: 500;
    padding: 0.75rem 2rem;
    border-radius: 8px;
}
.btn-primary:hover {
    background-color: #0b5ed7;
    border-color: #0b5ed7;
}
.btn-outline-secondary {
    border-color: #6c757d;
    color: #6c757d;
    border-radius: 8px;
    padding: 0.75rem 2rem;
}
.btn-outline-secondary:hover {
    background-color: #6c757d;
    color: #fff;
}
.btn-outline-danger {
    border-radius: 8px;
    padding: 0.75rem 2rem;
}
.alert-info {
    background-color: #d1ecf1;
    border-color: #bee5eb;
    color: #0c5460;
    border-radius: 8px;
}
.badge.bg-warning {
    font-size: 0.7em;
    padding: 0.2em 0.6em;
}
option:disabled {
    opacity: 0.6;
}
.display-6 {
    font-size: 2.5rem;
}
.progress {
    border-radius: 5px;
}
.progress-bar {
    border-radius: 5px;
}
@media (max-width: 768px) {
    .card-body {
        padding: 2rem !important;
    }
    .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    .d-flex.flex-wrap {
        flex-direction: column;
    }
    .form-select-lg {
        font-size: 1rem;
    }
}
CSS
);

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
        
        // If no options match, show a message
        if (!hasVisibleOptions && searchTerm !== '') {
            $('#meetingparticipants-user_id').after(
                '<div class="alert alert-warning mt-2" id="no-users-message">' +
                '<i class="fas fa-exclamation-triangle me-2"></i>' +
                'No users found matching "' + searchTerm + '"' +
                '</div>'
            );
        } else {
            $('#no-users-message').remove();
        }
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
        $('#no-users-message').remove();
        $(this).find('option').show();
    });
    
    // Form validation
    $('#meeting-participant-form').on('submit', function(e) {
        var userId = $('#meetingparticipants-user_id').val();
        if (!userId) {
            e.preventDefault();
            alert('Please select a user to add as participant.');
            $('#meetingparticipants-user_id').focus();
            return false;
        }
        
        // Show loading state
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Adding...');
        submitBtn.prop('disabled', true);
    });
    
    // Auto-focus search on page load
    $('#user-search').focus();
});
JS
);
?>