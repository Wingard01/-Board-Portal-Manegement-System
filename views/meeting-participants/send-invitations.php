<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $meeting app\models\Meetings */
/* @var $participants app\models\MeetingParticipants[] */
/* @var $participantsWithEmail array */

$this->title = 'Send Invitations - ' . $meeting->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['meetings/index']];
$this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['meetings/view', 'id' => $meeting->id]];
$this->params['breadcrumbs'][] = ['label' => 'Participants', 'url' => ['index', 'meeting_id' => $meeting->id]];
$this->params['breadcrumbs'][] = 'Send Invitations';

$defaultSubject = "Meeting Invitation: " . $meeting->title;
$defaultMessage = "Dear [Participant Name],

You are invited to attend the following meeting:

Meeting: " . $meeting->title . "
Date: " . Yii::$app->formatter->asDate($meeting->start_time) . "
Time: " . Yii::$app->formatter->asTime($meeting->start_time) . "
Location: " . ($meeting->location ?: 'TBA') . "

Please confirm your attendance by updating your RSVP status.

Best regards,
" . Yii::$app->user->identity->username;
// First, prepare the PHP values for JavaScript
$previewMeetingTitle = addslashes($meeting->title);
$previewMeetingDate = addslashes(Yii::$app->formatter->asDate($meeting->start_time));
$previewMeetingTime = addslashes(Yii::$app->formatter->asTime($meeting->start_time));
$previewMeetingLocation = addslashes(Html::encode($meeting->location ?: 'TBA'));
$previewOrganizerName = addslashes(Yii::$app->user->identity->username);
?>

