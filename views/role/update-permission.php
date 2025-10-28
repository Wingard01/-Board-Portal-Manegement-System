<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\AuthItem */

$this->title = 'Update Permission: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Roles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="hd-title" data-title="<?= Html::encode($this->title) ?>">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 letter">
            <h4><i class="icon-note"></i>&nbsp; &nbsp; <?= Html::encode($this->title) ?></h4>
            <hr class="l_header">
            <p>&nbsp;</p>

            <?= $this->render('_form', [
                'model' => $model,
                'buttonLabel' => 'Update Permission',
            ]) ?>
        </div>
    </div>
</div>