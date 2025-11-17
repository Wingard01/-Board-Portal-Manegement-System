<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Action Items Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-action-items">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-tasks mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-file-csv mr-1"></i> Export CSV', ['export-action-items', 'company_id' => $companyId], [
                        'class' => 'btn btn-success btn-sm'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-print mr-1"></i> Print', ['print-action-items', 'company_id' => $companyId], [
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
                        'attribute' => 'description',
                        'format' => 'html',
                        'value' => function($model) {
                            return Html::a(
                                \yii\helpers\StringHelper::truncate($model->description, 100),
                                ['/action-items/view', 'id' => $model->id],
                                ['target' => '_blank', 'title' => $model->description]
                            );
                        }
                    ],
                    [
                        'attribute' => 'status',
                        'filter' => [
                            'pending' => 'Pending',
                            'in_progress' => 'In Progress',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled'
                        ],
                        'content' => function($model) {
                            $statusColors = [
                                'pending' => 'warning',
                                'in_progress' => 'info',
                                'completed' => 'success',
                                'cancelled' => 'danger'
                            ];
                            $color = $statusColors[$model->status] ?? 'secondary';
                            return '<span class="badge badge-' . $color . '">' . ucfirst($model->status) . '</span>';
                        },
                        'format' => 'raw'
                    ],
                    [
                        'attribute' => 'due_date',
                        'format' => 'date',
                        'content' => function($model) {
                            $today = date('Y-m-d');
                            $dueDate = $model->due_date;
                            $class = '';
                            
                            if ($dueDate && $model->status !== 'completed') {
                                if ($dueDate < $today) {
                                    $class = 'text-danger font-weight-bold';
                                } elseif ($dueDate == $today) {
                                    $class = 'text-warning font-weight-bold';
                                }
                            }
                            
                            return '<span class="' . $class . '">' . 
                                ($dueDate ? Yii::$app->formatter->asDate($dueDate) : 'Not set') . 
                                '</span>';
                        },
                        'format' => 'raw'
                    ],
                    [
                        'attribute' => 'assignedTo.username',
                        'label' => 'Assigned To'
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
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view}',
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('View Details', ['/action-items/view', 'id' => $model->id], [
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