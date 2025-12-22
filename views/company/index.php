<?php

use yii\helpers\Html;
use yii\grid\GridView;
use Yii;

/** @var app\models\Users $currentUser */
$currentUser = Yii::$app->user->identity;

if ($currentUser && $currentUser->isSuperAdmin()) {
    $this->title = 'Companies';
} else {
    $this->title = 'Your Company';
}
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
                <?php
                $isSuperAdmin = ($currentUser && $currentUser->isSuperAdmin());

                if ($isSuperAdmin) {
                    // SuperAdmin → Add Company
                    echo Html::a(
                        '<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Company',
                        ['add'],
                        ['class' => 'btn btn-primary']
                    );
                } else {
                    // Company User → Add Subsidiary of their company
                    echo Html::a(
                        '<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Subsidiary',
                        ['add', 'parent_id' => $currentUser->company_id],
                        ['class' => 'btn btn-primary']
                    );
                }
                ?>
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
                        $prefix = $model->parent_id ? "<span style='margin-left:20px; color:#6c757d;'>—</span> " : "";
                        return $prefix . Html::encode($model->name);
                    },
                    'header' => '<div class="th-flex"><i class="fas fa-briefcase"></i> Company Name</div>',
                ],

                [
                    'label' => 'Type',
                    'format' => 'raw',
                    'value' => function ($model) {

                        $hasParent = !empty($model->parent_id);
                        $hasChildren = !empty($model->subsidiaries); // from getSubsidiaries()

                        // BOTH Parent & Subsidiary
                        if ($hasParent && $hasChildren) {
                            return '<span class="badge badge-primary">Parent</span>
                        <span class="badge badge-secondary">Subsidiary</span>';
                        }

                        // ONLY Parent
                        if ($hasChildren) {
                            return '<span class="badge badge-primary">Parent</span>';
                        }

                        // ONLY Subsidiary
                        if ($hasParent) {
                            return '<span class="badge badge-secondary">Subsidiary</span>';
                        }

                        // Independent (no parent, no children)
                        return '<span class="badge badge-dark">Independent</span>';
                    }
                ],


                // [
                //     'label' => 'Parent',
                //     'value' => function ($model) {
                //         return $model->parentCompany ? $model->parentCompany->name : '—';
                //     },
                // ],

                [
                    'attribute' => 'industry',
                    'header' => '<div class="th-flex"><i class="fas fa-industry"></i> Industry</div>',
                ],

                [
                    'attribute' => 'contact_email',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return $model->contact_email
                            ? Html::a("<i class='fas fa-envelope'></i> " . Html::encode($model->contact_email), "mailto:" . Html::encode($model->contact_email))
                            : '<span class="text-muted">N/A</span>';
                    },
                ],

                // [
                //     'attribute' => 'website',
                //     'format' => 'raw',
                //     'value' => function ($model) {
                //         return $model->website
                //             ? Html::a("<i class='fas fa-link'></i> " . Html::encode($model->website), $model->website, ['target' => '_blank'])
                //             : '<span class="text-muted">N/A</span>';
                //     },
                // ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        // 'dashboard' => function ($url, $model) {
                        //     return Html::a('<i class="fas fa-chart-line"></i>', ['dashboard', 'id' => $model->id], [
                        //         'title' => 'Dashboard',
                        //         'class' => 'action-icon',
                        //     ]);
                        // },
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                ],
            ],

            'emptyText' => '<div class="empty-message">No companies found.</div>',
        ]); ?>
    </div>
</div>