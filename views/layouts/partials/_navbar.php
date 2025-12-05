<?php

use yii\helpers\Url;
use yii\helpers\Html;
use app\components\NotificationService;

// Get notifications for current user
if (!Yii::$app->user->isGuest) {
    $unreadCount = NotificationService::getUnreadCount(Yii::$app->user->id);
    $notifications = NotificationService::getRecentNotifications(Yii::$app->user->id, 5);
} else {
    $unreadCount = 0;
    $notifications = [];
}

// Safe user data retrieval
$userIdentity = Yii::$app->user->identity;
$profilePictureUrl = '@web/uploads/profile-pictures/avatar.png';
$fullName = 'User';
$userRole = 'User';
$userEmail = '';
$companyName = '';

if (!Yii::$app->user->isGuest && $userIdentity !== null) {
    // Profile picture with fallback
    if (method_exists($userIdentity, 'getProfilePictureUrl')) {
        $profilePictureUrl = $userIdentity->getProfilePictureUrl();
    }

    // Full name with fallback
    if (method_exists($userIdentity, 'getFullName')) {
        $fullName = $userIdentity->getFullName();
    } else {
        $fullName = $userIdentity->username ?? 'User';
    }

    // User role
    $userRole = $userIdentity->role_name ?? 'User';

    // User email
    $userEmail = $userIdentity->email ?? '';

    // Company name with safe retrieval
    if (isset($userIdentity->company) && $userIdentity->company !== null) {
        $companyName = $userIdentity->company->name ?? '';
    }
}
?>
<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center" style="background: #0953b4ff;">
        <!-- Full-size logo for desktop -->
        <a class="navbar-brand brand-logo" href="<?= Url::to(['/site/dashboard']) ?>">
            <img src="<?= Yii::getAlias('@web') ?>/images/log.jpeg"
                alt="Service Cops Logo"
                class=""
                style="height: 45px; width: auto;" />
        </a>

        <!-- Mini logo for mobile or sidebar collapse -->
        <a class="navbar-brand brand-logo-mini" href="<?= Url::to(['/site/index']) ?>">
            <img src="<?= Yii::getAlias('@web') ?>/images/log.jpeg"
                alt="Service Cops Mini Logo"
                class=""
                style="height: 35px; width: auto;" />
        </a>
    </div>

    <div class="navbar-menu-wrapper d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
        </button>

        <!-- Search -->
        <div class="search-field d-none d-xl-block">
            <form class="d-flex align-items-center h-100" action="<?= Url::to(['/search/index']) ?>">
                <div class="input-group">
                    <div class="input-group-prepend bg-transparent">
                        <i class="input-group-text border-0 mdi mdi-magnify"></i>
                    </div>
                    <input type="text" class="form-control bg-transparent border-0" placeholder="Search meetings, documents...">
                </div>
            </form>
        </div>

        <ul class="navbar-nav navbar-nav-right ml-auto">

            <!-- Notifications -->
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator dropdown-toggle"
                    id="notificationDropdown"
                    href="#"
                    data-toggle="dropdown"
                    aria-expanded="false">
                    <i class="mdi mdi-bell-outline"></i>
                    <?php if ($unreadCount > 0): ?>
                        <span class="count-symbol bg-danger" id="notification-badge"><?= $unreadCount ?></span>
                    <?php endif; ?>
                </a>

                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list"
                    aria-labelledby="notificationDropdown"
                    style="max-height: 400px; overflow-y: auto;">

                    <!-- Header -->
                    <h6 class="p-3 mb-0 bg-primary text-white d-flex justify-content-between align-items-center">
                        <span>Notifications</span>
                        <?php if ($unreadCount > 0): ?>
                            <span class="badge badge-light"><?= $unreadCount ?> new</span>
                        <?php endif; ?>
                    </h6>
                    <div class="dropdown-divider"></div>

                    <?php if (empty($notifications)): ?>
                        <!-- Empty State -->
                        <div class="p-4 text-center text-muted">
                            <i class="mdi mdi-bell-off" style="font-size: 48px;"></i>
                            <p class="mb-0 mt-2">No notifications yet</p>
                        </div>
                    <?php else: ?>
                        <!-- Notification Items -->
                        <?php foreach ($notifications as $notification): ?>
                            <a class="dropdown-item preview-item <?= $notification->isUnread() ? 'unread-notification' : '' ?>"
    href="<?= \yii\helpers\Url::to(['/notification/view', 'id' => $notification->id, 'redirect' => 1]) ?>"
    data-notification-id="<?= $notification->id ?>">

                                <div class="preview-thumbnail">
                                    <div class="preview-icon <?= $notification->getBgClass() ?>">
                                        <i class="<?= $notification->getIconClass() ?> text-white"></i>
                                    </div>
                                </div>

                                <div class="preview-item-content">
                                    <h6 class="preview-subject font-weight-normal mb-1">
                                        <?= Html::encode($notification->title) ?>
                                        <?php if ($notification->isUnread()): ?>
                                            <span class="badge badge-danger badge-sm ml-1">New</span>
                                        <?php endif; ?>
                                    </h6>
                                    <p class="text-gray ellipsis mb-0" style="max-width: 250px;">
                                        <?= Html::encode($notification->message) ?>
                                    </p>
                                    <small class="text-muted"><?= $notification->getTimeAgo() ?></small>
                                </div>
                            </a>
                            <div class="dropdown-divider"></div>
                        <?php endforeach; ?>

                        <!-- View All Link -->
                        <div class="dropdown-item text-center">
                            <?= Html::a('View all notifications', ['/notification/index'], ['class' => 'text-primary']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </li>

            <!-- Messages Dropdown -->
            <!-- Messages Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator dropdown-toggle" id="messageDropdown" href="#" data-toggle="dropdown">
                    <i class="mdi mdi-email-outline"></i>
                    <span class="count-symbol bg-success" id="unread-message-count" style="display:none;">0</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="messageDropdown">
                    <h6 class="p-3 mb-0 bg-primary text-white py-3">Messages</h6>
                    <div class="dropdown-divider"></div>
                    <div id="recent-messages-list">
                        <div class="text-center py-3">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-center" href="<?= \yii\helpers\Url::to(['/message/index']) ?>">
                        View All Messages
                    </a>
                </div>
            </li>

            <?php

            $recentUrl = \yii\helpers\Url::to(['message/get-recent-messages']);
            $viewUrlTemplate = \yii\helpers\Url::to(['message/view', 'id' => 'THREAD_ID']); // placeholder
            $js = <<<JS
function loadMessagesDropdown() {
    $.get('$recentUrl', function(messages) {
        let html = '';
        let unreadCount = 0;
        if (messages.length > 0) {
            messages.forEach(msg => {
                if (msg.status === 'unread') unreadCount++;

                let viewUrl = '$viewUrlTemplate'.replace('THREAD_ID', msg.thread_id);

                html += `
                    <a class="dropdown-item preview-item" href="\${viewUrl}">
                        <div class="preview-item-content flex-grow">
                            <p class="preview-subject ellipsis font-weight-medium">
                                \${msg.sender} \${msg.status === 'unread' ? '<span class="badge badge-danger">New</span>' : ''}
                            </p>
                            <p class="font-weight-light small-text text-muted">
                                \${msg.message} - <small>\${msg.time}</small>
                            </p>
                        </div>
                    </a>
                `;
            });
        } else {
            html = '<p class="text-center text-muted py-2">No messages</p>';
        }

        $('#recent-messages-list').html(html);

        if (unreadCount > 0) {
            $('#unread-message-count').text(unreadCount).show();
        } else {
            $('#unread-message-count').hide();
        }
    });
}

loadMessagesDropdown();
setInterval(loadMessagesDropdown, 5000);

$('#messageDropdown').on('show.bs.dropdown', function () {
    $('#unread-message-count').hide();
});
JS;

            $this->registerJs($js);
            ?>
            <!-- Profile -->
            <?php if (!Yii::$app->user->isGuest): ?>
                <li class="nav-item nav-profile dropdown">
                    <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                        <div class="nav-profile-img">
                            <img src="<?= $profilePictureUrl ?>"
                                alt="profile"
                                style="width: 40px; height: 40px; object-fit: cover;"
                                onerror="this.src='<?= Yii::getAlias('@web') ?>/images/avatar.png'">
                        </div>
                        <div class="nav-profile-text">
                            <p class="mb-1 text-dark font-weight-semibold">
                                <?= Html::encode($fullName) ?>
                            </p>
                            <p class="text-muted small mb-0">
                                <?= Html::encode($userRole) ?>
                            </p>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                        <div class="dropdown-header text-center">
                            <div class="nav-profile-img mx-auto mb-2">
                                <img src="<?= $profilePictureUrl ?>"
                                    alt="profile"
                                    style="width: 60px; height: 60px; object-fit: cover;"
                                    class="rounded-circle"
                                    onerror="this.src='<?= Yii::getAlias('@web') ?>/images/avatar.png'">
                            </div>
                            <p class="mb-1 text-dark font-weight-semibold">
                                <?= Html::encode($fullName) ?>
                            </p>
                            <?php if (!empty($userEmail)): ?>
                                <p class="text-gray small mb-0"><?= Html::encode($userEmail) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($companyName)): ?>
                                <p class="text-gray small mb-0"><?= Html::encode($companyName) ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?= Url::to(['/profile/index']) ?>">
                            <i class="mdi mdi-account-edit mr-2"></i> Edit Profile
                        </a>
                        <a class="dropdown-item" href="<?= Url::to(['/profile/change-password']) ?>">
                            <i class="mdi mdi-lock-reset mr-2"></i> Change Password
                        </a>

                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?= Url::to(['/site/logout']) ?>" data-method="post">
                            <i class="mdi mdi-logout mr-2"></i> Sign Out
                        </a>
                    </div>
                </li>
            <?php else: ?>
                <!-- Login/Register buttons for guests -->
                <li class="nav-item">
                    <a class="nav-link" href="<?= Url::to(['/site/login']) ?>">
                        <i class="mdi mdi-login mr-1"></i> Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= Url::to(['/site/register']) ?>">
                        <i class="mdi mdi-account-plus mr-1"></i> Register
                    </a>
                </li>
            <?php endif; ?>

        </ul>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
        </button>
    </div>
