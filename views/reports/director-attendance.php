<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Director Attendance Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-director-attendance">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-user-check mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-download mr-1"></i> Export PDF', ['export-pdf', 'type' => 'director-attendance'], [
                        'class' => 'btn btn-primary btn-sm',
                        'target' => '_blank'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-file-excel mr-1"></i> Export Excel', ['export-excel', 'type' => 'director-attendance'], [
                        'class' => 'btn btn-success btn-sm'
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
                    'director_name',
                    'position',
                    'total_meetings',
                    'attended',
                    [
                        'attribute' => 'attendance_rate',
                        'content' => function($model) {
                            $rate = (int) str_replace('%', '', $model['attendance_rate']);
                            $color = $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger');
                            return '<div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-' . $color . '" role="progressbar" style="width: ' . $rate . '%;" 
                                    aria-valuenow="' . $rate . '" aria-valuemin="0" aria-valuemax="100">
                                    ' . $model['attendance_rate'] . '
                                </div>
                            </div>';
                        },
                        'format' => 'raw'
                    ],
                    'last_meeting',
                ],
            ]); ?>
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>