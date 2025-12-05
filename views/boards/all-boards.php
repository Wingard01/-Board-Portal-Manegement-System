<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Boards;
use Yii;

$this->title = 'Boards';
$this->params['breadcrumbs'][] = $this->title;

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

                <!-- GLOBAL USER CAN ALWAYS ADD BOARDS -->
                <?= Html::a(
                    '<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Board',
                    ['add'],
                    ['class' => 'btn btn-primary']
                ) ?>

               
                    <?= Html::a(
                        '<i class="fa fa-user-plus"></i>&nbsp;&nbsp;Add Members',
                        ['/board-members/add'],
                        ['class' => 'btn btn-primary ml-2']
                    ) ?>
                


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
                    'attribute' => 'company.name',
                    'header' => '<div class="th-flex"><i class="fas fa-building"></i> Company</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => fn($model) => $model->company->name ?? 'N/A',
                ],
                [
                    'attribute' => 'created_at',
                    'header' => '<div class="th-flex"><i class="fas fa-calendar-alt"></i> Created At</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => fn($model) => Yii::$app->formatter->asDatetime($model->created_at),
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{members} {update} {delete}',
                    'buttons' => [

                        'members' => function ($url, $model) {
                            return Html::a(
                                '<i class="fa fa-users"></i>',
                                ['board-members/index', 'board_id' => $model->id],
                                [
                                    'title' => 'Board Members',
                                    'class' => 'action-icon',
                                ]
                            );
                        },


                        'update' => fn($url, $model) =>
                        Html::a('<i class="fas fa-edit"></i>', ['edit', 'id' => $model->id], [
                            'title' => 'Edit',
                            'class' => 'action-icon',
                        ]),

                        'delete' => fn($url, $model) =>
                        Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                            'title' => 'Delete',
                            'class' => 'action-icon',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this board?',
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