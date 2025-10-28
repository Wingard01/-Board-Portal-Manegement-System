<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use app\models\MeetingParticipants;

/** @var $form \yii\widgets\ActiveForm */
/** @var $model \app\models\Meetings */
/** @var $participants \app\models\MeetingParticipants[] */
/** @var $users \app\models\Users[] */
?>

<div class="participants-section card mt-4">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">
            <i class="bi bi-people-fill"></i> Meeting Participants
        </h5>
    </div>
    
    <div class="card-body">
        <div id="participants-container">
            <?php foreach ($participants as $index => $participant): ?>
                <div class="participant-row row mb-3 border-bottom pb-3" data-index="<?= $index ?>">
                    <div class="col-md-4">
                        <?= $form->field($participant, "[$index]user_id")->dropDownList(
                            \yii\helpers\ArrayHelper::map($users, 'id', function($user) {
                                return $user->getFullName() . ' (' . $user->email . ')';
                            }),
                            [
                                'prompt' => 'Select Internal User...',
                                'class' => 'form-control user-select',
                                'data-toggle' => 'tooltip',
                                'title' => 'Select an existing user from the system',
                            ]
                        ) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($participant, "[$index]email")->textInput([
                            'placeholder' => 'external@example.com',
                            'class' => 'form-control email-input',
                            'data-toggle' => 'tooltip',
                            'title' => 'Enter email for external participant',
                        ])->label('External Email') ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($participant, "[$index]name")->textInput([
                            'placeholder' => 'Full name for external participant',
                            'class' => 'form-control name-input',
                            'data-toggle' => 'tooltip',
                            'title' => 'Enter name for external participant',
                        ])->label('External Name') ?>
                    </div>
                    <div class="col-md-1">
                        <?= $form->field($participant, "[$index]role")->dropDownList([
                            MeetingParticipants::ROLE_ATTENDEE => 'Attendee',
                            MeetingParticipants::ROLE_CHAIRPERSON => 'Chairperson',
                            MeetingParticipants::ROLE_SECRETARY => 'Secretary',
                        ], [
                            'class' => 'form-control',
                            'data-toggle' => 'tooltip',
                            'title' => 'Select participant role',
                        ]) ?>
                    </div>
                    <div class="col-md-1" style="padding-top: 32px;">
                        <button type="button" class="btn btn-danger btn-sm remove-participant" 
                                <?= $index === 0 ? 'disabled' : '' ?>
                                data-toggle="tooltip" 
                                title="Remove participant">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="row mt-3">
            <div class="col-md-12">
                <button type="button" id="add-participant" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-circle"></i> Add Another Participant
                </button>
                <small class="text-muted ms-2">Add more participants as needed</small>
            </div>
        </div>

        <!-- Notification Options -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" 
                               id="send-notifications" name="send_notifications" value="1" checked>
                        <label class="custom-control-label" for="send-notifications">
                            <strong><i class="bi bi-envelope-check"></i> Send email notifications to participants</strong>
                        </label>
                        <small class="form-text text-muted d-block">
                            When checked, invitation emails will be sent to all participants immediately after saving. 
                            Uncheck if you want to send invitations later from the meeting view.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$js = <<<JS
// Add new participant row
$('#add-participant').on('click', function() {
    var container = $('#participants-container');
    var index = container.find('.participant-row').length;
    
    var newRow = $('.participant-row:first').clone();
    newRow.attr('data-index', index);
    
    // Update input names and clear values
    newRow.find('input, select').each(function() {
        var name = $(this).attr('name').replace('[0]', '[' + index + ']');
        $(this).attr('name', name);
        $(this).val('');
        
        // Clear any error messages
        $(this).removeClass('is-invalid');
        newRow.find('.invalid-feedback').remove();
    });
    
    // Enable remove button
    newRow.find('.remove-participant').prop('disabled', false);
    
    container.append(newRow);
    
    // Initialize tooltips on new elements
    $('[data-toggle="tooltip"]').tooltip();
});

// Remove participant row
$(document).on('click', '.remove-participant', function() {
    if ($('.participant-row').length > 1) {
        $(this).closest('.participant-row').remove();
        
        // Re-index remaining rows
        $('#participants-container .participant-row').each(function(index) {
            $(this).attr('data-index', index);
            $(this).find('input, select').each(function() {
                var name = $(this).attr('name').replace(/\[\d+\]/, '[' + index + ']');
                $(this).attr('name', name);
            });
        });
    }
});

// User selection change
$(document).on('change', '.user-select', function() {
    var row = $(this).closest('.participant-row');
    var emailInput = row.find('.email-input');
    var nameInput = row.find('.name-input');
    
    if ($(this).val()) {
        // User selected - disable and clear external fields
        emailInput.prop('readonly', true).val('');
        nameInput.prop('readonly', true).val('');
        
        // Auto-populate email and name if user data is available via AJAX
        var userId = $(this).val();
        if (userId) {
            $.get('/users/get-user-data?id=' + userId, function(data) {
                if (data.success) {
                    emailInput.val(data.email);
                    nameInput.val(data.name);
                }
            });
        }
    } else {
        // No user selected - enable external fields
        emailInput.prop('readonly', false);
        nameInput.prop('readonly', false);
    }
});

// Email input change
$(document).on('input', '.email-input', function() {
    var row = $(this).closest('.participant-row');
    var userSelect = row.find('.user-select');
    
    if ($(this).val().trim() !== '') {
        // Email entered - clear user selection
        userSelect.val('');
    }
});

// Name input change
$(document).on('input', '.name-input', function() {
    var row = $(this).closest('.participant-row');
    var userSelect = row.find('.user-select');
    
    if ($(this).val().trim() !== '') {
        // Name entered - clear user selection if no email is set
        var emailInput = row.find('.email-input');
        if (emailInput.val().trim() !== '') {
            userSelect.val('');
        }
    }
});

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
JS;

$this->registerJs($js);

// Additional CSS
$this->registerCss(<<<CSS
.participants-section .card-header {
    border-radius: 8px 8px 0 0;
}
.participant-row {
    transition: all 0.3s ease;
}
.participant-row:hover {
    background-color: #f8f9fa;
    border-radius: 4px;
}
.remove-participant:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.form-control:readonly {
    background-color: #e9ecef;
    opacity: 1;
}
CSS
);
?>