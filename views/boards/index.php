<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Boards;
use Yii;

$this->title = 'The Board';
$this->params['breadcrumbs'][] = $this->title;

$board = $dataProvider->getModels()[0] ?? null; // get first board or null


$css = <<<CSS
.board-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.board-index .fa-chess-board {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons */
.board-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.board-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.board-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 3px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.board-index .action-icon:hover {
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

<div class="board-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-chess-board"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?php
                $companyId = Yii::$app->user->identity->company_id;
                $boardExists = \app\models\Boards::find()->where(['company_id' => $companyId])->exists();
                ?>

                <?php if (Yii::$app->user->identity->isSuperAdmin()): ?>
                    <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Board', ['add'], ['class' => 'btn btn-primary']) ?>
                <?php else: ?>
                    <?php if (!$boardExists): ?>
                        <?= Html::a(
                            '<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Board',
                            ['add', 'company_id' => Yii::$app->user->identity->company_id],
                            ['class' => 'btn btn-primary']
                        ) ?>
                        <!-- <div class="alert alert-warning mb-0 py-1 px-2 d-inline-block" style="font-size: 0.85rem;">
                A board already exists.
            </div> -->
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Add Members button only if a board exists -->
                <?php if ($boardExists && $board): ?>
                    <?= Html::a(
                        '<i class="fa fa-users"></i>&nbsp;&nbsp;Add Board Members',
                        [
                            'board-members/add',
                            'board_id' => $board->id,
                            'company_id' => $board->company_id
                        ],
                        ['class' => 'btn btn-primary ml-2']
                    ) ?>
                <?php endif; ?>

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
                    'header' => '<div class="th-flex"><i class="fas fa-clipboard-list"></i> Board Name</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'description',
                    'header' => '<div class="th-flex"><i class="fas fa-align-left"></i> Description</div>',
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
                // [
                //     'attribute' => 'createdBy.username',
                //     'header' => '<div class="th-flex"><i class="fas fa-user"></i> Created By</div>',
                //     'headerOptions' => ['style' => 'text-align:left;'],
                //     'value' => function ($model) {
                //         return $model->createdBy ? Html::encode($model->createdBy->username) : 'N/A';
                //     }
                // ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{members} {update} {delete}',
                    'buttons' => [
                
                        'members' => function ($url, $model) {
                            $membersExist = \app\models\BoardMembers::find()
                                ->where(['board_id' => $model->id])
                                ->exists();
                
                            if ($membersExist) {
                                return Html::a(
                                    '<i class="fa fa-users"></i>',
                                    ['board-members/index', 'board_id' => $model->id],
                                    [
                                        'title' => 'View Board Members',
                                        'class' => 'action-icon',
                                    ]
                                );
                            }
                            return '';
                        },
                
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
                                    'confirm' => 'Are you sure you want to delete this board?',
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