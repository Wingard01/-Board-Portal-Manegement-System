<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Department Performance Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-department-performance">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-file-csv mr-1"></i> Export CSV', ['export-department-performance', 'company_id' => $companyId], [
                        'class' => 'btn btn-success btn-sm'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-print mr-1"></i> Print', ['print-department-performance', 'company_id' => $companyId], [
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
                            return Html::a($model->name, ['/departments/view', 'id' => $model->id], [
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
                        'attribute' => 'departmentHead.username',
                        'label' => 'Department Head'
                    ],
                    [
                        'attribute' => 'membersCount',
                        'label' => 'Members',
                        'value' => function($model) {
                            return count($model->members);
                        }
                    ],
                    [
                        'attribute' => 'performance_score',
                        'label' => 'Performance Score',
                        'content' => function($model) use ($performanceData) {
                            // Use pre-calculated performance data or calculate on the fly
                            if (isset($performanceData[$model->id])) {
                                $score = $performanceData[$model->id]['score'];
                                $color = $performanceData[$model->id]['color'];
                            } else {
                                // Fallback calculation
                                $score = $model->getPerformanceScore();
                                $color = $model->getPerformanceColor();
                            }
                            
                            return '<div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-' . $color . '" role="progressbar" style="width: ' . $score . '%;" 
                                    aria-valuenow="' . $score . '" aria-valuemin="0" aria-valuemax="100">
                                    ' . $score . '%
                                </div>
                            </div>';
                        },
                        'format' => 'raw'
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view}',
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('View Details', ['/departments/view', 'id' => $model->id], [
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