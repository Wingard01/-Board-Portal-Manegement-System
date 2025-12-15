<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Committees;
use Yii;

$this->title = 'Committees under ' . Html::encode($board->name) . ' Board';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.committee-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.committee-index .fa-users-cog {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons */
.committee-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.committee-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}
.committee-index .btn.btn-secondary {
    background-color: #fff !important;
    border-color: #1a73e8 !important;
    color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.committee-index .btn.btn-secondary:hover {
    background-color: #1a73e8 !important;
    color: #fff !important;
}
/* Ensure button icons are white for primary */
.committee-index .btn.btn-primary i {
    color: #fff !important;
}
/* Ensure button icons are blue for secondary */
.committee-index .btn.btn-secondary i {
    color: #1a73e8 !important;
}
.committee-index .btn.btn-secondary:hover i {
    color: #fff !important;
}

/* Action icons */
.committee-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 3px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.committee-index .action-icon:hover {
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

<div class="committee-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-users-cog"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right d-flex gap-2">
                <!-- Back button using referrer -->
                <?php if (Yii::$app->request->referrer && Yii::$app->request->referrer != Yii::$app->request->url): ?>
                    <?= Html::a(
                        '<i class="fa fa-arrow-left"></i> Back', 
                        Yii::$app->request->referrer, 
                        ['class' => 'btn btn-secondary']
                    ) ?>
                <?php endif; ?>
                
                <!-- Add Committee button -->
                <?= Html::a(
                    '<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Committee',
                    ['create', 'board_id' => $board->id],
                    ['class' => 'btn btn-primary']
                ) ?>

                <!-- Optional: Uncomment if you want the AD version too -->
                <!-- 
                <?= Html::a(
                    '<i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Quick Add',
                    ['ad', 'board_id' => $board->id],
                    [
                        'class' => 'btn btn-outline-primary',
                        'title' => 'Quick Add - Return to committees list'
                    ]
                ) ?>
                -->
            </div>
        </div>
    </div>

    <div class="table table-responsive mt-2">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'name',
                    'header' => '<div class="th-flex"><i class="fas fa-user-shield"></i> Committee Name</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'company.name',
                    'header' => '<div class="th-flex"><i class="fas fa-building"></i> Company</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function ($model) {
                        return $model->company ? Html::encode($model->company->name) : '-';
                    }
                ],

                [
                    'attribute' => 'status',
                    'header' => '<div class="th-flex"><i class="fas fa-toggle-on"></i> Status</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'created_at',
                    'header' => '<div class="th-flex"><i class="fas fa-calendar-alt"></i> Created At</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function ($model) {
                        return Yii::$app->formatter->asDatetime($model->created_at);
                    }
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {edit} {delete}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $model->id], [
                                'title' => 'View Details',
                                'class' => 'action-icon',
                            ]);
                        },
                        'edit' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', ['edit', 'id' => $model->id], [
                                'title' => 'Edit',
                                'class' => 'action-icon',
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                                'title' => 'Delete',
                                'class' => 'action-icon',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this committee?',
                                    'method' => 'post',
                                ],
                            ]);
                        },
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

            ],
        ]); ?>
    </div>
</div>