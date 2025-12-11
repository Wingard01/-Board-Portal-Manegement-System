<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ManagementCommittees */

$this->title = 'Add Management Committee';
$this->params['breadcrumbs'][] = ['label' => 'Management Committees', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="management-committee-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Please fill out the form below to add a new management committee.</p>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