</nav>

<?php
// JavaScript for notification handling
$this->registerJs(
    <<<JS
    // Mark notification as read when clicked
    $(document).on('click', '.dropdown-item[data-notification-id]', function(e) {
        var notificationId = $(this).data('notification-id');
        var link = $(this).attr('href');
        
        // Don't prevent default if no link
        if (link === '#' || link === undefined) {
            e.preventDefault();
        }
        
        // Mark as read via AJAX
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
                    $('[data-notification-id="' + notificationId + '"]')
                        .removeClass('unread-notification')
                        .find('.badge-danger').remove();
                    
                    // Update badge count
                    updateNotificationBadge(response.unreadCount);
                }
            },
            error: function() {
                console.error('Failed to mark notification as read');
            }
        });
    });
    
    // Update notification badge
    function updateNotificationBadge(count) {
        var badge = $('#notification-badge');
        if (count > 0) {
            if (badge.length) {
                badge.text(count);
            } else {
                $('#notificationDropdown').append(
                    '<span class="count-symbol bg-danger" id="notification-badge">' + count + '</span>'
                );
            }
        } else {
            badge.remove();
        }
    }
    
    // Poll for new notifications every 30 seconds (only if user is logged in)
JS,
    \yii\web\View::POS_READY
);

// Add conditional polling only for logged-in users
if (!Yii::$app->user->isGuest) {
    $this->registerJs(
        <<<JS
        setInterval(function() {
            $.get('/notification/get-notifications', function(data) {
                if (data.success) {
                    updateNotificationBadge(data.unreadCount);
                }
            }).fail(function() {
                console.error('Failed to fetch notifications');
            });
        }, 30000); // 30 seconds
JS,
        \yii\web\View::POS_READY
    );
}

