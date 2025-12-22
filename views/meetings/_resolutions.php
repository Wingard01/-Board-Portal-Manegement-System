<?php
use yii\helpers\Html;
use yii\grid\GridView;

/** @var $meeting \app\models\Meetings */

// Load resolutions from the meeting relationship
$resolutions = $meeting->resolutions ?: [];

$this->title = 'Meeting Resolutions';
?>

<?php
$css = <<<CSS
.resolutions-card h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.resolutions-card .fa-list {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}

.resolutions-card .float-right .btn {
    margin-top: -2px;
}

/* Add button color */
.resolutions-card .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.resolutions-card .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.resolutions-card .action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
}
.resolutions-card .action-icon:hover {
    color: #155ab6 !important;
}

/* Status badges */
.badge.bg-secondary {
    background-color: #6c757d !important;
}
.badge.bg-warning {
    background-color: #ffc107 !important;
}
.badge.bg-primary {
    background-color: #1a73e8 !important;
}
.badge.bg-success {
    background-color: #28a745 !important;
}
.badge.bg-danger {
    background-color: #dc3545 !important;
}

.resolutions-card .card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    margin-bottom: 1rem;
}

.resolutions-card .card-header {
    background-color: #1a73e8 !important;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.resolutions-card .table {
    margin-bottom: 0;
}

.resolutions-card .table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
}

/* Ensure proper alignment */
.resolutions-card .table td {
    vertical-align: middle !important;
}
CSS;

$this->registerCss($css);
?>

<div class="resolutions-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-list"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Resolution', ['resolutions/create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <?php if (empty($resolutions)): ?>
        <div class="alert alert-info">
            No resolutions found for this meeting. Click "Add Resolution" to add one.
        </div>
    <?php else: ?>
        <div class="table-responsive card">
            <?= GridView::widget([
                'dataProvider' => new \yii\data\ArrayDataProvider([
                    'allModels' => $resolutions,
                    'pagination' => false,
                ]),
                'layout' => "{items}",
                'tableOptions' => ['class' => 'table table-striped table-hover'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    [
                        'attribute' => 'resolution_text',
                        'header' => '<i class="fas fa-align-left"></i> Resolution',
                        'value' => function($model) { 
                            return Html::encode($model->resolution_text ?: '-'); 
                        },
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ],
                    [
                        'attribute' => 'status',
                        'header' => '<i class="fas fa-info-circle"></i> Status',
                        'format' => 'raw',
                        'value' => function($model) {
                            $statusClass = '';
                            switch($model->status) {
                                case 'draft': $statusClass = 'bg-secondary'; break;
                                case 'pending': $statusClass = 'bg-warning'; break;
                                case 'in-progress': $statusClass = 'bg-primary'; break;
                                case 'approved': $statusClass = 'bg-success'; break;
                                case 'rejected': $statusClass = 'bg-danger'; break;
                                default: $statusClass = 'bg-secondary';
                            }
                            return '<span class="badge ' . $statusClass . '">' . 
                                   Html::encode(ucfirst($model->status ?: 'Draft')) . 
                                   '</span>';
                        },
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ],
                    [
                        'attribute' => 'createdBy.username',
                        'header' => '<i class="fas fa-user"></i> Created By',
                        'value' => function($model) {
                            return $model->createdBy->username ?? '-';
                        },
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ],
                    [
                        'attribute' => 'approvedBy.username',
                        'header' => '<i class="fas fa-user-check"></i> Approved By',
                        'value' => function($model) {
                            return $model->approvedBy->username ?? '-';
                        },
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('<i class="fas fa-eye"></i>', ['resolutions/view', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'title' => 'View'
                                ]);
                            },
                            'update' => function($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', ['resolutions/update', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'title' => 'Edit'
                                ]);
                            },
                            'delete' => function($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', ['resolutions/delete', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this resolution?',
                                        'method' => 'post'
                                    ]
                                ]);
                            }
                        ],
                        'header' => '<i class="fas fa-cog"></i> Actions',
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ]
                ],
            ]); ?>
        </div>
    <?php endif; ?>

</div>