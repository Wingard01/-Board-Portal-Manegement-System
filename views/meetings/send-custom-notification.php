<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Users;

/** @var yii\web\View $this */
/** @var app\models\Meetings $meeting */
/** @var app\models\MeetingParticipants[] $participants */
/** @var app\models\CustomNotificationForm $model */

$this->title = 'Send Custom Notification - ' . $meeting->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['view', 'id' => $meeting->id]];
$this->params['breadcrumbs'][] = 'Send Custom Notification';

// Create the URL for AJAX call
$getUsersUrl = Yii::$app->urlManager->createUrl(['meetings/get-users']);
?>

<style>
:root {
    --primary-blue: #007bff;
    --secondary-blue: #e9f1ff;
    --dark-blue: #0056b3;
    --light-blue: #f8f9fa;
    --border-blue: #d1e0ff;
    --accent-blue: #4d94ff;
}

body {
    background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
}

.meetings-send-custom-notification {
    background: transparent;
}

.card {
    border: 2px solid var(--border-blue);
    box-shadow: 0 4px 6px rgba(0, 123, 255, 0.1);
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
    border-bottom: 2px solid var(--dark-blue);
    padding: 20px 25px;
}

.card-title {
    color: white;
    margin: 0;
    font-weight: 600;
    font-size: 1.5rem;
}

.card-body {
    background-color: var(--light-blue);
    padding: 30px;
}

.meeting-info {
    background: linear-gradient(135deg, var(--secondary-blue), #d4e3ff);
    border: 1px solid var(--border-blue);
    border-left: 4px solid var(--primary-blue);
    padding: 25px;
    margin-bottom: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0, 123, 255, 0.1);
}

.meeting-info h5 {
    color: var(--dark-blue);
    font-weight: 600;
    border-bottom: 2px solid var(--primary-blue);
    padding-bottom: 12px;
    margin-bottom: 20px;
    font-size: 1.2rem;
}

.meeting-info p {
    color: #333;
    margin-bottom: 12px;
    font-size: 1rem;
}

.meeting-info strong {
    color: var(--dark-blue);
    font-weight: 600;
}

.form-group label {
    color: var(--dark-blue);
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 8px;
}

.form-control {
    border: 2px solid var(--border-blue);
    border-radius: 8px;
    padding: 12px 15px;
    color: #333;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.participants-list {
    border: 2px solid var(--border-blue);
    border-radius: 10px;
    padding: 25px;
    max-height: 400px;
    overflow-y: auto;
    background-color: white;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0, 123, 255, 0.1);
}

.participants-list h6 {
    color: var(--dark-blue);
    border-bottom: 2px solid var(--border-blue);
    padding-bottom: 12px;
    margin-bottom: 20px;
    font-weight: 600;
    font-size: 1.1rem;
}

.additional-users {
    border: 2px dashed var(--primary-blue);
    border-radius: 10px;
    padding: 25px;
    background-color: var(--secondary-blue);
    margin-top: 20px;
    box-shadow: 0 2px 4px rgba(0, 123, 255, 0.1);
}

.additional-users h6 {
    color: var(--primary-blue);
    border-bottom: 2px solid var(--primary-blue);
    padding-bottom: 12px;
    margin-bottom: 20px;
    font-weight: 600;
    font-size: 1.1rem;
}

.form-check {
    padding: 15px;
    border-bottom: 1px solid var(--border-blue);
    border-radius: 8px;
    margin-bottom: 12px;
    transition: all 0.3s ease;
}

.form-check:hover {
    background-color: var(--secondary-blue);
}

.form-check-input {
    transform: scale(1.3);
    margin-right: 15px;
    border: 2px solid var(--border-blue);
}

.form-check-input:checked {
    background-color: var(--primary-blue);
    border-color: var(--primary-blue);
}

.form-check-label {
    color: #333;
    font-size: 1rem;
    font-weight: 500;
}

.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 500;
    font-size: 0.85rem;
    margin-left: 8px;
}

