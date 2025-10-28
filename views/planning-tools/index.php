<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $currentUser app\models\Users */

$this->title = 'Planning Tools';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.planning-tools-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14); /* Dark text, not blue */
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.planning-tools-index .mdi-tools {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}
.planning-tools-index .float-right .btn {
    margin-top: -2px;
}

/* Add Tool button styling */
.planning-tools-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.planning-tools-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.planning-tools-index .action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.planning-tools-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Align header icons properly */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}
th .th-flex i {
    margin: 0;
    padding: 0;
}

td {
    padding-left: 1.35rem !important;
    color: rgb(33, 37, 41); /* Dark text */
}
CSS;
$this->registerCss($css);
?>

<div class="planning-tools-index">

    <div class="row mb-0">
        <div class="col">
            <h4><i class="mdi mdi-tools"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="mdi mdi-plus"></i>&nbsp;&nbsp;Add Tool', ['add-tool'], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive mt-0">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'title',
                    'header' => '<div class="th-flex"><i class="mdi mdi-file-document-outline"></i> Title</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'description',
                    'header' => '<div class="th-flex"><i class="mdi mdi-text-box-outline"></i> Description</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function($model) {
                        return \yii\helpers\StringHelper::truncateWords($model->description, 10);
                    }
                ],
                [
                    'attribute' => 'department_id',
                    'header' => '<div class="th-flex"><i class="mdi mdi-briefcase-outline"></i> Department</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function($model) {
                        return $model->department ? Html::encode($model->department->name) : '-';
                    }
                ],
                [
                    'attribute' => 'start_date',
                    'header' => '<div class="th-flex"><i class="mdi mdi-calendar-start"></i> Start Date</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'format' => ['date', 'php:Y-m-d']
                ],
                [
                    'attribute' => 'end_date',
                    'header' => '<div class="th-flex"><i class="mdi mdi-calendar-end"></i> End Date</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'format' => ['date', 'php:Y-m-d']
                ],
                [
                    'attribute' => 'status',
                    'header' => '<div class="th-flex"><i class="mdi mdi-toggle-switch"></i> Status</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'contentOptions' => function($model) {
                        return [
                            'class' => 'fw-bold ' . ($model->status == 'Completed' ? 'text-success' :
                                      ($model->status == 'In Progress' ? 'text-warning' : 'text-secondary'))
                        ];
                    }
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => function($url, $model) {
                            return Html::a('<i class="mdi mdi-eye"></i>', $url, [
                                'class' => 'action-icon',
                                'title' => 'View'
                            ]);
                        },
                        'update' => function($url, $model) {
                            return Html::a('<i class="mdi mdi-pencil"></i>', $url, [
                                'class' => 'action-icon',
                                'title' => 'Update'
                            ]);
                        },
                        'delete' => function($url, $model) {
                            return Html::a('<i class="mdi mdi-delete"></i>', $url, [
                                'class' => 'action-icon',
                                'title' => 'Delete',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this planning tool?',
                                    'method' => 'post'
                                ]
                            ]);
                        },
                    ],
                    'header' => '<div class="th-flex"><i class="mdi mdi-cog-outline"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
        ]); ?>
    </div>

</div>
