<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $currentUser app\models\Users */

$this->title = 'Company Users';
?>

<style>
    
.search-wrapper {
    position: relative;
    max-width: 300px;
}

.search-wrapper input {
    width: 100%;
    padding: 4px 12px 4px 28px;
    border-radius: 6px;
    border: 1px solid #ccc;
    height: 32px;
}

.search-wrapper .fa-search {
    position: absolute;
    top: 50%;
    left: 8px;
    transform: translateY(-50%);
    color: #6c757d;
    pointer-events: none;
}

.search-wrapper button {
    position: absolute;
    top: 50%;
    right: 0;
    transform: translateY(-50%);
    height: 32px;
    border: none;
    background: transparent;
    padding: 0 8px;
    cursor: pointer;
    color: #1a73e8;
}

    </style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1"><i class="mdi mdi-account-group me-2"></i>Company Users</h4>
            <p class="text-muted mb-0">Manage users within your company</p>
        </div>
        <?php if (Yii::$app->user->can('user.create')): ?>
            <?= Html::a('<i class="mdi mdi-account-plus me-2"></i> Add User', ['create'], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover table-striped mb-0'],
                'layout' => "{items}\n<div class='p-3'>{pager}{summary}</div>",
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn', 'header' => '#'],
                    
                    // Username
                    [
                        'attribute' => 'username',
                        'headerOptions' => ['class' => 'fw-bold'],
                        'contentOptions' => ['class' => 'fw-semibold'],
                    ],
                    
                    // Email
                    [
                        'attribute' => 'email',
                        'headerOptions' => ['class' => 'fw-bold'],
                    ],
                    
                    // Phone Number
                    [
                        'attribute' => 'phone_number',
                        'headerOptions' => ['class' => 'fw-bold'],
                        'value' => function($model) {
                            return $model->phone_number ?: '-';
                        },
                    ],
                    
                    // Residence
                    [
                        'attribute' => 'residence',
                        'headerOptions' => ['class' => 'fw-bold'],
                        'value' => function($model) {
                            return $model->residence ?: '-';
                        },
                    ],
                    
                    // Home District
                    [
                        'attribute' => 'home_district',
                        'headerOptions' => ['class' => 'fw-bold'],
                        'value' => function($model) {
                            return $model->home_district ?: '-';
                        },
                    ],
                    
                    // NIN
                    [
                        'attribute' => 'nin',
                        'header' => 'NIN',
                        'headerOptions' => ['class' => 'fw-bold'],
                        'value' => function($model) {
                            return $model->nin ?: '-';
                        },
                    ],
                    
                    // Role
                    [
                        'attribute' => 'role_name',
                        'headerOptions' => ['class' => 'fw-bold'],
                        'value' => function($model) {
                            return $model->role_name ? Html::tag('span', $model->role_name, [
                                'class' => 'badge bg-primary'
                            ]) : '-';
                        },
                        'format' => 'raw',
                    ],
                    
                    // Created At
                    [
                        'attribute' => 'created_at',
                        'headerOptions' => ['class' => 'fw-bold'],
                        'format' => ['datetime', 'php:M j, Y g:i A'],
                        'contentOptions' => ['class' => 'text-nowrap'],
                    ],
                    
                    // Actions
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'header' => 'Actions',
                        'headerOptions' => ['class' => 'fw-bold text-center', 'style' => 'width: 140px;'],
                        'contentOptions' => ['class' => 'text-center'],
                        'buttons' => [
                            'view' => function($url, $model) use ($currentUser) {
                                // Company admins can only view users in their company
                                if (!$currentUser->isSuperAdmin() && $model->company_id != $currentUser->company_id) {
                                    return '';
                                }
                                return Html::a('<i class="mdi mdi-eye"></i>', $url, [
                                    'class' => 'btn btn-sm btn-info',
                                    'title' => 'View Details',
                                    'data-toggle' => 'tooltip'
                                ]);
                            },
                            'update' => function($url, $model) use ($currentUser) {
                                if (Yii::$app->user->can('user.update')) {
                                    // Company admins can only update users in their company
                                    if (!$currentUser->isSuperAdmin() && $model->company_id != $currentUser->company_id) {
                                        return '';
                                    }
                                    return Html::a('<i class="mdi mdi-pencil"></i>', $url, [
                                        'class' => 'btn btn-sm btn-warning',
                                        'title' => 'Update User',
                                        'data-toggle' => 'tooltip'
                                    ]);
                                }
                                return '';
                            },
                            'delete' => function($url, $model) use ($currentUser) {
                                if (Yii::$app->user->can('user.delete')) {
                                    // Company admins can only delete users in their company
                                    if (!$currentUser->isSuperAdmin() && $model->company_id != $currentUser->company_id) {
                                        return '';
                                    }
                                    return Html::a('<i class="mdi mdi-delete"></i>', $url, [
                                        'class' => 'btn btn-sm btn-danger',
                                        'title' => 'Delete User',
                                        'data-toggle' => 'tooltip',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this user?',
                                            'method' => 'post',
                                        ],
                                    ]);
                                }
                                return '';
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<!-- Add tooltip initialization script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<style>
.table th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
}

.btn-sm {
    margin: 1px;
    padding: 0.25rem 0.5rem;
}

.badge {
    font-size: 0.75em;
}

/* Responsive table */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
}
</style>