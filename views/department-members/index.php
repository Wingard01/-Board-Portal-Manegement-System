<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Department Members';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="department-member-index">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="form-header">
                    <span class="icon-circle"><i class="fa fa-users"></i></span>
                    <?= Html::encode($this->title) ?>
                </h4>
                <?= Html::a('Add Department Member', ['create'], ['class' => 'btn btn-primary']) ?>
            </div>
            <hr class="double-line">

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-striped table-bordered'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    [
                        'attribute' => 'user_id',
                        'value' => function($model) {
                            return $model->userName;
                        },
                        'label' => 'User Name'
                    ],
                    [
                        'attribute' => 'department_id',
                        'value' => function($model) {
                            return $model->departmentName;
                        },
                        'label' => 'Department'
                    ],
                    'role',
                    [
                        'attribute' => 'join_date',
                        'value' => function($model) {
                            return $model->join_date ? date('M j, Y', strtotime($model->join_date)) : 'N/A';
                        }
                    ],
                    [
                        'attribute' => 'status',
                        'contentOptions' => function($model) {
                            return [
                                'class' => $model->status === 'active' ? 'text-success font-weight-bold' : 
                                          ($model->status === 'inactive' ? 'text-danger' : 'text-warning')
                            ];
                        }
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fa fa-eye"></i>', $url, [
                                    'class' => 'btn btn-sm btn-outline-primary',
                                    'title' => 'View'
                                ]);
                            },
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fa fa-edit"></i>', $url, [
                                    'class' => 'btn btn-sm btn-outline-success',
                                    'title' => 'Update'
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="fa fa-trash"></i>', $url, [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'title' => 'Delete',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this department member?',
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