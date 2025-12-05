<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use app\assets\AppAsset; // Adjust namespace if needed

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
        
            <div class="main-panel">
                  <?= $content ?>
                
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