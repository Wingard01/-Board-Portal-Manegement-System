<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Committee Performance Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-committees">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-users mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-file-csv mr-1"></i> Export CSV', ['export-committees', 'company_id' => $companyId], [
                        'class' => 'btn btn-success btn-sm'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-print mr-1"></i> Print', ['print-committees', 'company_id' => $companyId], [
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
                    [
                        'attribute' => 'name',
                        'format' => 'html',
                        'value' => function($model) {
                            return Html::a($model->name, ['/committees/view', 'id' => $model->id], [
                                'target' => '_blank'
                            ]);
                        }
                    ],
                    [
                        'attribute' => 'description',
                        'value' => function($model) {
                            return \yii\helpers\StringHelper::truncate($model->description, 50);
                        }
                    ],
                    [
                        'attribute' => 'company.name',
                        'label' => 'Company'
                    ],
                    [
                        'attribute' => 'department.name',
                        'label' => 'Department'
                    ],
                    [
                        'attribute' => 'membersCount',
                        'label' => 'Members',
                        'value' => function($model) {
                            return count($model->members);
                        }
                    ],
                    [
                        'attribute' => 'status',
                        'filter' => [
                            'active' => 'Active',
                            'inactive' => 'Inactive'
                        ],
                        'content' => function($model) {
                            $badge = $model->status === 'active' ? 'success' : 'secondary';
                            return '<span class="badge badge-' . $badge . '">' . ucfirst($model->status) . '</span>';
                        },
                        'format' => 'raw'
                    ],
                    [
                        'attribute' => 'created_at',
                        'format' => 'date'
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view}',
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('View Details', ['/committees/view', 'id' => $model->id], [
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