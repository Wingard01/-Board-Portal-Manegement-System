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
if ($minutes === null) {
    $minutesArray = [];
} elseif (is_array($minutes)) {
    $minutesArray = $minutes;
} elseif (is_object($minutes)) {
    $minutesArray = [$minutes];
} else {
    $minutesArray = [];
}
?>

<?php
$css = <<<CSS
.minutes-card {
    font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}

/* Header Section */
.minutes-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.minutes-header h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.minutes-header h4 i {
    color: #17a2b8;
    font-size: 1rem;
}

/* Button Container */
.minutes-header .button-container {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-shrink: 0;
}

/* Button Styles */
.minutes-header .btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-weight: 500;
    font-size: 0.9rem;
    border: none;
    transition: all 0.3s ease;
    white-space: nowrap;
    text-decoration: none;
}

.minutes-header .btn-primary {
    background: linear-gradient(135deg, #17a2b8, #20c2d8);
    color: white;
}

.minutes-header .btn-primary:hover {
    background: linear-gradient(135deg, #138496, #1aadb9);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(23, 162, 184, 0.2);
    color: white;
}

.minutes-header .btn-info {
    background: linear-gradient(135deg, #1a73e8, #4285f4);
    color: white;
}

.minutes-header .btn-info:hover {
    background: linear-gradient(135deg, #155ab6, #3367d6);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(26, 115, 232, 0.2);
    color: white;
}

/* Card and Table Styles */
.minutes-card .card {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 1rem;
    border: 1px solid #eaeaea;
}

.minutes-card .table thead th {
    background: linear-gradient(135deg, #f8f9fa, #ffffff);
    font-weight: 600;
    color: #2c3e50;
    padding: 1rem;
    border-bottom: 2px solid #eaeaea;
    vertical-align: middle;
    font-size: 0.9rem;
}

.minutes-card .table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid #f0f0f0;
}

.minutes-card .table tbody tr:hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s ease;
}

.minutes-card .table {
    margin-bottom: 0;
}

/* Status badges */
.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
    display: inline-block;
}

.status-draft {
    background: linear-gradient(135deg, #6c757d, #868e96);
    color: white;
}

.status-pending {
    background: linear-gradient(135deg, #ffc107, #ffd54f);
    color: #212529;
}

.status-approved {
    background: linear-gradient(135deg, #28a745, #34ce57);
    color: white;
}

.status-rejected {
    background: linear-gradient(135deg, #dc3545, #e74c3c);
    color: white;
}

/* Action buttons styling */
.action-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.2s ease;
    font-size: 14px;
    margin: 0 3px;
    color: #6c757d;
    background: #f8f9fa;
}

.action-icon:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.action-icon.fa-eye {
    color: #1a73e8;
}

.action-icon.fa-eye:hover {
    background: #1a73e8;
    color: white;
}

.action-icon.fa-edit {
    color: #ffc107;
}

.action-icon.fa-edit:hover {
    background: #ffc107;
    color: #212529;
}

.action-icon.fa-print {
    color: #17a2b8;
}

.action-icon.fa-print:hover {
    background: #17a2b8;
    color: white;
}

.action-icon.fa-trash {
    color: #dc3545;
}

.action-icon.fa-trash:hover {
    background: #dc3545;
    color: white;
}

/* Content cell styling */
.text-truncate-cell {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    display: inline-block;
    vertical-align: middle;
}

.file-attachment {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.8rem;
    color: #6c757d;
    margin-top: 4px;
    padding: 2px 6px;
    background: rgba(23, 162, 184, 0.1);
    border-radius: 4px;
    border: 1px solid rgba(23, 162, 184, 0.2);
}

.file-attachment i {
    font-size: 0.75rem;
    color: #17a2b8;
}

/* Summary footer */
.minutes-card .alert-light {
    background: linear-gradient(135deg, #f8f9fa, #ffffff);
    border: 1px solid #eaeaea;
    border-radius: 8px;
    padding: 1rem 1.25rem;
    margin-top: 1.5rem;
}

.minutes-card .alert-light i.fas.fa-chart-bar {
    color: #17a2b8;
    margin-right: 8px;
}

.minutes-card .alert-light strong {
    color: #2c3e50;
    font-weight: 600;
}

/* Info alert */
.minutes-card .alert-info {
    background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
    border: 1px solid #80deea;
    border-radius: 8px;
    color: #0c5460;
    padding: 1rem 1.25rem;
}

.minutes-card .alert-info i.fas.fa-info-circle {
    color: #17a2b8;
    margin-right: 8px;
}

/* Column alignment helpers */
.th-flex-left,
.th-flex-center {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.th-flex-left {
    justify-content: flex-start;
}

/* Responsive design */
@media (max-width: 768px) {
    .minutes-header {
        flex-direction: column;
        align-items: stretch;
        gap: 1rem;
    }
    
    .minutes-header h4 {
        text-align: center;
        justify-content: center;
    }
    
    .minutes-header .button-container {
        flex-direction: column;
        width: 100%;
    }
    
    .minutes-header .btn {
        width: 100%;
        justify-content: center;
    }
    
    .action-icon {
        width: 28px;
        height: 28px;
        font-size: 12px;
        margin: 0 2px;
    }
    
    .minutes-card .table thead th,
    .minutes-card .table tbody td {
        padding: 0.75rem 0.5rem;
        font-size: 0.85rem;
    }
    
    .text-truncate-cell {
        max-width: 150px;
    }
}
CSS;
$this->registerCss($css);
?>

<div class="minutes-card">

    <!-- Fixed Header with Proper Button Alignment -->
    <div class="minutes-header">
        <h4><i class="fa fa-file-alt"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        
        <div class="button-container">
            <?= Html::a('<i class="fa fa-plus"></i>&nbsp;Add Minutes', 
                ['minutes/create', 'meeting_id' => $meeting->id], 
                ['class' => 'btn btn-primary btn-sm']) ?>
            
            <?= Html::a('<i class="fa fa-file-pdf"></i>&nbsp;Generate PDF', 
                ['minutes/generate-pdf', 'meeting_id' => $meeting->id], 
                ['class' => 'btn btn-info btn-sm', 'target' => '_blank']) ?>
        </div>
    </div>

    <?php if (empty($minutesArray)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No minutes recorded yet. Click "Add Minutes" to add one.
        </div>
    <?php else: ?>
        <div class="table-responsive card">
            <?= GridView::widget([
                'dataProvider' => new \yii\data\ArrayDataProvider([
                    'allModels' => $minutesArray,
                    'pagination' => false,
                ]),
                'layout' => "{items}",
                'tableOptions' => ['class' => 'table table-striped table-hover mb-0'],
                'columns' => [
                    [
                        'attribute' => 'id',
                        'header' => '#',
                        'contentOptions' => [
                            'class' => 'serial-column text-center',
                            'style' => 'width: 50px; vertical-align: middle; font-weight: 600; color: #1a73e8;'
                        ],
                        'headerOptions' => ['class' => 'serial-column text-center'],
                        'value' => function($model, $key, $index) {
                            return $index + 1;
                        },
                    ],
                    [
                        'attribute' => 'content',
                        'header' => '<div class="th-flex-left"><i class="fas fa-align-left"></i> Content</div>',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'content-column text-left', 'style' => 'vertical-align: middle;'],
                        'headerOptions' => ['class' => 'content-column text-left'],
                        'value' => function($model) {
                            $content = $model->content ? Html::encode($model->content) : '-';
                            $attachment = '';
                            
                            if ($model->file_path) {
                                $fileName = basename($model->file_path);
                                $attachment = '<div class="file-attachment mt-1">
                                    <i class="fas fa-paperclip text-muted"></i>
                                    <small class="text-muted">' . Html::encode($fileName) . '</small>
                                </div>';
                            }
                            
                            return '<div class="text-truncate-cell" title="' . Html::encode($model->content) . '">' . 
                                   $content . '</div>' . $attachment;
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'header' => '<div class="th-flex-center"><i class="fas fa-info-circle"></i> Status</div>',
                        'format' => 'raw',
                        'contentOptions' => [
                            'class' => 'status-column text-center',
                            'style' => 'width: 120px; vertical-align: middle;'
                        ],
                        'headerOptions' => ['class' => 'status-column text-center'],
                        'value' => function($model) {
                            $statusClass = '';
                            switch($model->status) {
                                case 'draft': $statusClass = 'status-draft'; break;
                                case 'pending_review': $statusClass = 'status-pending'; break;
                                case 'approved': $statusClass = 'status-approved'; break;
                                case 'rejected': $statusClass = 'status-rejected'; break;
                                default: $statusClass = 'status-draft';
                            }
                            return '<span class="status-badge ' . $statusClass . '">' . 
                                   Html::encode(ucfirst(str_replace('_', ' ', $model->status ?: 'draft'))) . 
                                   '</span>';
                        },
                    ],
                    [
                        'attribute' => 'createdBy.username',
                        'header' => '<div class="th-flex-center"><i class="fas fa-user"></i> Created By</div>',
                        'format' => 'raw',
                        'value' => function($model) {
                            $username = $model->createdBy->username ?? '-';
                            return '<span class="text-truncate-cell d-inline-block" title="' . Html::encode($username) . '">' . 
                                   Html::encode($username) . '</span>';
                        },
                        'contentOptions' => [
                            'class' => 'user-column text-center',
                            'style' => 'width: 120px; vertical-align: middle;'
                        ],
                        'headerOptions' => ['class' => 'user-column text-center'],
                    ],
                    [
                        'attribute' => 'approvedBy.username',
                        'header' => '<div class="th-flex-center"><i class="fas fa-user-check"></i> Approved By</div>',
                        'format' => 'raw',
                        'value' => function($model) {
                            $username = $model->approvedBy->username ?? '-';
                            return '<span class="text-truncate-cell d-inline-block" title="' . Html::encode($username) . '">' . 
                                   Html::encode($username) . '</span>';
                        },
                        'contentOptions' => [
                            'class' => 'user-column text-center',
                            'style' => 'width: 120px; vertical-align: middle;'
                        ],
                        'headerOptions' => ['class' => 'user-column text-center'],
                    ],
                    [
                        'attribute' => 'created_at',
                        'header' => '<div class="th-flex-center"><i class="fas fa-calendar"></i> Created</div>',
                        'format' => 'raw',
                        'value' => function($model) {
                            $date = Yii::$app->formatter->asDate($model->created_at, 'short');
                            return '<span class="text-truncate-cell d-inline-block">' . $date . '</span>';
                        },
                        'contentOptions' => [
                            'class' => 'date-column text-center',
                            'style' => 'width: 100px; vertical-align: middle;'
                        ],
                        'headerOptions' => ['class' => 'date-column text-center'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {edit} {print} {delete}',
                        'header' => '<div class="th-flex-center"><i class="fas fa-cog"></i> Actions</div>',
                        'headerOptions' => [
                            'class' => 'action-column text-center',
                            'style' => 'width: 160px;'
                        ],
                        'contentOptions' => [
                            'class' => 'action-column text-center',
                            'style' => 'vertical-align: middle;'
                        ],
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('<i class="fas fa-eye"></i>', 
                                    ['minutes/view', 'id' => $model->id], 
                                    [
                                        'class' => 'action-icon',
                                        'title' => 'View Details',
                                        'data-toggle' => 'tooltip',
                                        'data-placement' => 'top'
                                    ]
                                );
                            },
                            'edit' => function($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', 
                                    ['minutes/update', 'id' => $model->id], 
                                    [
                                        'class' => 'action-icon',
                                        'title' => 'Edit',
                                        'data-toggle' => 'tooltip',
                                        'data-placement' => 'top'
                                    ]
                                );
                            },
                            'print' => function($url, $model) {
                                return Html::a('<i class="fas fa-print"></i>', 
                                    ['minutes/print', 'id' => $model->id], 
                                    [
                                        'class' => 'action-icon',
                                        'title' => 'Print',
                                        'data-toggle' => 'tooltip',
                                        'data-placement' => 'top',
                                        'target' => '_blank'
                                    ]
                                );
                            },
                            'delete' => function($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', 
                                    ['minutes/delete', 'id' => $model->id], 
                                    [
                                        'class' => 'action-icon',
                                        'title' => 'Delete',
                                        'data-toggle' => 'tooltip',
                                        'data-placement' => 'top',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this minute?',
                                            'method' => 'post',
                                        ]
                                    ]
                                );
                            },
                        ],
                    ],
                ],
                'rowOptions' => function($model, $key, $index, $grid) {
                    return [
                        'data-id' => $model->id,
                        'class' => 'minute-row',
                    ];
                },
            ]); ?>
        </div>
        
        <!-- Summary footer -->
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="alert alert-light d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-chart-bar"></i>
                        <strong>Summary:</strong> 
                        <?php
                        $draftCount = count(array_filter($minutesArray, function($m) { 
                            return $m->status == 'draft'; 
                        }));
                        $approvedCount = count(array_filter($minutesArray, function($m) { 
                            return $m->status == 'approved'; 
                        }));
                        $pendingCount = count(array_filter($minutesArray, function($m) { 
                            return $m->status == 'pending_review'; 
                        }));
                        ?>
                        <span class="badge bg-secondary"><?= $draftCount ?> Draft</span>
                        <span class="badge bg-warning"><?= $pendingCount ?> Pending</span>
                        <span class="badge bg-success"><?= $approvedCount ?> Approved</span>
                    </div>
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Total: <?= count($minutesArray) ?> minutes
                        </small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php
$js = <<<JS
$(document).ready(function(){
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip({
        trigger: 'hover',
        placement: 'top',
        animation: true
    });
    
    // Add hover effect to table rows
    $('.minute-row').hover(
        function() {
            $(this).addClass('table-active');
        },
        function() {
            $(this).removeClass('table-active');
        }
    );
    
    // Confirm delete with custom styling
    $(document).on('click', '.action-icon.fa-trash', function(e) {
        if (!confirm('Are you sure you want to delete this minute? This action cannot be undone.')) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    });
});
JS;

$this->registerJs($js);
?>