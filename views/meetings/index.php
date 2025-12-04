<?php
use yii\helpers\Html;
use yii\grid\GridView;
use Yii;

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
    font-size: 0.9rem;
}

/* Buttons */
.meeting-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.meeting-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Ensure button icons are white */
.meeting-index .btn.btn-primary i {
    color: #fff !important;
}

/* Action icons */
.meeting-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 3px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.meeting-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Table headers */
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

/* Card wrapper */
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
}
CSS;
$this->registerCss($css);
?>

<div class="meeting-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-calendar-alt"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <!-- Create Meeting button -->
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Create Meeting', ['create'], [
                    'class' => 'btn btn-primary'
                ]) ?>

                <!-- Add Participants button -->
                <?= Html::a('<i class="fa fa-users"></i>&nbsp;&nbsp;Add Meeting Participants', ['participants/add'], [
                    'class' => 'btn btn-primary ml-2'
                ]) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive mt-2">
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
                    'value' => fn($model) => Yii::$app->formatter->asDatetime($model->start_time, 'php:Y-m-d H:i'),
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'end_time',
                    'header' => '<div class="th-flex"><i class="fas fa-clock"></i> End Time</div>',
                    'value' => fn($model) => Yii::$app->formatter->asDatetime($model->end_time, 'php:Y-m-d H:i'),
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
                            'scheduled' => 'badge bg-primary',
                            'completed' => 'badge bg-success',
                            default => 'badge bg-danger',
                        };
                        return "<span class='{$badgeClass}'>" . Html::encode($model->status) . "</span>";
                    },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => fn($url, $model) => Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $model->id], [
                            'title' => 'View',
                            'class' => 'action-icon',
                        ]),
                        'update' => fn($url, $model) => Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $model->id], [
                            'title' => 'Update',
                            'class' => 'action-icon',
                        ]),
                        'delete' => fn($url, $model) => Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                            'title' => 'Delete',
                            'class' => 'action-icon',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this meeting?',
                                'method' => 'post',
                            ],
                        ]),
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
        ]); ?>
    </div>
</div>
