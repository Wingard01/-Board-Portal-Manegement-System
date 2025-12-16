<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ManagementCommittees */

$this->title = 'Update Management Committee: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Management Committees', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="management-committee-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>Update the details of this management committee below.</p>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
