<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Committee Members';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.committee-members-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.committee-members-index .fa-user-friends {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Card wrapper */
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
}

/* Buttons */
.committee-members-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.committee-members-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}
.committee-members-index .btn.btn-secondary {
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
.committee-members-index .btn.btn-secondary:hover {
    background-color: #1a73e8 !important;
    color: #fff !important;
}
/* Make add button icon white */
.committee-members-index .btn.btn-primary i {
    color: #fff !important;
}
/* Make back button icon blue */
.committee-members-index .btn.btn-secondary i {
    color: #1a73e8 !important;
}
.committee-members-index .btn.btn-secondary:hover i {
    color: #fff !important;
}

/* Action icons */
.committee-members-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 3px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.committee-members-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Table */
.committee-members-index .table thead {
    background-color: #f1f5fb;
    color: #333;
    font-weight: 600;
}
.committee-members-index .table-striped tbody tr:nth-of-type(odd) {
    background-color: #f9fbff;
}
.committee-members-index .table-hover tbody tr:hover {
    background-color: #eff6ff;
}

/* Header icons alignment */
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

<div class="committee-members-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-user-friends"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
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
                <?= Html::a(
                    '<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Member', 
                    ['committee-members/add'], 
                    ['class' => 'btn btn-primary']
                ) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive mt-2">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped table-hover align-middle'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'committee.name',
                    'header' => '<div class="th-flex"><i class="fas fa-users-cog"></i> Committee</div>',
                    'value' => function ($model) {
                        return $model->committee ? Html::encode($model->committee->name) : '<span class="text-muted">N/A</span>';
                    },
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'user.username',
                    'header' => '<div class="th-flex"><i class="fas fa-user"></i> User</div>',
                    'value' => function ($model) {
                        return $model->user ? Html::encode($model->user->username) : '<span class="text-muted">N/A</span>';
                    },
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'joined_at',
                    'header' => '<div class="th-flex"><i class="fas fa-calendar-alt"></i> Joined At</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete}',
                    'buttons' => [
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', ['committee-members/edit', 'id' => $model->id], [
                                'title' => 'Edit',
                                'class' => 'action-icon',
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="fas fa-trash"></i>', ['committee-members/delete', 'id' => $model->id], [
                                'title' => 'Delete',
                                'class' => 'action-icon',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this member?',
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