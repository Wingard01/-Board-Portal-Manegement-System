<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use app\assets\AppAsset; // Adjust namespace if needed
use app\components\NotificationService;
use app\components\UserSidebarHelper;
use yii\helpers\Url;

// Get notifications for current user
$unreadCount = NotificationService::getUnreadCount(Yii::$app->user->id);
$notifications = NotificationService::getRecentNotifications(Yii::$app->user->id, 5);

AppAsset::register($this);

// Register CSS to implement independent scrolling with NO GAP
$this->registerCss(
    <<<CSS
    /* Base reset for spacing - ELIMINATE ALL GAPS */
    html, body {
        margin: 0;
        padding: 0;
        height: 100%;
        overflow: hidden;
    }
    
    .page-body-wrapper {
        padding-top: 0 !important;
        margin-top: 0 !important;
        display: flex;
        flex-direction: row;
        height: 100vh !important;
        position: relative;
        top: 0;
    }
    
    /* Make navbar compact and fixed with NO bottom margin */
    .navbar.fixed-top {
        height: 56px !important;
        min-height: 56px !important;
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        margin-bottom: 0 !important;
        border-bottom: 1px solid #e5e5e5; /* Optional: adds subtle separation */
    }
    
    /* SIDEBAR STYLING - NO GAP with navbar */
    .sidebar {
        margin-top: 0 !important; /* REMOVED margin-top */
        padding-top: 0 !important;
        height: calc(100vh - 56px) !important; /* Full height minus navbar */
        position: fixed !important;
        left: 0;
        top: 56px !important; /* Directly under navbar - NO GAP */
        bottom: 0;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        -webkit-overflow-scrolling: touch;
        z-index: 1020;
        background: #fff;
        border-right: 1px solid #e5e5e5; /* Optional: adds separation */
    }
    
    /* Sidebar scrollbar styling */
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }
    
    .sidebar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    .sidebar::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 3px;
    }
    
    .sidebar::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    
    /* MAIN CONTENT AREA - NO GAP with navbar */
    .main-panel {
        padding-top: 0 !important;
        margin-top: 56px !important; /* Matches navbar height */
        margin-left: 260px !important; /* Adjust based on sidebar width */
        width: calc(100% - 260px) !important;
        height: calc(100vh - 56px) !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        -webkit-overflow-scrolling: touch;
        position: relative;
        top: 0;
    }
    
    /* Content wrapper - remove top padding */
    .content-wrapper {
        padding: 1rem !important;
        padding-top: 0 !important; /* Remove top padding */
        min-height: auto !important;
        position: relative;
    }
    
    /* Main content scrollbar styling */
    .main-panel::-webkit-scrollbar {
        width: 8px;
    }
    
    .main-panel::-webkit-scrollbar-track {
        background: #f8f9fa;
    }
    
    .main-panel::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }
    
    .main-panel::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
    
    /* Container adjustments - ELIMINATE gaps */
    .container-fluid.page-body-wrapper {
        padding-top: 0 !important;
        margin-top: 0 !important;
        overflow: hidden !important;
    }
    
    .container-scroller {
        padding-top: 0 !important;
        margin-top: 0 !important;
        height: 100vh !important;
        overflow: hidden !important;
    }
    
    /* SEAMLESS RESPONSIVE ADJUSTMENTS */
    @media (max-width: 991px) {
        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
            width: 260px !important;
            top: 56px !important; /* Maintain no gap on mobile */
        }
        
        .sidebar.show {
            transform: translateX(0);
        }
        
        .main-panel {
            margin-left: 0 !important;
            width: 100% !important;
        }
    }
    
    /* Adjust sidebar width if needed */
    .sidebar {
        width: 260px !important;
    }
    
    /* For collapsed sidebar state - maintain no gap */
    .sidebar.collapsed {
        width: 70px !important;
    }
    
    .sidebar.collapsed ~ .main-panel {
        margin-left: 70px !important;
        width: calc(100% - 70px) !important;
    }
    
    /* EXTRA: Ensure no space in any element */
    * {
        box-sizing: border-box;
    }
    
    /* Remove any potential gaps from Yii framework */
    body > .container-scroller {
        margin: 0;
        padding: 0;
    }
    
    /* Ensure footer doesn't create gap */
    .footer {
        margin-top: 0 !important;
        padding-top: 1rem !important;
    }
CSS
);

// Add JavaScript for perfect alignment
$this->registerJs(
    <<<JS
    $(document).ready(function() {
        // Function to perfectly align sidebar and main panel
        function perfectAlignment() {
            var navbarHeight = $('.navbar').outerHeight();
            var windowHeight = $(window).height();
            
            // Set sidebar position and height
            $('.sidebar').css({
                'top': navbarHeight + 'px',
                'height': (windowHeight - navbarHeight) + 'px'
            });
            
            // Set main panel position and height
            $('.main-panel').css({
                'margin-top': navbarHeight + 'px',
                'height': (windowHeight - navbarHeight) + 'px'
            });
            
            // Adjust main panel width based on sidebar
            var sidebarWidth = $('.sidebar').outerWidth();
            $('.main-panel').css({
                'margin-left': sidebarWidth + 'px',
                'width': 'calc(100% - ' + sidebarWidth + 'px)'
            });
            
            // Adjust page body wrapper
            $('.page-body-wrapper').css('height', (windowHeight - navbarHeight) + 'px');
        }
        
        // Apply perfect alignment on load
        perfectAlignment();
        
        // Re-apply on window resize
        $(window).resize(function() {
            perfectAlignment();
        });
        
        // Re-apply if sidebar is toggled
        $(document).on('sidebar.toggled', function() {
            setTimeout(perfectAlignment, 300);
        });
        
        // Fix for any flash of misalignment
        setTimeout(perfectAlignment, 100);
    });
    
    // Fix for initial page load - ensure no gap
    $(window).on('load', function() {
        $('.sidebar').css('top', $('.navbar').outerHeight() + 'px');
        $('.main-panel').css('margin-top', $('.navbar').outerHeight() + 'px');
    });
JS
);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<!-- Head Section -->
<?= $this->render('partials/_head') ?>
<!-- End Head Section -->

<body style="margin: 0; padding: 0;">
    <?php $this->beginBody() ?>
    <div class="container-scroller" style="margin: 0; padding: 0;">
        <!-- partial:partials/_navbar.html -->
        <?= $this->render('partials/_navbar') ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper" style="margin: 0; padding: 0;">
            <!-- partial: Dynamic Sidebar -->
            <?= UserSidebarHelper::renderSidebar($this) ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <?= $content ?>
                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <?= $this->render('partials/_footer') ?>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    
    <?php
    // Show session flash messages
    echo $this->render('_flash');

    // Show global error if any
    if (isset($this->params['error'])) {
        echo '<div class="global-error-alert">' . $this->params['error'] . '</div>';
    }
    ?>

    <!-- Add notification container -->
    <div id="notification-container"></div>

    <!-- Add sound for notifications -->
    <audio id="notification-sound" preload="auto"></audio>
    
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- jQuery (if not already loaded) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>