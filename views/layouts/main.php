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

// Register CSS to REMOVE excessive spacing
$this->registerCss(
    <<<CSS
    /* REMOVE excessive top padding/margin */
    .page-body-wrapper {
        padding-top: 0 !important;
        margin-top: 0 !important;
    }
    
    /* Make navbar compact */
    .navbar.fixed-top {
        height: 56px !important;
        min-height: 56px !important;
    }
    
    /* Reduce content wrapper padding */
    .content-wrapper {
        padding: 1rem !important;
        margin-top: 0 !important;
    }
    
    /* Remove main-panel padding */
    .main-panel {
        padding-top: 0 !important;
        margin-top: 56px !important; /* Only enough for fixed navbar */
    }
    
    /* Adjust sidebar */
    .sidebar {
        margin-top: 56px !important;
        padding-top: 0 !important;
    }
    
    /* Remove container spacing */
    .container-fluid.page-body-wrapper {
        padding-top: 0 !important;
    }
    
    .container-scroller {
        padding-top: 0 !important;
    }
CSS
);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<!-- Head Section -->
<?= $this->render('partials/_head') ?>
<!-- End Head Section -->

<body>
    <?php $this->beginBody() ?>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?= $this->render('partials/_navbar') ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial: Dynamic Sidebar -->
            <?= UserSidebarHelper::renderSidebar($this) ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <?= $content ?> <!-- This is where your individual page content will be rendered -->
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
<<<<<<< HEAD
=======
    <!-- container-scroller -->
     <!-- In your main layout file, add this after the body tag opens -->
<?php
// Show session flash messages
echo $this->render('_flash');

// Show global error if any
if (isset($this->params['error'])) {
    echo '<div class="global-error-alert">' . $this->params['error'] . '</div>';
}
?>
>>>>>>> 44d5e8a70118619279eada4d2bf46c8a1b9b8a52

<!-- Add notification container -->
<div id="notification-container"></div>

<!-- Add sound for notifications -->
<audio id="notification-sound" preload="auto"></audio>
 <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>