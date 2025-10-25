<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\PlanningTools */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Planning Tools', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="planning-tools-view container-fluid py-4">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this plan?',
                'method' => 'post',
            ],
        ]) ?>
        <?= Html::a('Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            [
                'label' => 'Company',
                'value' => $model->company ? $model->company->name : 'N/A',
            ],
            [
                'label' => 'Department',
                'value' => $model->department ? $model->department->name : 'N/A',
            ],
            [
                'label' => 'Board Member',
                'value' => $model->boardMember ? $model->boardMember->user->username : 'N/A',
            ],
            'title',
            'description:ntext',
            'start_date:date',
            'end_date:date',
            [
                'label' => 'Status',
                'value' => $model->status,
                'format' => 'raw',
            ],
            [
                'label' => 'Created By',
                'value' => $model->createdBy ? $model->createdBy->username : 'N/A',
            ],
            [
                'label' => 'Updated By',
                'value' => $model->updatedBy ? $model->updatedBy->username : 'N/A',
            ],
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>
