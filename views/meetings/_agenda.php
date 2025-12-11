<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $meeting app\models\Meetings */
/* @var $agendaItems app\models\AgendaItem[] */

if (!isset($meeting)) {
    throw new \yii\base\InvalidArgumentException('The $meeting variable is not set in _agenda.php');
}

// If agendaItems is not passed, fetch it from the meeting model
if (!isset($agendaItems)) {
    $agendaItems = $meeting->agendaItems;
}

$this->title = 'Agenda Items';
?>

<?php
$css = <<<CSS
.agenda-card h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.agenda-card .fa-list {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}

.agenda-card .float-right .btn {
    margin-top: -2px;
}

/* Add button color */
.agenda-card .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.agenda-card .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons container - FIXED FOR SINGLE LINE */
.agenda-card .action-icons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    white-space: nowrap;
    flex-wrap: nowrap;
    min-height: 32px;
}

/* Action icons */
.agenda-card .action-icon {
    color: #1a73e8;
    font-size: 14px;
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.2s ease;
    border-radius: 4px;
    background-color: transparent;
    line-height: 1;
    vertical-align: middle;
}

.agenda-card .action-icon:hover {
    color: #0c47a1;
    background-color: rgba(26, 115, 232, 0.1);
    transform: translateY(-1px);
}

/* Status badge styling */
.status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

.status-pending {
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-in-progress {
    background-color: #cce5ff;
    color: #004085;
    border: 1px solid #b8daff;
}

.status-completed {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-cancelled {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Table cell alignment - FIXED */
.agenda-card .table td {
    vertical-align: middle !important;
    border-top: 1px solid #dee2e6;
}

/* Action column styling - FIXED */
.agenda-card .table .action-column {
    width: 140px;
    min-width: 140px;
    text-align: center;
}

/* Status column styling */
.agenda-card .table .status-column {
    width: 100px;
    min-width: 100px;
    text-align: center;
}

/* Title column styling */
.agenda-card .table .title-column {
    text-align: left;
    min-width: 150px;
}

/* Description column styling */
.agenda-card .table .description-column {
    text-align: left;
    min-width: 200px;
}

/* Serial column styling */
.agenda-card .table .serial-column {
    width: 50px;
    min-width: 50px;
    text-align: center;
}

/* Header alignment classes */
.th-flex-left {
    display: flex;
    align-items: center;
    gap: 4px;
    justify-content: flex-start;
}

.th-flex-center {
    display: flex;
    align-items: center;
    gap: 4px;
    justify-content: center;
}

th .th-flex-left i,
th .th-flex-center i {
    margin: 0;
    padding: 0;
}

.agenda-card .card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    margin-bottom: 1rem;
}

.agenda-card .card-header {
    background-color: #1a73e8 !important;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.agenda-card .table {
    margin-bottom: 0;
    width: 100%;
    table-layout: fixed; /* Ensures consistent column widths */
}

.agenda-card .table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
    vertical-align: middle !important;
    border-bottom: 2px solid #dee2e6;
}

.agenda-card .btn-light {
    background-color: #fff;
    border-color: #fff;
    color: #1a73e8;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.agenda-card .btn-light:hover {
    background-color: #f8f9fa;
    color: #155ab6;
    transform: translateY(-1px);
}

/* Ensure proper table layout */
.agenda-card .table > tbody > tr > td {
    padding: 12px 8px;
}

/* Remove Yii GridView default action column styling */
.yii-grid .action-column {
    padding: 0 !important;
}

.yii-grid .action-column a {
    margin: 0 !important;
}

/* Force action icons to stay on one line */
table.table .action-column {
    padding: 8px !important;
}

table.table .action-column .action-icons {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 8px !important;
    flex-wrap: nowrap !important;
}

table.table .action-column .action-icon {
    margin: 0 !important;
    padding: 0 !important;
    display: inline-flex !important;
}

/* Truncate long text */
.agenda-card .text-truncate {
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    display: block;
}

/* Ensure proper text alignment */
.agenda-card .table td.text-center {
    text-align: center !important;
}

.agenda-card .table td.text-left {
    text-align: left !important;
}

.agenda-card .table th.text-center {
    text-align: center !important;
}

.agenda-card .table th.text-left {
    text-align: left !important;
}

/* Hover effect for table rows */
.agenda-card .table-hover tbody tr:hover {
    background-color: #f5f9ff;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .agenda-card .action-icons {
        gap: 6px;
    }
    
    .agenda-card .action-icon {
        width: 24px;
        height: 24px;
        font-size: 12px;
    }
    
    .agenda-card .table > tbody > tr > td {
        padding: 8px 4px;
    }
    
    .agenda-card .action-column {
        width: 120px;
        min-width: 120px;
    }
    
    .agenda-card .status-column {
        width: 80px;
        min-width: 80px;
    }
    
    .agenda-card .title-column {
        min-width: 120px;
    }
    
    .agenda-card .description-column {
        min-width: 150px;
    }
    
    .agenda-card .serial-column {
        width: 40px;
        min-width: 40px;
    }
    
    .status-badge {
        padding: 3px 8px;
        font-size: 0.7rem;
    }
}

