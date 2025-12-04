<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var $this \yii\web\View */
/** @var $model \app\models\Meetings */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Helper function to safely get count of items (handles both arrays and objects)
function safeCount($items) {
    if (is_array($items)) {
        return count($items);
    } elseif (is_object($items)) {
        // Check if it's a query object that can be counted
        if (method_exists($items, 'count')) {
            return $items->count();
        }
        // If it's a single object, return 1
        return 1;
    }
    return 0;
}

// Helper function to check if items exist
function hasItems($items) {
    return safeCount($items) > 0;
}

// Load all related data
$participants = $model->participants ?: [];
$agendaItems = $model->agendaItems ?: [];
$minutes = $model->minutes;
$resolutions = $model->resolutions;
$actionItems = $model->actionItems ?: [];

// Check if all sections have data
$hasAllData = hasItems($participants) && hasItems($agendaItems) && 
              hasItems($minutes) && hasItems($resolutions) && hasItems($actionItems);
?>

<style>
    :root {
        --primary-blue: #007bff;
        --secondary-blue: #e9f1ff;
        --dark-blue: #0056b3;
        --light-blue: #f8f9fa;
        --border-blue: #d1e0ff;
        --accent-blue: #4d94ff;
        --success-green: #28a745;
        --warning-yellow: #ffc107;
    }

    body {
        background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
    }

    .meetings-view {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    .page-title {
        color: var(--primary-blue);
        font-weight: 600;
        font-size: 1.8rem;
        border-bottom: 2px solid var(--border-blue);
        padding-bottom: 0.5rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .completion-status {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .completion-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .completion-badge.complete {
        background-color: rgba(40, 167, 69, 0.1);
        color: var(--success-green);
        border: 1px solid var(--success-green);
    }

    .completion-badge.incomplete {
        background-color: rgba(255, 193, 7, 0.1);
        color: var(--warning-yellow);
        border: 1px solid var(--warning-yellow);
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        margin-top: 0.5rem;
    }

    .action-buttons .btn {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        font-weight: 500;
        padding: 0.45rem 1rem;
        border-radius: 6px;
        transition: all 0.3s ease;
        position: relative;
    }

    .btn-update {
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
        color: #fff;
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545, #ff6b7a);
        color: #fff;
    }

    .btn-sync {
        background: linear-gradient(135deg, var(--success-green), #5cd97d);
        color: #fff;
    }

    .btn-sync:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn-info {
        background: linear-gradient(135deg, #17a2b8, #5bc0de);
        color: #fff;
    }

    .btn-success {
        background: linear-gradient(135deg, #28a745, #5cd97d);
        color: #fff;
    }

    .btn-warning {
        background: linear-gradient(135deg, #ffc107, #ffd861);
        color: #212529;
    }

    .btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    /* Tab Indicators */
    .nav-tabs {
        margin-top: 1.5rem;
        background: var(--light-blue);
        border-radius: 8px 8px 0 0;
        padding: 0.5rem;
        border-bottom: 1px solid var(--border-blue);
        position: relative;
    }

    .tab-indicator {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
    }

    .tab-indicator.complete i {
        color: var(--success-green);
    }

    .tab-indicator.incomplete i {
        color: var(--warning-yellow);
    }

    .nav-tabs .nav-link {
        color: #495057;
        font-weight: 500;
        border: none;
        padding: 0.75rem 1.25rem;
        border-radius: 6px 6px 0 0;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-tabs .nav-link.has-data::after {
        content: '✓';
        position: absolute;
        top: 5px;
        right: 5px;
        color: var(--success-green);
        font-size: 0.8rem;
    }

    .nav-tabs .nav-link:hover,
    .nav-tabs .nav-link.active {
        color: var(--primary-blue);
        background: #fff;
    }

    .tab-content {
        background: #fff;
        border: 1px solid var(--border-blue);
        border-radius: 0 0 8px 8px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        min-height: 400px;
    }

    /* Status Messages */
    .status-message {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
        max-width: 400px;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Loading Overlay */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.9);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        display: none;
    }

    .loading-spinner {
        width: 50px;
        height: 50px;
        border: 5px solid var(--light-blue);
        border-top-color: var(--primary-blue);
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    .loading-text {
        margin-top: 1rem;
        color: var(--primary-blue);
        font-weight: 500;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    @media (max-width: 768px) {
        .action-buttons {
            flex-direction: column;
        }
        .action-buttons .btn {
            width: 100%;
            justify-content: center;
        }
        .tab-indicator {
            position: static;
            transform: none;
            margin-top: 0.5rem;
            justify-content: center;
        }
    }
</style>

<div class="meetings-view">
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
        <div class="loading-text" id="loadingText">Sending emails...</div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap">
            <div style="flex: 1;">
                <h3 class="page-title">
                    <?= Html::encode($this->title) ?>
                    <span class="completion-status">
                        <span class="completion-badge <?= $hasAllData ? 'complete' : 'incomplete' ?>">
                            <i class="fas fa-<?= $hasAllData ? 'check-circle' : 'exclamation-circle' ?>"></i>
                            <?= $hasAllData ? 'Ready to Sync & Send' : 'Complete All Sections First' ?>
                        </span>
                    </span>
                </h3>
            </div>
            <div class="action-buttons">
                <?= Html::a('<i class="fas fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-update']) ?>
                <?= Html::a('<i class="fas fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-delete',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this meeting?',
                        'method' => 'post',
                    ],
                ]) ?>
                
              <!-- Sync Calendar & Send Emails Button -->
<?php if ($hasAllData): ?>
    <?= Html::a('<i class="fas fa-calendar-alt"></i> Sync Calendar & Send Emails', 
        ['sync-to-calendar', 'id' => $model->id], 
        [
            'class' => 'btn btn-sync',
            'id' => 'syncAndSendBtn',
            'data-toggle' => 'tooltip',
            'title' => 'Sync to calendar and send emails to participants',
            'onclick' => 'return showSyncLoading(this);'
        ]
    ) ?>
<?php else: ?>
    <button type="button" class="btn btn-sync disabled" 
            data-toggle="tooltip" 
            title="Complete agenda and add participants to enable this feature">
        <i class="fas fa-calendar-alt"></i> Sync Calendar & Send Emails
    </button>
<?php endif; ?>
            </div>
        </div>

        <div class="card-body">
            <!-- Status Messages Container -->
            <div id="statusMessages"></div>

            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs" id="meetingTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active has-data" id="details-tab" data-toggle="tab" href="#details">
                        Details
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= hasItems($participants) ? 'has-data' : '' ?>" id="participants-tab" data-toggle="tab" href="#participants">
                        Participants (<?= safeCount($participants) ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= hasItems($agendaItems) ? 'has-data' : '' ?>" id="agenda-tab" data-toggle="tab" href="#agenda">
                        Agenda (<?= safeCount($agendaItems) ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= hasItems($minutes) ? 'has-data' : '' ?>" id="minutes-tab" data-toggle="tab" href="#minutes">
                        Minutes (<?= safeCount($minutes) ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= hasItems($resolutions) ? 'has-data' : '' ?>" id="resolutions-tab" data-toggle="tab" href="#resolutions">
                        Resolutions (<?= safeCount($resolutions) ?>)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= hasItems($actionItems) ? 'has-data' : '' ?>" id="actions-tab" data-toggle="tab" href="#actions">
                        Action Items (<?= safeCount($actionItems) ?>)
                    </a>
                </li>
                <div class="tab-indicator <?= $hasAllData ? 'complete' : 'incomplete' ?>">
                    <i class="fas fa-<?= $hasAllData ? 'check-circle' : 'exclamation-circle' ?>"></i>
                    <?= $hasAllData ? 'All sections complete' : 'Some sections incomplete' ?>
                </div>
            </ul>

            <div class="tab-content" id="meetingTabsContent">
                <div class="tab-pane fade show active" id="details">
                    <?= $this->render('_details', ['meeting' => $model]) ?>
                </div>
                <div class="tab-pane fade" id="participants">
                    <?= $this->render('_participants', [
                        'meeting' => $model,
                        'participants' => $participants
                    ]) ?>
                </div>
                <div class="tab-pane fade" id="agenda">
                    <?= $this->render('_agenda', [
                        'meeting' => $model,
                        'agendaItems' => $agendaItems
                    ]) ?>
                </div>
                <div class="tab-pane fade" id="minutes">
                    <?= $this->render('_minutes', [
                        'meeting' => $model,
                        'minutes' => $minutes
                    ]) ?>
                </div>
                <div class="tab-pane fade" id="resolutions">
                    <?= $this->render('_resolutions', [
                        'meeting' => $model,
                        'resolutions' => $resolutions
                    ]) ?>
                </div>
                <div class="tab-pane fade" id="actions">
                    <?= $this->render('_actions', [
                        'meeting' => $model,
                        'actionItems' => $actionItems
                    ]) ?>
                </div>
            </div>

            <!-- Email Preview Modal -->
            <div class="modal fade" id="emailPreviewModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="fas fa-envelope mr-2"></i>
                                Email Preview
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="emailPreviewContent"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="confirmSendBtn">
                                <i class="fas fa-paper-plane mr-2"></i>
                                Confirm & Send All
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// JavaScript for handling the sync and email functionality
$this->registerJs(<<<JS
$(document).ready(function() {
    // Tab activation
    $('#meetingTabs a').on('click', function (e) {
        e.preventDefault();
        $(this).tab('show');
    });

    // Sync Calendar & Send Emails Button
    $('#syncAndSendBtn').on('click', function() {
        if (!confirm('This will send complete meeting summary emails to all participants with calendar integration. Continue?')) {
            return;
        }

        var \$btn = $(this);
        var \$spinner = $('#syncSpinner');
        
        // Show loading state
        \$btn.prop('disabled', true);
        \$spinner.removeClass('d-none');
        $('#loadingOverlay').show();
        $('#loadingText').text('Preparing and sending emails...');

        // Send emails directly
        $.ajax({
            url: 'sync-and-send',
            type: 'POST',
            data: {
                id: {$model->id},
                _csrf: yii.getCsrfToken()
            },
            dataType: 'json',
            success: function(response) {
                $('#loadingOverlay').hide();
                \$spinner.addClass('d-none');
                \$btn.prop('disabled', false);
                
                if (response.success) {
                    showStatus('success', 
                        '✓ ' + response.sentCount + ' emails sent successfully! ' +
                        (response.failedCount > 0 ? response.failedCount + ' failed.' : '') +
                        ' Calendar links included in emails.'
                    );
                    
                    // Update button text temporarily
                    var originalText = \$btn.html();
                    \$btn.html('<i class="fas fa-check"></i> Sent Successfully');
                    setTimeout(function() {
                        \$btn.html(originalText);
                    }, 3000);
                    
                } else {
                    showStatus('error', 'Failed to send emails: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                $('#loadingOverlay').hide();
                \$spinner.addClass('d-none');
                \$btn.prop('disabled', false);
                showStatus('error', 'Error sending emails: ' + error);
            }
        });
    });

    // Test Email Button
    $('#testEmailBtn').on('click', function(e) {
        e.preventDefault();
        
        if (!confirm('Send a test email to yourself with all meeting data?')) {
            return false;
        }

        var \$btn = $(this);
        var originalText = \$btn.html();
        
        \$btn.html('<span class="spinner-border spinner-border-sm mr-2" role="status"></span>Sending...');
        \$btn.prop('disabled', true);
        
        $('#loadingOverlay').show();
        $('#loadingText').text('Sending test email...');

        $.ajax({
            url: 'test-email',
            type: 'POST',
            data: {
                id: {$model->id},
                _csrf: yii.getCsrfToken()
            },
            dataType: 'json',
            success: function(response) {
                $('#loadingOverlay').hide();
                if (response.success) {
                    showStatus('success', response.message);
                } else {
                    showStatus('error', response.message);
                }
            },
            error: function(xhr, status, error) {
                $('#loadingOverlay').hide();
                showStatus('error', 'Error sending test email: ' + error);
            },
            complete: function() {
                setTimeout(function() {
                    \$btn.html(originalText);
                    \$btn.prop('disabled', false);
                }, 2000);
            }
        });

        return false;
    });
    
    // Preview Email Button (optional - add to your HTML if you want preview)
    $('#previewEmailBtn').on('click', function(e) {
        e.preventDefault();
        
        var \$btn = $(this);
        \$btn.html('<span class="spinner-border spinner-border-sm mr-2" role="status"></span>Loading...');
        \$btn.prop('disabled', true);

        $.ajax({
            url: 'preview-email',
            type: 'GET',
            data: { id: {$model->id} },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#emailPreviewContent').html(response.preview);
                    $('#emailPreviewModal').modal('show');
                } else {
                    showStatus('error', 'Failed to load preview: ' + response.message);
                }
            },
            error: function() {
                showStatus('error', 'Error loading preview');
            },
            complete: function() {
                \$btn.html('<i class="fas fa-eye mr-2"></i>Preview Email');
                \$btn.prop('disabled', false);
            }
        });
    });

    // Confirm Send Button in Preview Modal
    $('#confirmSendBtn').on('click', function() {
        $('#emailPreviewModal').modal('hide');
        $('#syncAndSendBtn').click();
    });

    // Helper function to show status messages
    function showStatus(type, message) {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        var alert = $('<div class="alert ' + alertClass + ' alert-dismissible fade show status-message" role="alert">' +
            '<i class="fas ' + icon + ' mr-2"></i>' +
            message +
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
            '<span aria-hidden="true">&times;</span>' +
            '</button>' +
            '</div>');

        $('#statusMessages').html(alert);
        
        // Auto-remove after 5 seconds
        setTimeout(function() {
            alert.alert('close');
        }, 5000);
    }

    // Check data completeness on tab change
    $('#meetingTabs a').on('shown.bs.tab', function(e) {
        updateCompletionStatus();
    });

    function updateCompletionStatus() {
        // Check if all sections have data
        var allComplete = true;
        
        // Check each section
        if ($('#participants-tab').text().includes('(0)')) {
            allComplete = false;
            $('#participants-tab').removeClass('has-data');
        } else {
            $('#participants-tab').addClass('has-data');
        }
        
        if ($('#agenda-tab').text().includes('(0)')) {
            allComplete = false;
            $('#agenda-tab').removeClass('has-data');
        } else {
            $('#agenda-tab').addClass('has-data');
        }
        
        // Minutes and resolutions might be optional, adjust based on your requirements
        if ($('#minutes-tab').text().includes('(0)')) {
            $('#minutes-tab').removeClass('has-data');
        } else {
            $('#minutes-tab').addClass('has-data');
        }
        
        if ($('#resolutions-tab').text().includes('(0)')) {
            $('#resolutions-tab').removeClass('has-data');
        } else {
            $('#resolutions-tab').addClass('has-data');
        }
        
        if ($('#actions-tab').text().includes('(0)')) {
            $('#actions-tab').removeClass('has-data');
        } else {
            $('#actions-tab').addClass('has-data');
        }
        
        // Update sync button state
        $('#syncAndSendBtn').prop('disabled', !allComplete);
        
        // Update completion badge
        var \$badge = $('.completion-badge');
        if (allComplete) {
            \$badge.removeClass('incomplete').addClass('complete');
            \$badge.html('<i class="fas fa-check-circle"></i> Ready to Sync & Send');
        } else {
            \$badge.removeClass('complete').addClass('incomplete');
            \$badge.html('<i class="fas fa-exclamation-circle"></i> Complete Required Sections First');
        }
    }

    // Initialize completion status
    updateCompletionStatus();
});
JS
);
?>