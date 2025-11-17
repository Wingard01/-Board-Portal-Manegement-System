<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'User Management Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-users">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-users-cog mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-file-csv mr-1"></i> Export CSV', ['export-users', 'company_id' => $companyId], [
                        'class' => 'btn btn-success btn-sm'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-print mr-1"></i> Print', ['print-users', 'company_id' => $companyId], [
                        'class' => 'btn btn-primary btn-sm',
                        'target' => '_blank'
                    ]) ?>
                </div>
            </div>
        </div>
        <div class="card-body">
            <?php Pjax::begin(); ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    'username',
                    'email:email',
                    [
                        'attribute' => 'fullName',
                        'label' => 'Full Name',
                        'value' => function($model) {
                            return $model->getFullName();
                        }
                    ],
                    [
                        'attribute' => 'role_name',
                        'label' => 'Role',
                        'content' => function($model) {
                            $roleColors = [
                                'superadmin' => 'danger',
                                'GroupCEO' => 'primary',
                                'CompanyCEO' => 'success',
                                'GroupBM' => 'info',
                                'CompanyBM' => 'warning',
                                'admin' => 'secondary'
                            ];
                            $color = $roleColors[$model->role_name] ?? 'secondary';
                            return '<span class="badge badge-' . $color . '">' . ($model->role_name ?? 'N/A') . '</span>';
                        },
                        'format' => 'raw'
                    ],
                    [
                        'attribute' => 'role_level',
                        'label' => 'Level'
                    ],
                    [
                        'attribute' => 'company.name',
                        'label' => 'Company'
                    ],
                    'phone',
                    [
                        'attribute' => 'created_at',
                        'format' => 'date'
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view}',
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('View Details', ['/user/view', 'id' => $model->id], [
                                    'class' => 'btn btn-xs btn-outline-primary'
                                ]);
                            }
                        ]
                    ],
                ],
            ]); ?>
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>