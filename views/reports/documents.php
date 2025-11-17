<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Documents Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-documents">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-file-contract mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-file-csv mr-1"></i> Export CSV', ['export-documents', 'company_id' => $companyId], [
                        'class' => 'btn btn-success btn-sm'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-print mr-1"></i> Print', ['print-documents', 'company_id' => $companyId], [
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
                        'attribute' => 'file_name',
                        'format' => 'html',
                        'value' => function($model) {
                            return Html::a($model->file_name, ['/documents/view', 'id' => $model->id], [
                                'target' => '_blank'
                            ]);
                        }
                    ],
                    'document_type',
                    'file_type',
                    [
                        'attribute' => 'file_size',
                        'value' => function($model) {
                            return Yii::$app->formatter->asShortSize($model->file_size ?? 0);
                        }
                    ],
                    [
                        'attribute' => 'uploader.username',
                        'label' => 'Uploaded By'
                    ],
                    [
                        'attribute' => 'meeting.title',
                        'label' => 'Meeting'
                    ],
                    [
                        'attribute' => 'agendaItem.title',
                        'label' => 'Agenda Item'
                    ],
                    [
                        'attribute' => 'status',
                        'filter' => [
                            'active' => 'Active',
                            'archived' => 'Archived',
                            'deleted' => 'Deleted'
                        ],
                        'content' => function($model) {
                            $statusColors = [
                                'active' => 'success',
                                'archived' => 'warning',
                                'deleted' => 'danger'
                            ];
                            $color = $statusColors[$model->status] ?? 'secondary';
                            return '<span class="badge badge-' . $color . '">' . ucfirst($model->status) . '</span>';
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
                                return Html::a('View Details', ['/documents/view', 'id' => $model->id], [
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