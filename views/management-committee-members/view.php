<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = "Member Details";
?>

<div class="card card-body">

    <h3><?= Html::encode($this->title) ?></h3>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this member?',
                'method' => 'post',
            ],
        ]) ?>
        <?= Html::a('Back', ['index'], ['class' => 'btn btn-secondary']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',

            [
                'attribute' => 'committee_id',
                'value' => $model->committee ? $model->committee->name : 'N/A',
            ],

            [
                'attribute' => 'user_id',
                'value' => $model->user ? $model->user->fullname : 'N/A',
            ],

            'role',
            'date_joined',
            'date_left',
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>
