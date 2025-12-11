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

/* Action icons container - FIXED FOR SINGLE LINE */
.resolutions-card .action-icons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    white-space: nowrap;
    flex-wrap: nowrap;
    min-height: 32px;
}

/* Action icons */
.resolutions-card .action-icon {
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

.resolutions-card .action-icon:hover {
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

.status-draft {
    background-color: #f8f9fa;
    color: #6c757d;
    border: 1px solid #dee2e6;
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

.status-approved {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-rejected {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Table cell alignment - FIXED */
.resolutions-card .table td {
    vertical-align: middle !important;
    border-top: 1px solid #dee2e6;
}

/* Action column styling - FIXED */
.resolutions-card .table .action-column {
    width: 140px;
    min-width: 140px;
    text-align: center;
}

/* Status column styling */
.resolutions-card .table .status-column {
    width: 100px;
    min-width: 100px;
    text-align: center;
}

/* Created by/Approved by column styling */
.resolutions-card .table .user-column {
    width: 120px;
    min-width: 120px;
    text-align: center;
}

/* Serial number column */
.resolutions-card .table .serial-column {
    width: 50px;
    min-width: 50px;
    text-align: center;
}

/* Resolution text column */
.resolutions-card .table .resolution-column {
    text-align: left;
}

.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
    justify-content: flex-start;
}

/* Center align for status and action columns */
.th-flex-center {
    display: flex;
    align-items: center;
    gap: 4px;
    justify-content: center;
}

th .th-flex i,
th .th-flex-center i {
    margin: 0;
    padding: 0;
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
    width: 100%;
    table-layout: fixed; /* Ensures consistent column widths */
}

.resolutions-card .table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
    vertical-align: middle !important;
    border-bottom: 2px solid #dee2e6;
}

.resolutions-card .btn-light {
    background-color: #fff;
    border-color: #fff;
    color: #1a73e8;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.resolutions-card .btn-light:hover {
    background-color: #f8f9fa;
    color: #155ab6;
    transform: translateY(-1px);
}

/* Ensure proper table layout */
.resolutions-card .table > tbody > tr > td {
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
.resolutions-card .text-truncate {
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    display: block;
}

/* Ensure proper text alignment */
.resolutions-card .table td.text-center {
    text-align: center !important;
}

.resolutions-card .table td.text-left {
    text-align: left !important;
}

.resolutions-card .table th.text-center {
    text-align: center !important;
}

.resolutions-card .table th.text-left {
    text-align: left !important;
}

/* Hover effect for table rows */
.resolutions-card .table-hover tbody tr:hover {
    background-color: #f5f9ff;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .resolutions-card .action-icons {
        gap: 6px;
    }
    
    .resolutions-card .action-icon {
        width: 24px;
        height: 24px;
        font-size: 12px;
    }
    
    .resolutions-card .table > tbody > tr > td {
        padding: 8px 4px;
    }
    
    .resolutions-card .action-column {
        width: 120px;
        min-width: 120px;
    }
    
    .resolutions-card .status-column {
        width: 80px;
        min-width: 80px;
    }
    
    .resolutions-card .user-column {
        width: 100px;
        min-width: 100px;
    }
    
    .resolutions-card .serial-column {
        width: 40px;
        min-width: 40px;
    }
    
    .status-badge {
        padding: 3px 8px;
        font-size: 0.7rem;
    }
    
    .resolutions-card .text-truncate {
        max-width: 200px;
    }
}

@media (max-width: 576px) {
    .resolutions-card .text-truncate {
        max-width: 150px;
    }
    
    .resolutions-card .user-column {
        width: 80px;
        min-width: 80px;
        font-size: 0.8rem;
    }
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
                        'attribute' => 'resolution_text',
                        'header' => '<div class="th-flex"><i class="fas fa-align-left"></i> Resolution</div>',
                        'format' => 'raw',
                        'value' => function($model) {
                            $text = Html::encode($model->resolution_text ?: '-');
                            return '<span class="text-truncate" title="' . Html::encode($model->resolution_text) . '">' . $text . '</span>';
                        },
                        'headerOptions' => [
                            'class' => 'resolution-column text-left',
                        ],
                        'contentOptions' => [
                            'class' => 'resolution-column text-center',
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
                            $status = $model->status ?? 'draft';
                            $statusMap = [
                                'draft' => ['label' => 'Draft', 'class' => 'status-draft'],
                                'pending' => ['label' => 'Pending', 'class' => 'status-pending'],
                                'in-progress' => ['label' => 'In Progress', 'class' => 'status-in-progress'],
                                'approved' => ['label' => 'Approved', 'class' => 'status-approved'],
                                'rejected' => ['label' => 'Rejected', 'class' => 'status-rejected'],
                            ];
                            
                            $statusInfo = $statusMap[$status] ?? $statusMap['draft'];
                            return '<span class="status-badge ' . $statusInfo['class'] . '">' . $statusInfo['label'] . '</span>';
                        },
                    ],
                    [
                        'attribute' => 'createdBy.username',
                        'header' => '<div class="th-flex-center"><i class="fas fa-user-plus"></i> Created By</div>',
                        'format' => 'raw',
                        'value' => function($model) {
                            $username = $model->createdBy->username ?? '-';
                            return '<span class="text-truncate" title="' . Html::encode($username) . '">' . Html::encode($username) . '</span>';
                        },
                        'headerOptions' => [
                            'class' => 'user-column text-center',
                        ],
                        'contentOptions' => [
                            'class' => 'user-column text-center',
                            'style' => 'vertical-align: middle;'
                        ],
                    ],
                    [
                        'attribute' => 'approvedBy.username',
                        'header' => '<div class="th-flex-center"><i class="fas fa-user-check"></i> Approved By</div>',
                        'format' => 'raw',
                        'value' => function($model) {
                            $username = $model->approvedBy->username ?? '-';
                            return '<span class="text-truncate" title="' . Html::encode($username) . '">' . Html::encode($username) . '</span>';
                        },
                        'headerOptions' => [
                            'class' => 'user-column text-center',
                        ],
                        'contentOptions' => [
                            'class' => 'user-column text-center',
                            'style' => 'vertical-align: middle;'
                        ],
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
                                return Html::a('<i class="fas fa-eye"></i>', ['resolutions/view', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'title' => 'View',
                                    'data-toggle' => 'tooltip',
                                    'data-placement' => 'top'
                                ]);
                            },
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', ['resolutions/update', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'title' => 'Edit',
                                    'data-toggle' => 'tooltip',
                                    'data-placement' => 'top'
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', ['resolutions/delete', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'title' => 'Delete',
                                    'data-toggle' => 'tooltip',
                                    'data-placement' => 'top',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this resolution?',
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