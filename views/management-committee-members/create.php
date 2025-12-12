<?php
use yii\helpers\Html;

$this->title = 'Add Member';
?>

<div class="card card-body">
    <h3><?= $this->title ?></h3>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
