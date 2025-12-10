


<?php


use yii\helpers\Html;

$this->title = 'Update Executive: ' . ($model->user->name ?? 'Unknown');
$this->params['breadcrumbs'][] = ['label' => 'Executive Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->user->name ?? 'Unknown', 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="executive-management-update">
    <?= $this->render('_form', [
        'model' => $model,
        'executives' => $executives,
        'boards' => $boards,
        'departments' => $departments,
    ]) ?>
</div>


