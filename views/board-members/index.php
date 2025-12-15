<?php

use yii\helpers\Html;
use yii\grid\GridView;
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
    font-size: 0.9rem;
}

/* Button styling */
.board-member-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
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
.board-member-index .btn.btn-secondary {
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
.board-member-index .btn.btn-secondary:hover {
    background-color: #1a73e8 !important;
    color: #fff !important;
}
/* Primary button icon (white) */
.board-member-index .btn.btn-primary i {
    color: #fff !important;
}
/* Secondary button icon (blue) */
.board-member-index .btn.btn-secondary i {
    color: #1a73e8 !important;
}
.board-member-index .btn.btn-secondary:hover i {
    color: #fff !important;
}

/* Action icons */
.board-member-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 3px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.board-member-index .action-icon:hover {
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

/* Table padding */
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

/* Empty message */
.empty-message {
    text-align: center;
    color: #6c757d;
    padding: 1rem;
    font-size: 0.9rem;
}

CSS;
$this->registerCss($css);
?>

<div class="board-member-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-users"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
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
                
                <!-- Add Member button -->
                <?php if (isset($boardId) && $boardId): ?>
                    <?= Html::a(
                        '<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Member',
                        ['ad', 'board_id' => $boardId],
                        [
                            'class' => 'btn btn-primary',
                            'id' => 'btn-add-board-member',
                            'title' => 'Smart Add - See existing members while adding new ones',
                        ]
                    ) ?>
                <?php else: ?>
                    <?= Html::a(
                        '<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Member',
                        ['ad'],
                        [
                            'class' => 'btn btn-primary',
                            'id' => 'btn-add-board-member',
                        ]
                    ) ?>
                <?php endif; ?>

                <!-- Optional: Add Board Members button (full workflow) -->
                <!-- 
                <?= Html::a(
                    '<i class="fa fa-plus-circle"></i>&nbsp;&nbsp;Add & Continue',
                    isset($boardId) && $boardId ? ['add', 'board_id' => $boardId] : ['add'],
                    [
                        'class' => 'btn btn-outline-primary',
                        'title' => 'Add members and continue to committees'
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
                    'attribute' => 'board.name',
                    'header' => '<div class="th-flex"><i class="fas fa-chess-board"></i> Board</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function ($model) {
                        return $model->board ? Html::encode($model->board->name) : 'N/A';
                    },
                ],
                [
                    'attribute' => 'user.username',
                    'header' => '<div class="th-flex"><i class="fas fa-user"></i> Member</div>',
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
                // [
                //     'attribute' => 'joined_at',
                //     'header' => '<div class="th-flex"><i class="fas fa-calendar-alt"></i> Joined</div>',
                //     'headerOptions' => ['style' => 'text-align:left;'],
                //     'format' => ['date', 'php:d M Y'],
                // ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {edit} {delete}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a(
                                '<i class="fas fa-eye"></i>',
                                ['view', 'id' => $model->id],
                                [
                                    'title' => 'View',
                                    'class' => 'action-icon',
                                ]
                            );
                        },
                        'edit' => function ($url, $model) {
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
                                        'confirm' => 'Are you sure you want to remove this member?',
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