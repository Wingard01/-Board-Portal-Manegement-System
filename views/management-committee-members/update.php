<?php
use yii\helpers\Html;

$this->title = 'Update Member';
?>

<div class="card card-body">
    <h3><?= $this->title ?></h3>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
