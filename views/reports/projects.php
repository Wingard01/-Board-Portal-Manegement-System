<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Projects Portfolio Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-projects">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-project-diagram mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-download mr-1"></i> Export PDF', ['export-pdf', 'type' => 'projects'], [
                        'class' => 'btn btn-primary btn-sm',
                        'target' => '_blank'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-file-excel mr-1"></i> Export Excel', ['export-excel', 'type' => 'projects'], [
                        'class' => 'btn btn-success btn-sm'
                    ]) ?>
                </div>
            </div>
        </div>
        <div class="card-body">
            <?php Pjax::begin(); ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel ?? null,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    [
                        'attribute' => 'name',
                        'format' => 'html',
                        'value' => function($model) {
                            return Html::a($model->name, ['/project/view', 'id' => $model->id], [
                                'target' => '_blank'
                            ]);
                        }
                    ],
                    [
                        'attribute' => 'department.name',
                        'label' => 'Department'
                    ],
                    [
                        'attribute' => 'manager.username',
                        'label' => 'Project Manager'
                    ],
                    'start_date:date',
                    'end_date:date',
                    [
                        'attribute' => 'status',
                        'filter' => ['planning' => 'Planning', 'active' => 'Active', 'on_hold' => 'On Hold', 'completed' => 'Completed', 'cancelled' => 'Cancelled'],
                        'content' => function($model) {
                            $statusColors = [
                                'planning' => 'info',
                                'active' => 'success',
                                'on_hold' => 'warning',
                                'completed' => 'primary',
                                'cancelled' => 'danger'
                            ];
                            $color = $statusColors[$model->status] ?? 'secondary';
                            return '<span class="badge badge-' . $color . '">' . ucfirst($model->status) . '</span>';
                        },
                        'format' => 'raw'
                    ],
                    [
                        'attribute' => 'progress',
                        'content' => function($model) {
                            $progress = $model->progress ?? 0;
                            $color = $progress >= 80 ? 'success' : ($progress >= 50 ? 'warning' : 'danger');
                            return '<div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-' . $color . '" role="progressbar" style="width: ' . $progress . '%;" 
                                    aria-valuenow="' . $progress . '" aria-valuemin="0" aria-valuemax="100">
                                    ' . $progress . '%
                                </div>
                            </div>';
                        },
                        'format' => 'raw'
                    ],
                ],
            ]); ?>
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>