<style>
    /* Form header styling */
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
    
    .form-control:not(textarea),
    .form-select { height: 32px !important; padding: 4px 8px !important; font-size: 0.9rem; }
    textarea.form-control { min-height: 120px !important; font-size: 0.9rem; }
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
        justify-content: flex-end;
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
    
    .btn-outline-info {
        color: #17a2b8;
        border-color: #17a2b8;
    }
    
    .btn-outline-info:hover {
        background-color: #17a2b8;
        color: white;
    }
    
    /* Main container styling */
    .send-invitations-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        min-height: 100vh;
        padding: 20px;
    }
    
    .invitation-card-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 82, 204, 0.1);
        overflow: hidden;
        border: 1px solid #e1e8f0;
        margin-bottom: 30px;
    }
    
    .invitation-card-header {
        padding: 20px;
        border-bottom: 1px solid #e1e8f0;
    }
    
    .invitation-card-body {
        padding: 20px;
    }
    
    /* Meeting info box */
    .meeting-info-box {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }
    
    .meeting-info-box label {
        font-weight: 600;
        color: #495057;
        display: block;
        margin-bottom: 4px;
    }
    
    .meeting-info-box .value {
        color: #6c757d;
    }
    
    /* Alert boxes */
    .alert-box {
        border-radius: 6px;
        padding: 12px 15px;
        margin-bottom: 20px;
        font-size: 0.9rem;
    }
    
    .alert-warning {
        background-color: #fff3cd;
        border: 1px solid #ffeaa7;
        color: #856404;
    }
    
    .alert-info {
        background-color: #d1ecf1;
        border: 1px solid #bee5eb;
        color: #0c5460;
    }
    
    /* Recipient cards */
    .recipient-card {
        background: white;
        border: 1px solid #e1e8f0;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    
    .recipient-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border-color: #1a73e8;
    }
    
    .avatar-circle {
        width: 32px;
        height: 32px;
    }
    
    .avatar-initials {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 600;
        background-color: #e3f2fd;
        color: #1e88e5;
    }
    
    /* Badge styling */
    .badge {
        padding: 4px 8px;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 4px;
    }
    
    .badge-info { background-color: #17a2b8 !important; }
    
    /* Modal styling */
    .modal-content {
        border-radius: 12px;
        border: 1px solid #e1e8f0;
    }
    
    .modal-header {
        background-color: #f8fafc;
        border-bottom: 1px solid #e1e8f0;
    }
    
    @media (max-width: 768px) {
        .invitation-card-body {
            padding: 15px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .form-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="send-invitations-container">
    <div class="invitation-card-container">
        <div class="invitation-card-header">
            <!-- Title with icon -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-envelope"></i>
                </span>
                Send Meeting Invitations
            </h4>

            <!-- Decorative double line -->
            <hr class="double-line">

            <!-- Meeting Information -->
            <div class="meeting-info-box mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <label>Meeting Title</label>
                        <div class="value"><?= Html::encode($meeting->title) ?></div>
                    </div>
                    <div class="col-md-6">
                        <label>Meeting Time</label>
                        <div class="value">
                            <?= $meeting->start_time ? Yii::$app->formatter->asDate($meeting->start_time) . ' ' . Yii::$app->formatter->asTime($meeting->start_time, 'short') : 'Not set' ?>
                            <?= $meeting->end_time ? ' - ' . Yii::$app->formatter->asTime($meeting->end_time, 'short') : '' ?>
                        </div>
                    </div>
                </div>
                <?php if ($meeting->location): ?>
                    <div class="row mt-2">
                        <div class="col-12">
                            <label>Location</label>
                            <div class="value"><?= Html::encode($meeting->location) ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Alert Messages -->
            <?php if (empty($participantsWithEmail)): ?>
                <div class="alert-box alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    No participants have email addresses configured. Please add email addresses to participant profiles.
                </div>
            <?php else: ?>
                <div class="alert-box alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    This will send email invitations to <?= count($participantsWithEmail) ?> participant(s) with valid email addresses.
                </div>
            <?php endif; ?>
        </div>

        <div class="invitation-card-body">
            <?php $form = ActiveForm::begin([
                'id' => 'send-invitations-form',
                'options' => ['class' => 'needs-validation', 'novalidate' => true]
            ]); ?>

            <!-- Summary Statistics -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="recipient-card">
                        <h6 class="form-header mb-3">
                            <span class="icon-circle">
                                <i class="fa fa-calendar"></i>
                            </span>
                            Meeting Details
                        </h6>
                        <div class="mb-2">
                            <label class="small text-muted">Title</label>
                            <div><?= Html::encode($meeting->title) ?></div>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted">Date</label>
                            <div><?= Yii::$app->formatter->asDate($meeting->start_time) ?></div>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted">Time</label>
                            <div><?= Yii::$app->formatter->asTime($meeting->start_time) ?></div>
                        </div>
                        <?php if ($meeting->location): ?>
                            <div class="mb-2">
                                <label class="small text-muted">Location</label>
                                <div><?= Html::encode($meeting->location) ?></div>
                            </div>
                        <?php endif; ?>
                        <?php if ($meeting->description): ?>
                            <div class="mb-2">
                                <label class="small text-muted">Description</label>
                                <div><?= Html::encode($meeting->description) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="recipient-card">
                        <h6 class="form-header mb-3">
                            <span class="icon-circle">
                                <i class="fa fa-users"></i>
                            </span>
                            Recipient Summary
                        </h6>
                        <div class="mb-2">
                            <label class="small text-muted">Total Participants</label>
                            <div class="font-weight-medium"><?= count($participants) ?></div>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted">With Email Addresses</label>
                            <div class="font-weight-medium text-primary"><?= count($participantsWithEmail) ?></div>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted">Without Email Addresses</label>
                            <div class="font-weight-medium text-secondary"><?= count($participants) - count($participantsWithEmail) ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email Content -->
            <div class="mb-4">
                <h5 class="form-header mb-3">
                    <span class="icon-circle">
                        <i class="fa fa-edit"></i>
                    </span>
                    Email Content
                </h5>
                <hr class="double-line">
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="subject" class="form-label">Email Subject</label>
                        <input type="text" 
                               id="subject" 
                               name="subject" 
                               class="form-control" 
                               value="<?= Html::encode($defaultSubject) ?>"
                               required>
                        <div class="field-hint">Customize the subject line for the invitation email</div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <label for="message" class="form-label">Email Message</label>
                        <textarea id="message" 
                                  name="message" 
                                  rows="8" 
                                  class="form-control" 
                                  placeholder="Enter your invitation message here..."
                                  required><?= Html::encode($defaultMessage) ?></textarea>
                        <div class="field-hint">
                            <strong>Available placeholders:</strong> 
                            [Participant Name], [Meeting Title], [Meeting Date], [Meeting Time], [Meeting Location], [Organizer Name]
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recipients List -->
            <?php if (!empty($participantsWithEmail)): ?>
                <div class="mb-4">
                    <h5 class="form-header mb-3">
                        <span class="icon-circle">
                            <i class="fa fa-user-check"></i>
                        </span>
                        Recipients (<?= count($participantsWithEmail) ?>)
                    </h5>
                    <hr class="double-line">
                    
                    <div class="row">
                        <?php foreach ($participantsWithEmail as $index => $participant): ?>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="recipient-card">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle mr-3">
                                            <div class="avatar-initials">
                                                <?= strtoupper(substr($participant->user->username, 0, 1)) ?>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="font-weight-medium"><?= Html::encode($participant->user->username) ?></div>
                                            <div class="small text-muted"><?= Html::encode($participant->user->email) ?></div>
                                            <?php if ($participant->role_name): ?>
                                                <span class="badge badge-info mt-1"><?= Html::encode($participant->role_name) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Form Actions -->
            <div class="form-actions">
                <div>
                    <?= Html::a(
                        '<i class="fa fa-arrow-left"></i> Back to Participants',
                        ['index', 'meeting_id' => $meeting->id],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                </div>
                <div class="d-flex gap-2">
                    <!-- Preview Button -->
                    <?= Html::button('<i class="fas fa-eye"></i> Preview', [
                        'class' => 'btn btn-outline-info',
                        'id' => 'preview-email'
                    ]) ?>
                    
                    <?php if (!empty($participantsWithEmail)): ?>
                        <?= Html::submitButton('<i class="fas fa-paper-plane"></i> Send Invitations', [
                            'class' => 'btn btn-submit',
                            'data' => [
                                'confirm' => 'Are you sure you want to send invitations to ' . count($participantsWithEmail) . ' participant(s)?',
                                'method' => 'post',
                            ]
                        ]) ?>
                    <?php else: ?>
                        <?= Html::button('<i class="fas fa-paper-plane"></i> Send Invitations', [
                            'class' => 'btn btn-submit disabled',
                            'disabled' => true,
                            'title' => 'No participants with email addresses'
                        ]) ?>
                    <?php endif; ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
<?php
// JavaScript for functionality
$this->registerJs(<<<JS
$(document).ready(function() {
    // Form validation and confirmation
    $('#send-invitations-form').on('submit', function(e) {
        if (!confirm('Are you sure you want to send invitations to all selected participants?')) {
            e.preventDefault();
            return false;
        }
        
        // Show loading state
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Sending...').prop('disabled', true);
        
        return true;
    });
    
    // Preview email functionality - simple version
    $('#preview-email').click(function() {
        var subject = $('#subject').val();
        var message = $('#message').val();
        
        $('#preview-subject').text(subject);
        // Show the message with line breaks but keep placeholders
        $('#preview-message').html(message.replace(/\n/g, '<br>'));
        
        $('#email-preview-modal').modal('show');
    });
    
    // Initialize tooltips
    $('[title]').tooltip({
        trigger: 'hover',
        placement: 'top'
    });
});
JS
);
?>

<!-- Preview Modal -->
<div class="modal fade" id="email-preview-modal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title form-header" id="previewModalLabel">
                    <span class="icon-circle">
                        <i class="fa fa-eye"></i>
                    </span>
                    Email Preview
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Subject:</label>
                    <div id="preview-subject" class="p-3 bg-light rounded border"></div>
                </div>
                <div>
                    <label class="form-label">Message:</label>
                    <div id="preview-message" class="p-3 bg-light rounded border" style="min-height: 200px;"></div>
                </div>
                <div class="alert-box alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    This is a preview. Actual emails will be personalized for each recipient.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">