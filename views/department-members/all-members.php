<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Department Members';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.department-members-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.department-members-index .fa-users {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}
.department-members-index .float-right .btn {
    margin-top: -2px;
}
.department-members-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.department-members-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}
.department-members-index .action-icon {
    color: #1a73e8;
    font-size: 1.1rem;
    padding: 0 6px;
    text-decoration: none;
    transition: color 0.2s ease;
}
.department-members-index .action-icon:hover {
    color: #0c47a1;
}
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
.department-members-index .btn.btn-primary {
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
CSS;
$this->registerCss($css);
?>

<div class="department-members-index">

    <div class="row mb-0">
        <div class="col">
            <h4><i class="fa fa-users"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Member', ['add'], ['class' => 'aclink btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive mt-3">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'id',
                    'header' => '<i class="fas fa-id-badge"></i> ID',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'department_id',
                    'header' => '<i class="fas fa-building"></i> Department',
                    'value' => fn($model) => $model->department ? Html::encode($model->department->name) : '<span class="text-muted">N/A</span>',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'user_id',
                    'header' => '<i class="fas fa-user"></i> User',
                    'value' => fn($model) => $model->user ? Html::encode($model->user->username) : '<span class="text-muted">N/A</span>',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'role',
                    'header' => '<i class="fas fa-user-tag"></i> Role',
                    'value' => fn($model) => $model->role ?: '<span class="text-muted">N/A</span>',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'created_at',
                    'header' => '<i class="fas fa-calendar-alt"></i> Joined At',
                    'format' => ['datetime', 'php:d M Y H:i'],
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
                            return Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                                'title' => 'Delete',
                                'class' => 'action-icon',
                                'data' => [
                                    'confirm' => 'Are you sure you want to remove this member?',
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