.btn {
    border: none;
    border-radius: 8px;
    padding: 12px 30px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-success {
    background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
    color: white;
}

.btn-success:hover {
    background: linear-gradient(135deg, var(--dark-blue), #004085);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
}

.btn-danger {
    background: linear-gradient(135deg, #dc3545, #c82333);
    color: white;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #c82333, #a71e2a);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
}

.btn-outline-primary {
    border: 2px solid var(--primary-blue);
    color: var(--primary-blue);
    background: transparent;
}

.btn-outline-primary:hover {
    background: var(--primary-blue);
    color: white;
    transform: translateY(-2px);
}

.btn-outline-success {
    border: 2px solid #28a745;
    color: #28a745;
    background: transparent;
}

.btn-outline-success:hover {
    background: #28a745;
    color: white;
    transform: translateY(-2px);
}

.btn-outline-danger {
    border: 2px solid #dc3545;
    color: #dc3545;
    background: transparent;
}

.btn-outline-danger:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
}

.btn-light {
    background: white;
    color: var(--dark-blue);
    border: 2px solid white;
    font-weight: 600;
}

.btn-light:hover {
    background: var(--secondary-blue);
    border-color: var(--border-blue);
    transform: translateY(-2px);
}

.text-danger {
    color: #dc3545 !important;
    font-weight: 600;
}

.text-muted {
    color: #6c757d !important;
}

.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid var(--primary-blue);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-right: 8px;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<div class="meetings-send-custom-notification">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="mdi mdi-email-send"></i> <?= Html::encode($this->title) ?>
                        </h3>
                        <?= Html::a('<i class="mdi mdi-arrow-left"></i> Back to Meeting', ['view', 'id' => $meeting->id], [
                            'class' => 'btn btn-light'
                        ]) ?>
                    </div>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="meeting-info">
                                <h5>
                                    <i class="mdi mdi-information"></i> Meeting Information
                                </h5>
                                <p>
                                    <strong>Title:</strong> 
                                    <span><?= Html::encode($meeting->title) ?></span>
                                </p>
                                <p>
                                    <strong>Date:</strong> 
                                    <span>
                                    <?php 
                                    try {
                                        if (isset($meeting->meeting_date)) {
                                            echo Yii::$app->formatter->asDatetime($meeting->meeting_date);
                                        } elseif (isset($meeting->date)) {
                                            echo Yii::$app->formatter->asDatetime($meeting->date);
                                        } elseif (method_exists($meeting, 'getMeetingDate')) {
                                            echo Yii::$app->formatter->asDatetime($meeting->getMeetingDate());
                                        } else {
                                            echo 'Date not specified';
                                        }
                                    } catch (Exception $e) {
                                        echo 'Date not available';
                                    }
                                    ?>
                                    </span>
                                </p>
                                <p>
                                    <strong>Location:</strong> 
                                    <span><?= Html::encode($meeting->location ?? 'Not specified') ?></span>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <?= $form->field($model, 'subject')->textInput([
                                'maxlength' => true,
                                'value' => 'Update: ' . $meeting->title
                            ]) ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <?= $form->field($model, 'custom_message')->textarea([
                                'rows' => 8,
                                'placeholder' => "Dear Participant,\n\nThis is a notification regarding the upcoming meeting...\n\nMeeting Details:\n- Date: " . (isset($meeting->meeting_date) ? Yii::$app->formatter->asDatetime($meeting->meeting_date) : 'TBD') . "\n- Location: " . ($meeting->location ?? 'TBD') . "\n\nBest regards,\n" . Yii::$app->name
                            ]) ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <label class="control-label">
                                        <i class="mdi mdi-account-multiple"></i> Select Participants
                                    </label>
                                    <div>
                                        <button type="button" class="btn btn-outline-success btn-sm me-2" id="add-users">
                                            <i class="mdi mdi-account-plus"></i> Add from Users
                                        </button>
                                        <button type="button" class="btn btn-outline-primary btn-sm me-2" id="select-all">
                                            <i class="mdi mdi-check-all"></i> Select All
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm" id="deselect-all">
                                            <i class="mdi mdi-close-box-multiple"></i> Deselect All
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Existing Participants -->
                                <div class="participants-list">
                                    <h6>
                                        <i class="mdi mdi-account-group"></i> Current Meeting Participants
                                    </h6>
                                    <?php if (empty($participants)): ?>
                                        <p class="text-muted">No participants added to this meeting yet.</p>
                                    <?php else: ?>
                                        <?php foreach ($participants as $participant): ?>
                                            <div class="form-check mb-3">
                                                <?= Html::checkbox(
                                                    "participants[]", 
                                                    true, 
                                                    [
                                                        'value' => $participant->id,
                                                        'class' => 'form-check-input participant-checkbox',
                                                        'id' => 'participant-' . $participant->id
                                                    ]
                                                ) ?>
                                                <label class="form-check-label" for="participant-<?= $participant->id ?>">
                                                    <strong><?= Html::encode($participant->getParticipantName()) ?></strong>
                                                    <?php if ($participant->getParticipantEmail()): ?>
                                                        - <span style="color: var(--primary-blue);"><?= Html::encode($participant->getParticipantEmail()) ?></span>
                                                    <?php else: ?>
                                                        <span class="text-danger">(No email address)</span>
                                                    <?php endif; ?>
                                                    <span class="badge" style="background: <?= $participant->isChairperson() ? 'linear-gradient(135deg, #dc3545, #c82333)' : ($participant->isSecretary() ? 'linear-gradient(135deg, var(--primary-blue), var(--dark-blue))' : 'linear-gradient(135deg, #6c757d, #5a6268)') ?>; color: white;">
                                                        <?= Html::encode($participant->getRoleName()) ?>
                                                    </span>
                                                    <span class="badge" style="background: <?= $participant->status === 'accepted' ? 'linear-gradient(135deg, #28a745, #218838)' : ($participant->status === 'declined' ? 'linear-gradient(135deg, #dc3545, #c82333)' : 'linear-gradient(135deg, #ffc107, #e0a800)') ?>; color: white;">
                                                        <?= ucfirst($participant->status) ?>
                                                    </span>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Additional Users from Database -->
                                <div class="additional-users" style="display: none;">
                                    <h6>
                                        <i class="mdi mdi-account-multiple-plus"></i> Additional Users from Database
                                        <small class="text-muted">(Users with email addresses)</small>
                                    </h6>
                                    <div id="users-list">
                                        <div class="text-center">
                                            <div class="loading-spinner"></div>
                                            <span class="text-muted">Loading users...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="form-group" style="border-top: 2px solid var(--border-blue); padding-top: 25px;">
                                <?= Html::submitButton('<i class="mdi mdi-send"></i> Send Notifications', [
                                    'class' => 'btn btn-success me-3',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to send these notifications?',
                                        'method' => 'post',
                                    ]
                                ]) ?>
                                <?= Html::a('<i class="mdi mdi-close"></i> Cancel', ['view', 'id' => $meeting->id], [
                                    'class' => 'btn btn-danger'
                                ]) ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
    // Select All / Deselect All functionality
    $('#select-all').on('click', function() {
        $('.participant-checkbox, .user-checkbox').prop('checked', true);
        $(this).addClass('active').removeClass('btn-outline-primary').addClass('btn-primary');
        $('#deselect-all').removeClass('active').removeClass('btn-primary').addClass('btn-outline-danger');
        updateCheckboxBackgrounds();
    });
    
    $('#deselect-all').on('click', function() {
        $('.participant-checkbox, .user-checkbox').prop('checked', false);
        $(this).addClass('active').removeClass('btn-outline-danger').addClass('btn-danger');
        $('#select-all').removeClass('active').removeClass('btn-primary').addClass('btn-outline-primary');
        updateCheckboxBackgrounds();
    });
    
    // Add Users from Database
    $('#add-users').on('click', function() {
        var additionalUsersSection = $('.additional-users');
        var button = $(this);
        
        if (additionalUsersSection.is(':visible')) {
            additionalUsersSection.hide();
            button.html('<i class="mdi mdi-account-plus"></i> Add from Users');
        } else {
            // Show loading state
            button.html('<div class="loading-spinner"></div> Loading...');
            button.prop('disabled', true);
            
            // Load users via AJAX
            $.get('{$getUsersUrl}', function(data) {
                $('#users-list').html(data);
                additionalUsersSection.show();
                button.html('<i class="mdi mdi-account-minus"></i> Hide Users');
                button.prop('disabled', false);
                updateCheckboxBackgrounds();
            }).fail(function(xhr, status, error) {
                $('#users-list').html('<div class="alert alert-danger">Failed to load users: ' + error + '</div>');
                additionalUsersSection.show();
                button.html('<i class="mdi mdi-account-plus"></i> Add from Users');
                button.prop('disabled', false);
            });
        }
    });
    
    // Checkbox change handler
    function handleCheckboxChange() {
        var checkbox = $(this);
        var label = checkbox.closest('.form-check').find('.form-check-label');
        
        // Show warning for participants without email
        if (label.find('.text-danger').length > 0 && checkbox.is(':checked')) {
            if (!confirm('This participant does not have an email address. Are you sure you want to select them?')) {
                checkbox.prop('checked', false);
            }
        }
        
        updateCheckboxBackgrounds();
    }
    
    // Update checkbox backgrounds
    function updateCheckboxBackgrounds() {
        $('.participant-checkbox, .user-checkbox').each(function() {
            if ($(this).is(':checked')) {
                $(this).closest('.form-check').css('background', 'var(--secondary-blue)');
            } else {
                $(this).closest('.form-check').css('background', 'transparent');
            }
        });
    }
    
    // Event delegation for dynamically loaded checkboxes
    $(document).on('change', '.participant-checkbox, .user-checkbox', handleCheckboxChange);
    
    // Initialize checked backgrounds
    updateCheckboxBackgrounds();
    
    // Form submission handler
    $('form').on('submit', function(e) {
        var selectedParticipants = $('.participant-checkbox:checked');
        var selectedUsers = $('.user-checkbox:checked');
        var totalSelected = selectedParticipants.length + selectedUsers.length;
        
        if (totalSelected === 0) {
            alert('Please select at least one participant to notify.');
            e.preventDefault();
            return false;
        }
        
        // Check if any selected users don't have email addresses
        var hasNoEmail = false;
        selectedParticipants.each(function() {
            var label = $(this).closest('.form-check').find('.form-check-label');
            if (label.find('.text-danger').length > 0) {
                hasNoEmail = true;
                return false; // break the loop
            }
        });
        
        if (hasNoEmail) {
            if (!confirm('Some selected participants do not have email addresses. They will not receive email notifications. Continue anyway?')) {
                e.preventDefault();
                return false;
            }
        }
        
        // Show loading state on submit
        var submitButton = $(this).find('button[type="submit"]');
        var originalText = submitButton.html();
        submitButton.html('<div class="loading-spinner"></div> Sending...').prop('disabled', true);
        
        // Re-enable button if form submission fails
        setTimeout(function() {
            submitButton.html(originalText).prop('disabled', false);
        }, 5000);
        
        return true;
    });
JS);
?>