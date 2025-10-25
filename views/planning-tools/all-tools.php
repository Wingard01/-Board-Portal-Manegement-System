<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'All Planning Tools';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1"><i class="mdi mdi-tools me-2"></i>All Planning Tools</h4>
            <p class="text-muted mb-0">Manage planning tools across all companies</p>
        </div>
        <?= Html::a('<i class="mdi mdi-plus me-2"></i> Add Planning Tool', ['add-tool'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover table-striped mb-0'],
                'layout' => "{items}\n<div class='p-3'>{pager}{summary}</div>",
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn', 'header' => '#'],
                    
                    [
                        'attribute' => 'title',
                        'headerOptions' => ['class' => 'fw-bold'],
                        'contentOptions' => ['class' => 'fw-semibold'],
                    ],
                    
                    [
                        'attribute' => 'description',
                        'value' => function($model) {
                            return $model->description ? \yii\helpers\StringHelper::truncateWords($model->description, 8) : '-';
                        },
                        'headerOptions' => ['class' => 'fw-bold'],
                    ],
                    
                    [
                        'attribute' => 'company_id',
                        'label' => 'Company',
                        'value' => function($model) {
                            return $model->company ? Html::encode($model->company->name) : '-';
                        },
                        'headerOptions' => ['class' => 'fw-bold'],
                    ],
                    
                    // [
                    //     'attribute' => 'department_id',
                    //     'label' => 'Department',
                    //     'value' => function($model) {
                    //         return $model->department ? Html::encode($model->department->name) : '-';
                    //     },
                    //     'headerOptions' => ['class' => 'fw-bold'],
                    // ],
                    
                    [
                        'attribute' => 'board_member_id',
                        'label' => 'Board Member',
                        'value' => function($model) {
                            if ($model->boardMember && $model->boardMember->user) {
                                return Html::encode($model->boardMember->user->username);
                            }
                            return '-';
                        },
                        'headerOptions' => ['class' => 'fw-bold'],
                    ],
                    
                    [
                        'attribute' => 'start_date',
                        'format' => ['date', 'php:M j, Y'],
                        'headerOptions' => ['class' => 'fw-bold'],
                        'contentOptions' => ['class' => 'text-nowrap'],
                    ],
                    
                    [
                        'attribute' => 'end_date',
                        'format' => ['date', 'php:M j, Y'],
                        'headerOptions' => ['class' => 'fw-bold'],
                        'contentOptions' => ['class' => 'text-nowrap'],
                    ],
                    
                    [
                        'attribute' => 'status',
                        'headerOptions' => ['class' => 'fw-bold'],
                        'contentOptions' => function($model) {
                            $class = 'fw-bold ';
                            switch($model->status) {
                                case 'Completed': $class .= 'text-success'; break;
                                case 'In Progress': $class .= 'text-warning'; break;
                                case 'Pending': $class .= 'text-secondary'; break;
                                default: $class .= 'text-muted';
                            }
                            return ['class' => $class];
                        },
                        'value' => function($model) {
                            return Html::tag('span', $model->status, [
                                'class' => 'badge ' . ($model->status == 'Completed' ? 'bg-success' : 
                                          ($model->status == 'In Progress' ? 'bg-warning' : 'bg-secondary'))
                            ]);
                        },
                        'format' => 'raw',
                    ],
                    
                    // [
                    //     'attribute' => 'created_by',
                    //     'label' => 'Created By',
                    //     'value' => function($model) {
                    //         return $model->createdBy ? $model->createdBy->username : '-';
                    //     },
                    //     'headerOptions' => ['class' => 'fw-bold'],
                    // ],
                    
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'header' => 'Actions',
                        'headerOptions' => ['class' => 'fw-bold text-center', 'style' => 'width: 140px;'],
                        'contentOptions' => ['class' => 'text-center'],
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('<i class="mdi mdi-eye"></i>', $url, [
                                    'class' => 'btn btn-sm btn-info',
                                    'title' => 'View Details'
                                ]);
                            },
                            'update' => function($url, $model) {
                                return Html::a('<i class="mdi mdi-pencil"></i>', $url, [
                                    'class' => 'btn btn-sm btn-warning',
                                    'title' => 'Update Tool'
                                ]);
                            },
                            'delete' => function($url, $model) {
                                return Html::a('<i class="mdi mdi-delete"></i>', $url, [
                                    'class' => 'btn btn-sm btn-danger',
                                    'title' => 'Delete Tool',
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