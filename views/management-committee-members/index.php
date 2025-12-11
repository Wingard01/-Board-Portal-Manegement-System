<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Committee Members';
?>

<div class="card card-body">
    <h3><?= $this->title ?></h3>

    <p><?= Html::a('Add Member', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'committee_id',
                'value' => 'committee.name',
            ],
            [
                'attribute' => 'user_id',
                'value' => 'user.fullname',
            ],
            'role',
            'date_joined',
            'date_left',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]) ?>
</div>
