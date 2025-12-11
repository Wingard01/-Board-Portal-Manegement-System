<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Executives';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.executive-index {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    padding: 20px 25px;
    margin-top: 10px;
}

/* Title styling */
.executive-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.executive-index .float-right .btn {
    margin-top: -2px;
}

/* Unified button styles */
.executive-index .btn {
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: none !important;
    color: #fff !important;
}
.executive-index .btn.btn-primary,
.executive-index .btn.btn-success {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.executive-index .btn.btn-primary:hover,
.executive-index .btn.btn-success:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.executive-index .action-icon {
    color: #1a73e8;
    font-size: 1.1rem;
    padding: 0 6px;
    text-decoration: none;
    transition: color 0.2s ease;
}
.executive-index .action-icon:hover {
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

/* Header layout */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}
th .th-flex i {
    margin: 0;
    padding: 0;
}

/* Table cell spacing */
td {
    padding-left: 1.35rem !important;
}
CSS;
$this->registerCss($css);
?>

<div class="executive-index">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fas fa-user-tie"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Executive', ['create'], ['class' => 'btn btn-primary aclink']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'user_id',
                    'header' => '<div class="th-flex"><i class="fas fa-user"></i><span>Executive</span></div>',
                    'value' => function($model) {
                        return $model->user ? $model->user->first_name . ' ' . $model->user->last_name : '<span class="text-muted">Unknown</span>';
                    },
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'role',
                    'header' => '<div class="th-flex"><i class="fas fa-briefcase"></i><span>Role / Position</span></div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'department_id',
                    'header' => '<div class="th-flex"><i class="fas fa-building"></i><span>Department</span></div>',
                    'value' => function($model) {
                        return $model->department ? Html::encode($model->department->name) : '<span class="text-muted">N/A</span>';
                    },
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'start_date',
                    'header' => '<div class="th-flex"><i class="fas fa-calendar-alt"></i><span>Start Date</span></div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'end_date',
                    'header' => '<div class="th-flex"><i class="fas fa-calendar-check"></i><span>End Date</span></div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'is_active',
                    'header' => '<div class="th-flex"><i class="fas fa-check-circle"></i><span>Active</span></div>',
                    'value' => function($model) { return $model->is_active ? 'Yes' : 'No'; },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete}',
                    'buttons' => [
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $model->id], [
                                'class' => 'action-icon',
                                'title' => 'Update Executive',
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="fas fa-trash-alt"></i>', ['delete', 'id' => $model->id], [
                                'class' => 'action-icon',
                                'title' => 'Delete Executive',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this executive?',
                                    'method' => 'post',
                                ],
                            ]);
                        },
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i><span>Actions</span></div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
        ]); ?>
    </div>
</div>
