<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $meeting app\models\Meetings */
/* @var $minutes app\models\Minutes[] */

if (!isset($meeting)) {
    throw new \yii\base\InvalidArgumentException('The $meeting variable is not set in _minutes.php');
}

// If minutes is not passed, fetch it from the meeting model
if (!isset($minutes)) {
    $minutes = $meeting->minutes;
}

$this->title = 'Meeting Minutes';

// Ensure $minutes is always an array for ArrayDataProvider
$minutesArray = $minutes ? (is_array($minutes) ? $minutes : [$minutes]) : [];
?>

<?php
$css = <<<CSS
.minutes-card h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10,12,14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.minutes-card .fa-file-alt {
    color: rgb(10,12,14);
    font-size: 0.8rem;
}
.minutes-card .float-right .btn {
    margin-top: -2px;
}
.minutes-card .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.minutes-card .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}
.minutes-card .btn.btn-info {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
}
.minutes-card .btn.btn-info:hover {
    background-color: #138496 !important;
    border-color: #138496 !important;
}
.minutes-card .action-icon {
    color: #1a73e8;
    font-size: 1.1rem;
    padding: 0 6px;
    text-decoration: none;
    transition: color 0.2s ease;
}
.minutes-card .action-icon:hover {
    color: #0c47a1;
}
.action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
}
.action-icon:hover {
    color: #155ab6 !important;
}
.minutes-card .card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    margin-bottom: 1rem;
}
.minutes-card .card-header {
    background-color: #1a73e8 !important;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.minutes-card .table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
}
.badge.bg-secondary { background-color: #6c757d !important; }
.badge.bg-success { background-color: #28a745 !important; }
.badge.bg-warning { background-color: #ffc107 !important; }
.badge.bg-danger { background-color: #dc3545 !important; }
CSS;
$this->registerCss($css);
?>

<div class="minutes-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-file-alt"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right d-flex gap-2">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;Add Minutes', ['minutes/create', 'meeting_id'=>$meeting->id], ['class'=>'btn btn-primary btn-sm']) ?>
                <?= Html::a('<i class="fa fa-file-pdf"></i>&nbsp;Generate PDF', ['minutes/generate-pdf', 'meeting_id'=>$meeting->id], ['class'=>'btn btn-info btn-sm','target'=>'_blank']) ?>
            </div>
        </div>
    </div>

    <?php if (empty($minutesArray)): ?>
        <div class="alert alert-info">
            No minutes recorded yet. Click "Add Minutes" to add one.
        </div>
    <?php else: ?>
        <div class="table-responsive card">
            <?= GridView::widget([
                'dataProvider' => new \yii\data\ArrayDataProvider([
                    'allModels' => $minutesArray,
                    'pagination' => false,
                ]),
                'layout' => "{items}",
                'tableOptions' => ['class'=>'table table-striped table-hover'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    [
                        'attribute' => 'content',
                        'header' => '<i class="fas fa-align-left"></i> Content',
                        'format' => 'raw',
                        'value' => function($model) {
                            return Html::encode($model->content ?: '-');
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'header' => '<i class="fas fa-info-circle"></i> Status',
                        'format' => 'raw',
                        'value' => function($model){
                            $statusClass = match($model->status){
                                'draft' => 'bg-secondary',
                                'approved' => 'bg-success',
                                'pending' => 'bg-warning',
                                default => 'bg-danger',
                            };
                            return '<span class="badge '.$statusClass.'">'.Html::encode(ucfirst($model->status ?: 'Unknown')).'</span>';
                        },
                    ],
                    [
                        'attribute' => 'createdBy.username',
                        'header' => '<i class="fas fa-user"></i> Created By',
                        'value' => function($model) {
                            return $model->createdBy->username ?? '-';
                        },
                    ],
                    [
                        'attribute' => 'approvedBy.username',
                        'header' => '<i class="fas fa-user-check"></i> Approved By',
                        'value' => function($model) {
                            return $model->approvedBy->username ?? '-';
                        },
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{update} {delete}',
                        'buttons' => [
                            'update' => function($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', ['minutes/update', 'id'=>$model->id], ['class'=>'action-icon','title'=>'Edit']);
                            },
                            'delete' => function($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', ['minutes/delete', 'id'=>$model->id], [
                                    'class'=>'action-icon',
                                    'data' => ['confirm'=>'Are you sure you want to delete this minute?','method'=>'post']
                                ]);
                            },
                        ],
                        'header'=>'<i class="fas fa-cog"></i> Actions',
                        'headerOptions'=>['style'=>'text-align:left;'],
                    ],
                ],
            ]); ?>
        </div>
    <?php endif; ?>

</div>

<?php
$this->registerJs(<<<JS
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
});
JS
);
?>