<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use app\assets\AppAsset; // Adjust namespace if needed
  
use app\components\NotificationService;

use yii\helpers\Url;

// Get notifications for current user
$unreadCount = NotificationService::getUnreadCount(Yii::$app->user->id);
$notifications = NotificationService::getRecentNotifications(Yii::$app->user->id, 5);
?>

AppAsset::register($this);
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
            <!-- partial:partials/_sidebar.html -->
            <?= $this->render('partials/_sidebar') ?>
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
    <!-- container-scroller -->

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>