<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Resolutions Tracking Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-resolutions">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-file-signature mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-file-csv mr-1"></i> Export CSV', ['export-resolutions', 'company_id' => $companyId], [
                        'class' => 'btn btn-success btn-sm'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-print mr-1"></i> Print', ['print-resolutions', 'company_id' => $companyId], [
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
                        'attribute' => 'resolution_text',
                        'format' => 'html',
                        'value' => function($model) {
                            return Html::a(
                                \yii\helpers\StringHelper::truncate($model->resolution_text, 100),
                                ['/resolutions/view', 'id' => $model->id],
                                ['target' => '_blank', 'title' => $model->resolution_text]
                            );
                        }
                    ],
                    [
                        'attribute' => 'status',
                        'filter' => [
                            'proposed' => 'Proposed',
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                            'implemented' => 'Implemented'
                        ],
                        'content' => function($model) {
                            $statusColors = [
                                'proposed' => 'primary',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                'implemented' => 'info'
                            ];
                            $color = $statusColors[$model->status] ?? 'secondary';
                            return '<span class="badge badge-' . $color . '">' . ucfirst($model->status) . '</span>';
                        },
                        'format' => 'raw'
                    ],
                    [
                        'attribute' => 'priority',
                        'content' => function($model) {
                            if (!$model->priority) return 'N/A';
                            
                            $priorityColors = [
                                1 => 'danger',
                                2 => 'warning',
                                3 => 'info',
                                4 => 'secondary'
                            ];
                            $color = $priorityColors[$model->priority] ?? 'secondary';
                            $labels = [1 => 'High', 2 => 'Medium', 3 => 'Low', 4 => 'Lowest'];
                            return '<span class="badge badge-' . $color . '">' . ($labels[$model->priority] ?? $model->priority) . '</span>';
                        },
                        'format' => 'raw'
                    ],
                    [
                        'attribute' => 'meeting.title',
                        'label' => 'Meeting'
                    ],
                    [
                        'attribute' => 'meeting.start_time',
                        'label' => 'Meeting Date',
                        'format' => 'datetime'
                    ],
                    [
                        'attribute' => 'createdBy.username',
                        'label' => 'Created By'
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view}',
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('View Details', ['/resolutions/view', 'id' => $model->id], [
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