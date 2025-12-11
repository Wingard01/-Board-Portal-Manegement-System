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
.minutes-card {
    font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}

/* Header Section - Fixed Alignment */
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

/* Button Container - Fixed to be on the same line */
.minutes-header .button-container {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-shrink: 0; /* Prevent buttons from shrinking */
}

/* Button Styles - Consistent and aligned */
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
    white-space: nowrap; /* Prevent text wrapping */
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

/* Card and Table Styles - Keep existing */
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

/* Status badges - more professional */
.badge.bg-secondary { 
    background: linear-gradient(135deg, #6c757d, #868e96) !important;
    border: none;
    font-weight: 500;
    padding: 0.25rem 0.75rem;
    font-size: 0.75rem;
    border-radius: 20px;
}

.badge.bg-success { 
    background: linear-gradient(135deg, #28a745, #34ce57) !important;
    border: none;
    font-weight: 500;
    padding: 0.25rem 0.75rem;
    font-size: 0.75rem;
    border-radius: 20px;
}

.badge.bg-warning { 
    background: linear-gradient(135deg, #ffc107, #ffd54f) !important;
    border: none;
    color: #212529 !important;
    font-weight: 500;
    padding: 0.25rem 0.75rem;
    font-size: 0.75rem;
    border-radius: 20px;
}

.badge.bg-danger { 
    background: linear-gradient(135deg, #dc3545, #e74c3c) !important;
    border: none;
    font-weight: 500;
    padding: 0.25rem 0.75rem;
    font-size: 0.75rem;
    border-radius: 20px;
}

/* Action buttons styling - more professional */
.action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
    align-items: center;
    flex-wrap: nowrap;
}

.action-btn {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.2s ease;
    font-size: 14px;
    border: 1px solid transparent;
    position: relative;
    overflow: hidden;
}

.action-btn::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.action-btn:hover::after {
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    border-radius: 8px;
}

.action-btn.view {
    background: linear-gradient(135deg, #e8f4ff, #d4e9ff);
    color: #1a73e8;
    border-color: #c2dcff;
}

.action-btn.view:hover {
    background: linear-gradient(135deg, #1a73e8, #2b8aff);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(26, 115, 232, 0.2);
}

.action-btn.edit {
    background: linear-gradient(135deg, #fff8e1, #fff3cd);
    color: #ffc107;
    border-color: #ffe082;
}

.action-btn.edit:hover {
    background: linear-gradient(135deg, #ffc107, #ffd54f);
    color: #212529;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(255, 193, 7, 0.2);
}

.action-btn.delete {
    background: linear-gradient(135deg, #fde8e8, #fbd5d5);
    color: #dc3545;
    border-color: #f5c6cb;
}

.action-btn.delete:hover {
    background: linear-gradient(135deg, #dc3545, #e74c3c);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(220, 53, 69, 0.2);
}

.action-btn.print {
    background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
    color: #17a2b8;
    border-color: #80deea;
}

.action-btn.print:hover {
    background: linear-gradient(135deg, #17a2b8, #2bc4dc);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(23, 162, 184, 0.2);
}

/* Content cell styling - more professional */
.content-cell {
    max-width: 300px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    cursor: pointer;
    position: relative;
}

.content-cell:hover {
    overflow: visible;
    white-space: normal;
    z-index: 1000;
    background: white;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    padding: 1rem;
    border-radius: 8px;
    border: 1px solid #e3e8f0;
    transform: scale(1.02);
    transition: all 0.3s ease;
    position: absolute;
    min-width: 300px;
    max-width: 500px;
}

/* File attachment indicator - more professional */
.file-attachment {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.8rem;
    color: #6c757d;
    margin-top: 6px;
    padding: 0.25rem 0.5rem;
    background: rgba(23, 162, 184, 0.1);
    border-radius: 4px;
    border: 1px solid rgba(23, 162, 184, 0.2);
}

.file-attachment i {
    font-size: 0.75rem;
    color: #17a2b8;
}

/* Summary footer - more professional */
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

/* Info alert - more professional */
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

/* Column header icons */
.minutes-card .table thead th i {
    color: #17a2b8;
    margin-right: 6px;
}

/* Row number styling */
.minutes-card .table tbody td:first-child {
    font-weight: 600;
    color: #2c3e50;
    text-align: center;
}

/* Responsive design - more polished */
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
    
    .action-buttons {
        gap: 6px;
        flex-wrap: wrap;
    }
    
    .action-btn {
        width: 32px;
        height: 32px;
        font-size: 13px;
    }
    
    .minutes-card .table thead th,
    .minutes-card .table tbody td {
        padding: 0.75rem 0.5rem;
        font-size: 0.85rem;
    }
    
    .content-cell:hover {
        position: relative;
        min-width: 200px;
        max-width: 300px;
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
                ['minutes/create', 'meeting_id'=>$meeting->id], 
                ['class'=>'btn btn-primary btn-sm']) ?>
            
            <?= Html::a('<i class="fa fa-file-pdf"></i>&nbsp;Generate PDF', 
                ['minutes/generate-pdf', 'meeting_id'=>$meeting->id], 
                ['class'=>'btn btn-info btn-sm','target'=>'_blank']) ?>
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
                'tableOptions' => ['class'=>'table table-striped table-hover mb-0'],
                'columns' => [
                    [
                        'attribute' => 'id',
                        'header' => '#',
                        'contentOptions' => ['style' => 'width: 50px; text-align: center; font-weight: 600; color: #1a73e8;'],
                        'value' => function($model, $key, $index) {
                            return $index + 1;
                        },
                    ],
                    [
                        'attribute' => 'content',
                        'header' => '<i class="fas fa-align-left"></i> Content',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'content-cell'],
                        'value' => function($model) {
                            $content = Html::encode($model->content ?: '-');
                            $attachment = '';
                            
                            if ($model->file_path) {
                                $fileName = basename($model->file_path);
                                $attachment = '<div class="file-attachment">
                                    <i class="fas fa-paperclip"></i>
                                    ' . Html::encode($fileName) . '
                                </div>';
                            }
                            
                            return '<div>' . $content . '</div>' . $attachment;
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'header' => '<i class="fas fa-info-circle"></i> Status',
                        'format' => 'raw',
                        'contentOptions' => ['style' => 'width: 120px;'],
                        'value' => function($model){
                            $statusClass = '';
                            switch($model->status) {
                                case 'draft': $statusClass = 'bg-secondary'; break;
                                case 'pending_review': $statusClass = 'bg-warning'; break;
                                case 'approved': $statusClass = 'bg-success'; break;
                                case 'rejected': $statusClass = 'bg-danger'; break;
                                default: $statusClass = 'bg-secondary';
                            }
                            return '<span class="badge ' . $statusClass . '">' . 
                                   Html::encode(ucfirst($model->status ?: 'Unknown')) . 
                                   '</span>';
                        },
                    ],
                    [
                        'attribute' => 'createdBy.username',
                        'header' => '<i class="fas fa-user"></i> Created By',
                        'value' => function($model) {
                            return $model->createdBy->username ?? '-';
                        },
                        'contentOptions' => ['style' => 'width: 120px;'],
                    ],
                    [
                        'attribute' => 'approvedBy.username',
                        'header' => '<i class="fas fa-user-check"></i> Approved By',
                        'value' => function($model) {
                            return $model->approvedBy->username ?? '-';
                        },
                        'contentOptions' => ['style' => 'width: 120px;'],
                    ],
                    [
                        'attribute' => 'created_at',
                        'header' => '<i class="fas fa-calendar"></i> Created',
                        'value' => function($model) {
                            return Yii::$app->formatter->asDate($model->created_at, 'short');
                        },
                        'contentOptions' => ['style' => 'width: 100px;'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {edit} {print} {delete}',
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('<i class="fas fa-eye"></i>', 
                                    ['minutes/view', 'id' => $model->id], 
                                    [
                                        'class' => 'action-btn view',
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
                                        'class' => 'action-btn edit',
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
                                        'class' => 'action-btn print',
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
                                        'class' => 'action-btn delete',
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
                        'header' => '<i class="fas fa-cog"></i> Actions',
                        'headerOptions' => ['style' => 'width: 160px; text-align: center;'],
                        'contentOptions' => ['style' => 'text-align: center;'],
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
                        $draftCount = count(array_filter($minutesArray, fn($m) => $m->status == 'draft'));
                        $approvedCount = count(array_filter($minutesArray, fn($m) => $m->status == 'approved'));
                        $pendingCount = count(array_filter($minutesArray, fn($m) => $m->status == 'pending_review'));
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
            $(this).css('background-color', '#f8f9fa');
            $(this).find('.action-btn').css('opacity', '1');
        },
        function() {
            $(this).css('background-color', '');
            $(this).find('.action-btn').css('opacity', '0.9');
        }
    );
    
    // Quick view functionality
    $('.action-btn.view').click(function(e) {
        // You can add quick view modal functionality here
        // For now, it just navigates to the view page
    });
    
    // Confirm delete with custom styling
    $('.action-btn.delete').click(function(e) {
        if (!confirm('Are you sure you want to delete this minute? This action cannot be undone.')) {
            e.preventDefault();
            e.stopPropagation();
        }
    });
    
    // Ripple effect for buttons
    $('.action-btn').on('click', function(e) {
        const btn = $(this);
        const x = e.pageX - btn.offset().left;
        const y = e.pageY - btn.offset().top;
        
        btn.find('.ripple').remove();
        
        const ripple = $('<span class="ripple"></span>');
        ripple.css({
            position: 'absolute',
            background: 'rgba(255, 255, 255, 0.4)',
            borderRadius: '50%',
            transform: 'scale(0)',
            animation: 'ripple 0.6s linear',
            width: '100px',
            height: '100px',
            top: y - 50,
            left: x - 50
        });
        
        btn.append(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });
});

// Add ripple animation
const rippleStyle = document.createElement('style');
rippleStyle.textContent = \`
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
\`;
document.head.appendChild(rippleStyle);
JS;

$this->registerJs($js);
?>