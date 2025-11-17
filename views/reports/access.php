<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Access & Security Report';
$this->params['breadcrumbs'][] = ['label' => 'Reports Dashboard', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-access">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="card-title">
                        <i class="fas fa-user-lock mr-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                </div>
                <div class="col-md-6 text-right">
                    <?= Html::a('<i class="fas fa-download mr-1"></i> Export PDF', ['export-pdf', 'type' => 'access'], [
                        'class' => 'btn btn-primary btn-sm',
                        'target' => '_blank'
                    ]) ?>
                    <?= Html::a('<i class="fas fa-file-excel mr-1"></i> Export Excel', ['export-excel', 'type' => 'access'], [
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
                    'username',
                    'action',
                    'ip_address',
                    [
                        'attribute' => 'timestamp',
                        'format' => 'datetime'
                    ],
                    [
                        'attribute' => 'status',
                        'content' => function($model) {
                            $color = $model['status'] === 'Success' ? 'success' : 'danger';
                            return '<span class="badge badge-' . $color . '">' . $model['status'] . '</span>';
                        },
                        'format' => 'raw'
                    ],
                    'user_agent',
                ],
            ]); ?>
            <?php Pjax::end(); ?>
        </div>
    </div>
</div>