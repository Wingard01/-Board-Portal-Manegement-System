<?php

use yii\helpers\Html;
use yii\grid\GridView;

// Page title + breadcrumbs
$this->title = 'Subsidiaries of ' . $company->name;
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Keep the same CSS used in Companies view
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
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}
td {
    padding-left: 1.35rem !important;
}
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
}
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
            <h4>
                <i class="fa fa-building"></i>
                <?= Html::encode($this->title) ?>
            </h4>
        </div>

        <div class="col">
            <div class="float-right">
                <?= Html::a(
                    '<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Subsidiary',
                    ['add', 'parent_id' => $company->id],
                    ['class' => 'btn btn-primary']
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
                    'format' => 'raw',
                    'value' => function ($model) {
                        return Html::a(
                            Html::encode($model->name),
                            ['view', 'id' => $model->id],
                            ['class' => 'fw-bold']
                        );
                    },
                    'header' => '<div class="th-flex"><i class="fas fa-briefcase"></i> Subsidiary Name</div>',
                ],

                [
                    'attribute' => 'headquarters',
                    'header' => '<div class="th-flex"><i class="fas fa-map-marker-alt"></i> Headquarters</div>',
                ],

                [
                    'attribute' => 'contact_phone',
                    'header' => '<div class="th-flex"><i class="fas fa-phone"></i> Phone</div>',
                ],

                [
                    'attribute' => 'contact_email',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return $model->contact_email
                            ? Html::a(
                                "<i class='fas fa-envelope'></i> " . $model->contact_email,
                                "mailto:" . $model->contact_email
                              )
                            : '<span class="text-muted">N/A</span>';
                    },
                    'header' => '<div class="th-flex"><i class="fas fa-envelope"></i> Email</div>',
                ],

                [
                    'attribute' => 'status',
                    'header' => '<div class="th-flex"><i class="fas fa-tag"></i> Status</div>',
                ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{dashboard} {view} {update} {delete}',
                    'buttons' => [
                        'dashboard' => function ($url, $model) {
                            return Html::a(
                                '<i class="fas fa-chart-line"></i>',
                                ['dashboard', 'id' => $model->id],
                                [
                                    'class' => 'action-icon',
                                    'title' => 'Dashboard',
                                ]
                            );
                        },
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                ],
            ],

            'emptyText' => '<div class="empty-message">No subsidiaries found.</div>',
        ]); ?>
    </div>
</div>
