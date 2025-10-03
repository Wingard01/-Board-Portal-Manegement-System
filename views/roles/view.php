<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use app\models\Roles;

$this->title = 'Roles View';
$this->params['breadcrumbs'][] = $this->title;

// Fetch all roles
$dataProvider = new ActiveDataProvider([
    'query' => Roles::find(),
    'pagination' => [
        'pageSize' => 10,
    ],
    'sort' => [
        'defaultOrder' => [
            'id' => SORT_DESC,
        ]
    ]
]);
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <h3 class="fw-bold text-primary mb-4"><?= Html::encode($this->title) ?></h3>

            <div class="mb-3">
                <?= Html::a(
                    '<i class="bi bi-plus-circle-fill me-2 text-primary"></i> Add New Role',
                    ['add-role'],
                    ['class' => 'btn btn-success', 'encode' => false]
                ) ?>
            </div>

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-striped table-bordered'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    'name',
                    'description:ntext',

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{update} {delete}',
                        'buttons' => [
                            'update' => function($url, $model) {
                                return Html::a(
                                    '<i class="bi bi-pencil-square text-primary"></i>',
                                    ['update', 'id' => $model->id],
                                    ['title' => 'Edit', 'encode' => false]
                                );
                            },
                            'delete' => function($url, $model) {
                                return Html::a(
                                    '<i class="bi bi-trash-fill text-primary"></i>',
                                    ['delete', 'id' => $model->id],
                                    [
                                        'title' => 'Delete',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this role?',
                                            'method' => 'post',
                                        ],
                                        'encode' => false
                                    ]
                                );
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>
