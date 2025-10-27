<?php
use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Boards;
use Yii;
use yii\helpers\Url;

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
    font-size: 0.8rem;
}
.board-index .float-right .btn {
    margin-top: -2px;
}

/* Add Board button styling */
.board-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.90rem !important;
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
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.board-index .action-icon:hover {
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

<div class="board-index">

    <div class="row mb-0">
        <div class="col">
            <h4><i class="fa fa-chess-board"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?php
                $companyId = Yii::$app->user->identity->company_id;
                $boardExists = Boards::find()->where(['company_id' => $companyId])->exists();
                ?>

                <?php if (Yii::$app->user->identity->isSuperAdmin()): ?>
                    <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Board', ['add'], ['class' => 'btn btn-primary']) ?>
                <?php else: ?>
                    <?php if (!$boardExists): ?>
                        <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Board', ['add'], ['class' => 'btn btn-primary']) ?>
                    <?php else: ?>
                        <div class="alert alert-warning mb-0 py-1 px-2" style="font-size: 0.85rem;">
                            You already have a board created.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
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
                    'attribute' => 'company.name',
                    'header' => '<div class="th-flex"><i class="fas fa-building"></i> Company</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => function ($model) {
                        return $model->company ? Html::encode($model->company->name) : 'N/A';
                    },
                ],
                [
                    'attribute' => 'name',
                    'header' => '<div class="th-flex"><i class="fas fa-chess-board"></i> Board Name</div>',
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
