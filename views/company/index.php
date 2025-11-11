<?php
use yii\helpers\Html;
use yii\grid\GridView;
use Yii;

$this->title = 'Companies';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.company-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.company-index .fa-building {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons */
.company-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.company-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.company-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 3px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.company-index .action-icon:hover {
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

<div class="company-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-building"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Company', ['add'], ['class' => 'btn btn-primary']) ?>

                <!-- < ?= Html::a('<i class="fa fa-users"></i>&nbsp;&nbsp;Add Company Members', ['company-members/add'], [
                    'class' => 'btn btn-primary ml-2'
                ]) ?> -->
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
                    'header' => '<div class="th-flex"><i class="fas fa-briefcase"></i> Company Name</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'industry',
                    'header' => '<div class="th-flex"><i class="fas fa-industry"></i> Industry</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'contact_email',
                    'header' => '<div class="th-flex"><i class="fas fa-envelope"></i> Contact Email</div>',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return $model->contact_email
                            ? Html::a("<i class='fas fa-envelope'></i> " . Html::encode($model->contact_email), "mailto:" . Html::encode($model->contact_email))
                            : '<span class="text-muted">N/A</span>';
                    },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'website',
                    'header' => '<div class="th-flex"><i class="fas fa-globe"></i> Website</div>',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return $model->website
                            ? Html::a("<i class='fas fa-link'></i> " . Html::encode($model->website), $model->website, ['target' => '_blank'])
                            : '<span class="text-muted">N/A</span>';
                    },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $model->id], [
                                'title' => 'View',
                                'class' => 'action-icon',
                            ]);
                        },
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $model->id], [
                                'title' => 'Update',
                                'class' => 'action-icon',
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                                'title' => 'Delete',
                                'class' => 'action-icon',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this company?',
                                    'method' => 'post',
                                ],
                            ]);
                        },
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
            'emptyText' => '<div class="empty-message">No companies found.</div>',
        ]); ?>
    </div>
</div>