@media (max-width: 576px) {
    .agenda-card .title-column,
    .agenda-card .description-column {
        min-width: 100px;
    }
    
    .agenda-card .status-column {
        min-width: 70px;
    }
}
CSS;

$this->registerCss($css);
?>

<div class="agenda-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-list"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Agenda Item', ['agenda-items/create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <?php if (empty($agendaItems)): ?>
        <div class="alert alert-info">
            No agenda items yet. Click "Add Agenda Item" to add one.
        </div>
    <?php else: ?>
        <div class="table-responsive card">
            <?= GridView::widget([
                'dataProvider' => new \yii\data\ArrayDataProvider([
                    'allModels' => $agendaItems,
                    'pagination' => false,
                ]),
                'layout' => "{items}",
                'tableOptions' => ['class' => 'table table-striped table-hover'],
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'contentOptions' => [
                            'class' => 'serial-column text-center',
                            'style' => 'vertical-align: middle;'
                        ],
                        'headerOptions' => [
                            'class' => 'serial-column text-center',
                        ],
                    ],
                    [
                        'attribute' => 'title',
                        'header' => '<div class="th-flex-left"><i class="fas fa-heading"></i> Title</div>',
                        'format' => 'raw',
                        'value' => function($model) {
                            $title = Html::encode($model->title ?: '-');
                            return '<span class="text-truncate" title="' . Html::encode($model->title) . '">' . $title . '</span>';
                        },
                        'headerOptions' => [
                            'class' => 'title-column text-left',
                        ],
                        'contentOptions' => [
                            'class' => 'title-column text-left',
                            'style' => 'vertical-align: middle;'
                        ],
                    ],
                    [
                        'attribute' => 'description',
                        'header' => '<div class="th-flex-left"><i class="fas fa-align-left"></i> Description</div>',
                        'format' => 'raw',
                        'value' => function($model) {
                            $description = Html::encode($model->description ?: '-');
                            return '<span class="text-truncate" title="' . Html::encode($model->description) . '">' . $description . '</span>';
                        },
                        'headerOptions' => [
                            'class' => 'description-column text-left',
                        ],
                        'contentOptions' => [
                            'class' => 'description-column text-left',
                            'style' => 'vertical-align: middle;'
                        ],
                    ],
                    [
                        'attribute' => 'status',
                        'header' => '<div class="th-flex-center"><i class="fas fa-info-circle"></i> Status</div>',
                        'format' => 'raw',
                        'headerOptions' => [
                            'class' => 'status-column text-center',
                        ],
                        'contentOptions' => [
                            'class' => 'status-column text-center',
                            'style' => 'vertical-align: middle;'
                        ],
                        'value' => function($model) {
                            $status = $model->status ?? 'pending';
                            $statusMap = [
                                'pending' => ['label' => 'Pending', 'class' => 'status-pending'],
                                'in-progress' => ['label' => 'In Progress', 'class' => 'status-in-progress'],
                                'completed' => ['label' => 'Completed', 'class' => 'status-completed'],
                                'cancelled' => ['label' => 'Cancelled', 'class' => 'status-cancelled'],
                            ];
                            
                            $statusInfo = $statusMap[$status] ?? $statusMap['pending'];
                            return '<span class="status-badge ' . $statusInfo['class'] . '">' . $statusInfo['label'] . '</span>';
                        },
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'header' => '<div class="th-flex-center"><i class="fas fa-cog"></i> Actions</div>',
                        'headerOptions' => [
                            'class' => 'action-column text-center',
                        ],
                        'contentOptions' => [
                            'class' => 'action-column text-center',
                            'style' => 'vertical-align: middle;'
                        ],
                        'buttons' => [
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fas fa-eye"></i>', ['agenda-items/view', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'title' => 'View',
                                    'data-toggle' => 'tooltip',
                                    'data-placement' => 'top'
                                ]);
                            },
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', ['agenda-items/update', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'title' => 'Edit',
                                    'data-toggle' => 'tooltip',
                                    'data-placement' => 'top'
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', ['agenda-items/delete', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'title' => 'Delete',
                                    'data-toggle' => 'tooltip',
                                    'data-placement' => 'top',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this agenda item?',
                                        'method' => 'post'
                                    ],
                                ]);
                            }
                        ],
                    ],
                ],
            ]) ?>
        </div>
    <?php endif; ?>

</div>

<?php
// Add tooltip initialization
$this->registerJs(<<<JS
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip({
        trigger: 'hover'
    });
});
JS
);
?>