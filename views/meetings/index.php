<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Meetings';
$this->params['breadcrumbs'][] = $this->title;



$css = <<<CSS
.meeting-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.meeting-index .fa-calendar-alt {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}
.meeting-index .float-right .btn {
    margin-top: -2px;
}

/* Add button */
.meeting-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.meeting-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.meeting-index .action-icon {
    color: #1a73e8;
    font-size: 1.1rem;
    padding: 0 6px;
    text-decoration: none;
    transition: color 0.2s ease;
}
.meeting-index .action-icon:hover {
    color: #0c47a1;
}

/* Compact icons */
.action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
}
.action-icon:hover {
    color: #155ab6 !important;
}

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
}

/* "Add Meeting" button text */
.meeting-index .btn.btn-primary {
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Status badge */
.badge-status {
    padding: 6px 10px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: capitalize;
}
.badge-scheduled {
    background-color: #1a73e8;
    color: #fff;
}
.badge-completed {
    background-color: #28a745;
    color: #fff;
}
.badge-cancelled {
    background-color: #dc3545;
    color: #fff;
}

.badge-scheduled,
.badge-completed,
.badge-cancelled {
    display: inline-block;
    padding: 3px 8px;     /* smaller padding */
    font-size: 12px;      /* smaller font */
    border-radius: 8px;   /* keeps rounded look */
    font-weight: 500;
}

.badge-scheduled {
    background-color: #1a73e8; /* blue */
    color: #fff;
}

.badge-completed {
    background-color: #4caf50; /* green */
    color: #fff;
}

.badge-cancelled {
    background-color: #f44336; /* red */
    color: #fff;
}

CSS;
$this->registerCss($css);
?>

<div class="meeting-index">

    <div class="row mb-0">
        <div class="col">
            <h4><i class="fa fa-calendar-alt"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Create Meeting', ['create'], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped align-middle'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                [
                    'attribute' => 'title',
                    'header' => '<div class="th-flex"><i class="fas fa-heading"></i> Title</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'start_time',
                    'header' => '<div class="th-flex"><i class="fas fa-clock"></i> Start Time</div>',
                    'value' => function ($model) {
                        return Yii::$app->formatter->asDatetime($model->start_time, 'php:Y-m-d H:i');
                    },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'end_time',
                    'header' => '<div class="th-flex"><i class="fas fa-clock"></i> End Time</div>',
                    'value' => function ($model) {
                        return Yii::$app->formatter->asDatetime($model->end_time, 'php:Y-m-d H:i');
                    },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'location',
                    'header' => '<div class="th-flex"><i class="fas fa-map-marker-alt"></i> Location</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'status',
                    'header' => '<div class="th-flex"><i class="fas fa-info-circle"></i> Status</div>',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $status = strtolower($model->status);
                        $badgeClass = match ($status) {
                            'scheduled' => 'badge-scheduled',
                            'completed' => 'badge-completed',
                            default => 'badge-cancelled',
                        };
                        return "<span class='badge-status {$badgeClass}'>" . Html::encode($model->status) . "</span>";
                    },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $model->id], [
                                'title' => 'View',
                                'class' => 'action-icon',
                            ]);
                        },
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $model->id], [
                                'title' => 'Update',
                                'class' => 'action-icon',
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                                'title' => 'Delete',
                                'class' => 'action-icon',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this meeting?',
                                    'method' => 'post',
                                ],
                            ]);
                        },
                    ],
                    'header' => '<i class="fas fa-cog"></i> Actions',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
        ]); ?>
    </div>

</div>
