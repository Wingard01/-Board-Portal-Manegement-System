<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ExecutiveManagement */

$this->title = 'Update Executive: ' . ($model->user ? $model->user->first_name : '');
$this->params['breadcrumbs'][] = ['label' => 'Executives', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->user->first_name . ' ' . $model->user->last_name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="executive-management-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
