<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use Yii;

$this->title = 'Board Members';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.board-member-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.board-member-index .fa-users {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}
.board-member-index .float-right .btn {
    margin-top: -2px;
}

/* Add Member button styling */
.board-member-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.board-member-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Table & Action Icons */
.board-member-index .table {
    border-radius: 8px;
    overflow: hidden;
}
.board-member-index .table th {
    background-color: #1a73e8;
    color: #fff;
    font-weight: 600;
}
.board-member-index .table-striped tbody tr:nth-of-type(odd) {
    background-color: #f9fbfd;
}
.board-member-index .table-hover tbody tr:hover {
    background-color: #eff6ff !important;
}
.board-member-index td {
    padding-left: 1.35rem !important;
    vertical-align: middle;
}
.board-member-index .action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    transition: color 0.2s ease;
}
.board-member-index .action-icon:hover {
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

/* Empty table message */
.empty-message {
    text-align: center;
    color: #6c757d;
    padding: 1rem;
    font-size: 0.9rem;
}
CSS;
$this->registerCss($css);
?>

<div class="board-member-index">

    <div class="row mb-0">
        <div class="col">
            <h4><i class="fa fa-users"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?php if (Yii::$app->user->can('board-member.create')): ?>
                    <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Member', ['add'], ['class' => 'btn btn-primary']) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive mt-0">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped table-hover'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'board.name',
                    'header' => '<div class="th-flex"><i class="fas fa-chess-board"></i> Board</div>',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function ($model) {
                        return $model->board ? Html::encode($model->board->name) : 'N/A';
                    },
                ],
                [
                    'attribute' => 'user.username',
                    'header' => '<div class="th-flex"><i class="fas fa-user"></i> User</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function ($model) {
                        return $model->user ? Html::encode($model->user->username) : 'N/A';
                    },
                ],
                [
                    'attribute' => 'role',
                    'header' => '<div class="th-flex"><i class="fas fa-id-badge"></i> Role</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'joined_at',
                    'header' => '<div class="th-flex"><i class="fas fa-calendar-alt"></i> Joined</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'format' => ['date', 'php:d M Y'],
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete}',
                    'buttons' => [
                        'update' => function ($url, $model) {
                            if (Yii::$app->user->can('board-member.update')) {
                                return Html::a('<i class="fas fa-edit"></i>', ['edit', 'id' => $model->id], [
                                    'title' => 'Edit',
                                    'class' => 'action-icon',
                                ]);
                            }
                            return '';
                        },
                        'delete' => function ($url, $model) {
                            if (Yii::$app->user->can('board-member.delete')) {
                                return Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                                    'title' => 'Delete',
                                    'class' => 'action-icon',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this member?',
                                        'method' => 'post',
                                    ],
                                ]);
                            }
                            return '';
                        },
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
            'emptyText' => '<div class="empty-message">No board members found.</div>',
        ]); ?>
    </div>

</div>
