<?php
use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Committees;
use Yii;

$this->title = 'Committees';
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
    font-size: 0.8rem;
}
.committee-index .float-right .btn {
    margin-top: -2px;
}

/* Add Committee button styling */
.committee-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.90rem !important;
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

/* Action icons */
.committee-index .action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.committee-index .action-icon:hover {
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
}
CSS;
$this->registerCss($css);
?>

<div class="committee-index">

    <div class="row mb-0">
        <div class="col">
            <h4><i class="fas fa-users-cog"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Committee', ['add'], ['class' => 'btn btn-primary']) ?>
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
                    'attribute' => 'name',
                    'header' => '<div class="th-flex"><i class="fas fa-user-shield"></i> Committee Name</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'company.name',
                    'header' => '<div class="th-flex"><i class="fas fa-building"></i> Company</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function($model) {
                        return $model->company ? Html::encode($model->company->name) : '-';
                    }
                ],
                [
                    'attribute' => 'department.name',
                    'header' => '<div class="th-flex"><i class="fas fa-briefcase"></i> Department</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function($model) {
                        return $model->department ? Html::encode($model->department->name) : '-';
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
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete}',
                    'buttons' => [
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', ['edit', 'id' => $model->id], [
                                'title' => 'Edit',
                                'class' => 'action-icon',
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="fas fa-trash-alt"></i>', ['delete', 'id' => $model->id], [
                                'title' => 'Delete',
                                'class' => 'action-icon',
                                'data' => ['confirm' => 'Are you sure you want to delete this committee?', 'method' => 'post'],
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
