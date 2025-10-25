<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $currentUser app\models\Users */

$this->title = 'Our Planning Tools';
?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1"><i class="mdi mdi-tools me-2"></i>Our Planning Tools</h4>
            <p class="text-muted mb-0">Manage planning tools for <?= Html::encode($currentUser->company->name) ?></p>
        </div>
        <?= Html::a('<i class="mdi mdi-plus me-2"></i> Add Tool', ['create'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover table-striped mb-0'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    'title',
                    [
                        'attribute' => 'description',
                        'value' => function($model) {
                            return \yii\helpers\StringHelper::truncateWords($model->description, 10);
                        },
                    ],
                    [
                        'attribute' => 'department_id',
                        'value' => function($model) {
                            return $model->department ? $model->department->name : '-';
                        },
                    ],
                    'start_date:date',
                    'end_date:date',
                    [
                        'attribute' => 'status',
                        'contentOptions' => function($model) {
                            return [
                                'class' => 'fw-bold ' . ($model->status == 'Completed' ? 'text-success' : 
                                          ($model->status == 'In Progress' ? 'text-warning' : 'text-secondary'))
                            ];
                        },
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('<i class="mdi mdi-eye"></i>', $url, [
                                    'class' => 'btn btn-sm btn-info',
                                    'title' => 'View'
                                ]);
                            },
                            'update' => function($url, $model) {
                                return Html::a('<i class="mdi mdi-pencil"></i>', $url, [
                                    'class' => 'btn btn-sm btn-warning',
                                    'title' => 'Update'
                                ]);
                            },
                            'delete' => function($url, $model) {
                                return Html::a('<i class="mdi mdi-delete"></i>', $url, [
                                    'class' => 'btn btn-sm btn-danger',
                                    'title' => 'Delete',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this planning tool?',
                                        'method' => 'post',
                                    ],
                                ]);
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>