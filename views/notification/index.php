<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $notifications array */

$this->title = 'All Notifications';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="notification-index">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="mdi mdi-bell"></i> <?= Html::encode($this->title) ?>
                    </h4>
                    
                    <?php if (!empty($notifications)): ?>
                        <div>
                            <?= Html::a(
                                '<i class="mdi mdi-check-all"></i> Mark All as Read',
                                '#',
                                [
                                    'class' => 'btn btn-sm btn-primary',
                                    'id' => 'mark-all-read-btn',
                                ]
                            ) ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="card-body p-0">
                    <?php if (empty($notifications)): ?>
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <i class="mdi mdi-bell-off" style="font-size: 64px; color: #ccc;"></i>
                            <h5 class="text-muted mt-3">No notifications yet</h5>
                            <p class="text-muted">You'll see notifications here when someone creates meetings, uploads documents, or requires your action.</p>
                            <a href="<?= Url::to(['/site/dashboard']) ?>" class="btn btn-primary mt-3">
                                <i class="mdi mdi-home"></i> Go to Dashboard
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Notifications List -->
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    <?php foreach ($notifications as $notification): ?>
                                        <tr class="notification-row <?= $notification->isUnread() ? 'unread-notification-row' : '' ?>" 
                                            data-notification-id="<?= $notification->id ?>"
                                            data-link="<?= $notification->link ?>">
                                            
                                            <!-- Icon -->
                                            <td style="width: 60px;" class="text-center">
                                                <div class="notification-icon-large <?= $notification->getBgClass() ?> text-white rounded-circle">
                                                    <i class="<?= $notification->getIconClass() ?>"></i>
                                                </div>
                                            </td>
                                            
                                            <!-- Content -->
                                            <td>
                                                <div class="notification-content-wrapper">
                                                    <h6 class="mb-1 font-weight-bold">
                                                        <?= Html::encode($notification->title) ?>
                                                        <?php if ($notification->isUnread()): ?>
                                                            <span class="badge badge-danger ml-2">New</span>
                                                        <?php endif; ?>
                                                    </h6>
                                                    <p class="mb-1 text-dark">
                                                        <?= Html::encode($notification->message) ?>
                                                    </p>
                                                    <small class="text-muted">
                                                        <i class="mdi mdi-clock-outline"></i>
                                                        <?= $notification->getTimeAgo() ?>
                                                        
                                                        <?php if ($notification->is_read && $notification->read_at): ?>
                                                            <span class="ml-3">
                                                                <i class="mdi mdi-check"></i>
                                                                Read <?= Yii::$app->formatter->asRelativeTime($notification->read_at) ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </small>
                                                </div>
                                            </td>
                                            
                                            <!-- Type Badge -->
                                            <td style="width: 100px;" class="text-center">
                                                <span class="badge badge-secondary text-uppercase">
                                                    <?= $notification->type ?>
                                                </span>
                                            </td>
                                            
                                            <!-- Actions -->
                                            <td style="width: 100px;" class="text-center">
                                                <?php if ($notification->link): ?>
                                                    <a href="<?= $notification->link ?>" 
                                                       class="btn btn-sm btn-outline-primary"
                                                       title="View">
                                                        <i class="mdi mdi-eye"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($notifications)): ?>
                    <div class="card-footer text-center">
                        <small class="text-muted">
                            Showing <?= count($notifications) ?> notification(s)
                        </small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
// JavaScript for marking notifications as read
$this->registerJs(<<<JS
    // Mark individual notification as read on click
    $('.notification-row[data-notification-id]').on('click', function(e) {
        // Don't trigger if clicking the view button directly
        if ($(e.target).closest('.btn').length) {
            return;
        }
        
        var notificationId = $(this).data('notification-id');
        var link = $(this).data('link');
        var element = $(this);
        
        // Mark as read
        $.ajax({
            url: '/notification/mark-read',
            type: 'POST',
            data: {
                id: notificationId,
                _csrf: yii.getCsrfToken()
            },
            success: function(response) {
                if (response.success) {
                    // Remove unread styling
                    element.removeClass('unread-notification-row');
                    element.find('.badge-danger').remove();
                    
                    // Navigate to link if exists
                    if (link) {
                        window.location.href = link;
                    }
                }
            },
            error: function() {
                console.error('Failed to mark notification as read');
                // Still navigate even if marking fails
                if (link) {
                    window.location.href = link;
                }
            }
        });
    });
    
    // Mark all as read button
    $('#mark-all-read-btn').on('click', function(e) {
        e.preventDefault();
        
        if (!confirm('Mark all notifications as read?')) {
            return;
        }
        
        var button = $(this);
        var originalText = button.html();
        
        // Show loading state
        button.html('<i class="mdi mdi-loading mdi-spin"></i> Marking...');
        button.prop('disabled', true);
        
        $.ajax({
            url: '/notification/mark-all-read',
            type: 'POST',
            data: {
                _csrf: yii.getCsrfToken()
            },
            success: function(response) {
                if (response.success) {
                    // Remove all unread styling
                    $('.notification-row').removeClass('unread-notification-row');
                    $('.badge-danger').remove();
                    
                    // Show success message
                    showNotification('success', response.message || 'All notifications marked as read');
                    
                    // Reload page after 1 second
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    showNotification('error', 'Failed to mark notifications as read');
                    button.html(originalText);
                    button.prop('disabled', false);
                }
            },
            error: function() {
                showNotification('error', 'An error occurred');
                button.html(originalText);
                button.prop('disabled', false);
            }
        });
    });
    
    // Helper function to show notification messages
    function showNotification(type, message) {
        var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        var alertHtml = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                        message +
                        '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                        '<span aria-hidden="true">&times;</span>' +
                        '</button>' +
                        '</div>';
        
        $('.notification-index').prepend(alertHtml);
        
        // Auto dismiss after 3 seconds
        setTimeout(function() {
            $('.alert').alert('close');
        }, 3000);
    }
    
    // Add hover effect cursor
    $('.notification-row').css('cursor', 'pointer');
JS
, \yii\web\View::POS_READY);

// CSS for notification page
$this->registerCss(<<<CSS
    /* Notification icon styling */
    .notification-icon-large {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin: 0 auto;
    }
    
    /* Notification row styling */
    .notification-row {
        border-left: 4px solid transparent;
        transition: all 0.3s ease;
    }
    
    .notification-row:hover {
        background-color: #f8f9fa;
        transform: translateX(3px);
    }
    
    .notification-row.unread-notification-row {
        border-left-color: #007bff;
        background-color: #f0f8ff;
    }
    
    .notification-row.unread-notification-row:hover {
        background-color: #e6f2ff;
    }
    
    /* Table styling */
    .table tbody tr {
        border-bottom: 1px solid #dee2e6;
    }
    
    .table tbody tr:last-child {
        border-bottom: none;
    }
    
    .table td {
        vertical-align: middle;
        padding: 1rem;
    }
    
    /* Notification content */
    .notification-content-wrapper {
        padding: 0.5rem 0;
    }
    
    /* Empty state */
    .mdi-bell-off {
        opacity: 0.3;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table td {
            padding: 0.75rem 0.5rem;
        }
        
        .notification-icon-large {
            width: 40px;
            height: 40px;
            font-size: 20px;
        }
        
        .badge.text-uppercase {
            font-size: 0.7rem;
        }
    }
    
    /* Button styling */
    .btn-outline-primary:hover {
        transform: scale(1.1);
    }
    
    /* Loading animation */
    .mdi-spin {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
CSS
);
?>