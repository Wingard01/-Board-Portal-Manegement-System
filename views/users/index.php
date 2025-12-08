<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $currentUser app\models\Users */

$this->title = 'Company Users';

// Custom CSS (same style as board-index)
$css = <<<CSS
.user-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.user-index .fa-users {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons */
.user-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.user-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.user-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 4px !important;
    padding: 0 !important;
    transition: color 0.2s ease;
}
.user-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Table headers */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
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

<div class="user-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-users"></i><?= Html::encode($this->title) ?></h4>
        </div>

        <div class="col">
            <div class="float-right">
                <?php if (Yii::$app->user->can('user.create')): ?>
                    <?= Html::a('<i class="fa fa-user-plus"></i> Add User', ['create'], ['class' => 'btn btn-primary']) ?>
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

                /* ================================
                   First Name
                ================================= */
                [
                    'attribute' => 'first_name',
                    'header' => '<div class="th-flex"><i class="fa fa-user"></i> First Name</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => fn($m) => $m->first_name ?: '-',
                ],

                /* ================================
                   Last Name
                ================================= */
                [
                    'attribute' => 'last_name',
                    'header' => '<div class="th-flex"><i class="fa fa-user"></i> Last Name</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'value' => fn($m) => $m->last_name ?: '-',
                ],

                /* ================================
                   Username
                ================================= */
                // [
                //     'attribute' => 'username',
                //     'header' => '<div class="th-flex"><i class="fa fa-at"></i> Username</div>',
                //     'headerOptions' => ['style' => 'text-align:left;'],
                // ],

                [
                    'attribute' => 'email',
                    'header' => '<div class="th-flex"><i class="fa fa-envelope"></i> Email</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                [
                    'attribute' => 'phone_number',
                    'value' => fn($m) => $m->phone_number ?: '-',
                    'header' => '<div class="th-flex"><i class="fa fa-phone"></i> Phone</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                // [
                //     'attribute' => 'residence',
                //     'value' => fn($m) => $m->residence ?: '-',
                //     'header' => '<div class="th-flex"><i class="fa fa-home"></i> Residence</div>',
                //     'headerOptions' => ['style' => 'text-align:left;'],
                // ],

                // [
                //     'attribute' => 'home_district',
                //     'value' => fn($m) => $m->home_district ?: '-',
                //     'header' => '<div class="th-flex"><i class="fa fa-map-marker-alt"></i> Home District</div>',
                //     'headerOptions' => ['style' => 'text-align:left;'],
                // ],

                // [
                //     'attribute' => 'nin',
                //     'value' => fn($m) => $m->nin ?: '-',
                //     'header' => '<div class="th-flex"><i class="fa fa-id-card"></i> NIN</div>',
                //     'headerOptions' => ['style' => 'text-align:left;'],
                // ],

                [
                    'attribute' => 'role_name',
                    'format' => 'raw',
                    'value' => fn($m) =>
                    $m->role_name
                        ? Html::tag('span', $m->role_name, ['class' => 'badge bg-primary'])
                        : '-',
                    'header' => '<div class="th-flex"><i class="fa fa-shield-alt"></i> Role</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                // [
                //     'attribute' => 'created_at',
                //     'format' => ['datetime', 'php:M j, Y g:i A'],
                //     'header' => '<div class="th-flex"><i class="fa fa-calendar-alt"></i> Created</div>',
                //     'headerOptions' => ['style' => 'text-align:left;'],
                // ],

                /* ================================
                   Actions (Board-style)
                ================================= */
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {edit} {delete}',
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i> Actions</div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'buttons' => [

                        'view' => function ($url, $model) use ($currentUser, $allowedCompanies) {
                            if (!$currentUser->isSuperAdmin() && !in_array($model->company_id, $allowedCompanies)) {
                                return '';
                            }
                            return Html::a('<i class="fa fa-eye action-icon"></i>', $url, [
                                'title' => 'View Details',
                                'class' => 'action-icon',
                            ]);
                        },

                        'edit' => function ($url, $model) use ($currentUser, $allowedCompanies) {
                            if (!Yii::$app->user->can('user.update')) return '';
                            if (!$currentUser->isSuperAdmin() && !in_array($model->company_id, $allowedCompanies)) return '';

                            return Html::a('<i class="fas fa-edit action-icon"></i>', $url, [
                                'title' => 'Update User',
                                'class' => 'action-icon',
                            ]);
                        },


                        'delete' => function ($url, $model) use ($currentUser, $allowedCompanies) {
                            if (!Yii::$app->user->can('user.delete')) return '';
                            if (!$currentUser->isSuperAdmin() && !in_array($model->company_id, $allowedCompanies)) return '';

                            return Html::a('<i class="fas fa-trash action-icon"></i>', $url, [
                                'title' => 'Delete User',
                                'class' => 'action-icon',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this user?',
                                    'method' => 'post',
                                ],
                            ]);
                        },


                    ],
                ],
            ],
        ]); ?>
    </div>
</div>