<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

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
    color: rgb(10, 12, 14A);
    font-size: 0.8rem;
}
.company-index .float-right .btn {
    margin-top: -2px;
}

/* Add button color */
.company-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.company-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.company-index .action-icon {
    color: #1a73e8;
    font-size: 1.1rem;
    padding: 0 6px;
    text-decoration: none;
    transition: color 0.2s ease;
}
.company-index .action-icon:hover {
    color: #0c47a1;
}

/* Compact action icons */
.action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important; /* smaller */
    margin: 0 2px !important;  /* tighter spacing */
    padding: 0 !important;     /* remove extra padding */
    line-height: 1 !important; /* vertical alignment */
    display: inline-block;
}
.action-icon:hover {
    color: #155ab6 !important;
}

.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;      /* space between icon and text */
}

th .th-flex i {
    margin: 0;     /* remove extra spacing */
    padding: 0;
}

td {
    padding-left: 1.35rem !important; /* align with header text start */
}

/* Make 'Add Company' button label larger and balanced */
.company-index .btn.btn-primary {
    font-size: 0.90rem !important;   /* slightly larger text */
    font-weight: 600 !important;     /* make it bolder */
    padding: 6px 14px !important;    /* balanced padding */
    display: inline-flex;
    align-items: center;
    gap: 6px;                        /* small gap between icon and label */
}


CSS;
$this->registerCss($css);
?>

<div class="company-index">

    <div class="row mb-0">
        <div class="col">
            <h4><i class="fa fa-building"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Company', ['add'], ['class' => 'aclink btn btn-primary']) ?>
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
                    'attribute' => 'id',
                    'header' => '<i class="fas fa-id-badge"></i> ID',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'name',
                    'header' => '<i class="fas fa-briefcase"></i> Company Name',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'industry',
                    'header' => '<i class="fas fa-industry"></i> Industry',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'contact_email',
                    'header' => '<i class="fas fa-envelope"></i> Contact Email',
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
                    'header' => '<i class="fas fa-globe"></i> Website',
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
                                    if (Yii::$app->user->can('company.delete')) {
                                        return Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                                            'title' => 'Delete',
                                            'class' => 'action-icon',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this company?',
                                                'method' => 'post',
                                            ],
                                        ]);
                                    }
                                    return '';
                                },
                    ],
                    'header' => '<i class="fas fa-cog"></i> Actions',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
        ]); ?>
    </div>

</div>