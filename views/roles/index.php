<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Roles';
?>
<div class="roles-index">
    <h3><?= Html::encode($this->title) ?></h3>

    <p><?= Html::a('Create Role', ['create'], ['class' => 'btn btn-success']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name',
            'description:ntext',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{update} {delete}',
                'buttons' => [
                    'update' => function ($url, $model) {
                            return Html::a('<i class="fa fa-edit"></i>', ['update', 'id' => $model->name], [
                                'title' => 'Edit',
                            ]);
                        },
                    'delete' => function ($url, $model) {
                            return Html::a('<i class="fa fa-trash"></i>', ['delete', 'id' => $model->name], [
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this role?',
                                    'method' => 'post',
                                ],
                                'title' => 'Delete',
                            ]);
                        },
                ],
            ],
        ],
    ]); ?>
</div>