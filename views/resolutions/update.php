<?php
use yii\helpers\Html;

$this->title = 'Edit Resolution';
$this->params['breadcrumbs'][] = ['label' => 'Resolutions', 'url' => ['index', 'meeting_id' => $model->meeting_id]];
$this->params['breadcrumbs'][] = 'Edit';
?>

<div class="container mt-4">
    <h3><?= Html::encode($this->title) ?></h3>

    <?= $this->render('create', [
        'model' => $model,
        'agendaItems' => $agendaItems,
    ]) ?>
</div>