// Image error fallback JavaScript
// $this->registerJs(<<<JS
//     $(document).on('error', 'img', function() {
//         var defaultAvatar = '/images/default-avatar.png';
//         if ($(this).attr('src') !== defaultAvatar) {
//             $(this).attr('src', defaultAvatar);
//         }
//     });
// JS
// , \yii\web\View::POS_READY);

// CSS for notifications
$this->registerCss(
    <<<CSS
    /* Unread notification styling */
    .unread-notification {
        background-color: #f0f8ff !important;
        border-left: 3px solid #007bff;
    }
    
    /* Notification badge */
    .count-symbol {
        position: absolute;
        top: 8px;
        right: 8px;
        min-width: 18px;
        height: 18px;
        padding: 2px 5px;
        border-radius: 50%;
        font-size: 11px;
        line-height: 14px;
        text-align: center;
        font-weight: bold;
    }
    
    /* Preview icon styling */
    .preview-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Notification dropdown item hover */
    .dropdown-item.preview-item:hover {
        background-color: #f8f9fa;
    }
    
    /* Ellipsis for long text */
    .ellipsis {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    /* Dropdown scrollbar styling */
    .navbar-dropdown::-webkit-scrollbar {
        width: 6px;
    }
    
    .navbar-dropdown::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    .navbar-dropdown::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 3px;
    }
    
    .navbar-dropdown::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
CSS
);
?>