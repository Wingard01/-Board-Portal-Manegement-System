<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $meeting app\models\Meetings|null */

$this->title = 'Resolutions';
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['meetings/index']];
if ($meeting) {
    $this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['meetings/view', 'id' => $meeting->id]];
}
$this->params['breadcrumbs'][] = $this->title;

// Define priority labels
$priorityLabels = [
    1 => '<span class="badge bg-primary">Normal</span>',
    2 => '<span class="badge bg-danger">Urgent</span>',
];

// Define status badges
$statusBadges = [
    'proposed' => '<span class="status-badge status-pending">Proposed</span>',
    'approved' => '<span class="status-badge status-completed">Approved</span>',
    'rejected' => '<span class="status-badge status-cancelled">Rejected</span>',
];
?>

<style>
    /* Unified design styles */
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
        position: relative;
    }
    .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }

    /* Make all form labels bold */
    label {
        font-weight: 700;
        color: #4b4a4aff;
    }
    
    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10,12,14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-header i { font-size: 1.1rem; color: rgb(10,12,14); }
    .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }
    .icon-circle i { font-size: 10px; color: #000; }
    
    /* Button styles */
    .btn-submit {
        background-color: #1a73e8;
        border-color: #1a73e8;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-submit:hover {
        background-color: #0d62d9;
        border-color: #0d62d9;
        color: white;
    }
    
    .btn-cancel {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #495057;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-cancel:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #495057;
        text-decoration: none;
    }
    
    .btn-outline-danger {
        border-color: #dc3545;
        color: #dc3545;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-outline-danger:hover {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
    
    /* Alert styling */
    .alert-info {
        background-color: #e7f1ff;
        border-color: #c2d9ff;
        color: #0a53be;
        padding: 12px 15px;
    }
    
    /* Badge styling */
    .badge {
        font-size: 0.85em;
        padding: 4px 8px;
        border-radius: 4px;
    }
    
    .badge.bg-primary {
        background-color: #1a73e8 !important;
    }
    
    .badge.bg-danger {
        background-color: #dc3545 !important;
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
    
    /* Table styling */
    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
        vertical-align: middle !important;
        border-bottom: 2px solid #dee2e6;
        padding: 12px 8px !important;
    }
    
    .table td {
        padding: 12px 8px !important;
        vertical-align: middle;
        border-top: 1px solid #dee2e6;
    }
    
    .table-hover tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f5f9ff;
        transform: translateY(-1px);
    }
    
    /* Action buttons */
    .action-buttons .btn {
        padding: 4px 8px;
        font-size: 0.85rem;
    }
    
    /* Empty state */
    .empty-state {
        padding: 3rem 0;
        text-align: center;
    }
    
    .empty-state i {
        color: #dee2e6;
    }
    
    /* Section header */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #dee2e6;
    }
    
    .section-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1a73e8;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .section-title i {
        color: #1a73e8;
    }
    
    /* Meeting info */
    .meeting-info {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 15px;
    }
    
    .meeting-info-label {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 4px;
    }
    
    .meeting-info-value {
        font-size: 1rem;
        font-weight: 600;
        color: #343a40;
    }
    
    /* Grid View enhancements */
    .table-responsive {
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }
    
    .table > :not(caption) > * > * {
        padding: 12px 8px;
    }
    
    /* Action column */
    .action-column {
        white-space: nowrap;
        width: 150px;
    }
    
    /* Empty cell styling */
    .empty-cell {
        color: #6c757d;
        font-style: italic;
    }
    
    /* Resolution text truncation */
    .resolution-text {
        max-width: 300px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .table-responsive {
            margin: 0 -15px;
            width: calc(100% + 30px);
        }
        
        .action-column {
            width: 120px;
        }
        
        .resolution-text {
            max-width: 200px;
        }
    }
</style>

<div class="resolutions-index">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Header with icon -->
                <div class="section-header">
                    <div class="section-title">
                        <i class="fa fa-file-contract"></i>
                        <?= Html::encode($this->title) ?>
                    </div>
                    <div class="d-flex gap-2">
                        <?php if ($meeting): ?>
                            <?= Html::a('<i class="fa fa-plus-circle"></i> New Resolution', 
                                ['create', 'meeting_id' => $meeting->id], 
                                ['class' => 'btn btn-submit btn-sm']
                            ) ?>
                        <?php else: ?>
                            <?= Html::a('<i class="fa fa-plus-circle"></i> New Resolution', 
                                ['create'], 
                                ['class' => 'btn btn-submit btn-sm']
                            ) ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Meeting Information -->
                <?php if ($meeting): ?>
                    <div class="alert alert-info mb-3">
                        <i class="fa fa-calendar-alt"></i> 
                        Meeting: <strong><?= Html::encode($meeting->title) ?></strong> | 
                        <i class="fa fa-building"></i> 
                        Company: <strong><?= $meeting->company->name ?? 'Unknown Company' ?></strong>
                    </div>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between mb-3">
                    <div>
                        <?= Html::a('<i class="fa fa-arrow-left"></i> Back', 
                            $meeting ? ['meetings/view', 'id' => $meeting->id] : ['meetings/index'], 
                            ['class' => 'btn btn-cancel']
                        ) ?>
                    </div>
                    <div class="d-flex gap-2">
                        <?php if ($meeting): ?>
                            <?= Html::a('<i class="fa fa-eye"></i> View Meeting', 
                                ['meetings/view', 'id' => $meeting->id], 
                                ['class' => 'btn btn-cancel']
                            ) ?>
                        <?php endif; ?>
                    </div>
                </div>

                <?php Pjax::begin(['id' => 'resolutions-pjax']); ?>
                
                <?php if ($dataProvider->getTotalCount() > 0): ?>
                    <div class="table-responsive">
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'tableOptions' => [
                                'class' => 'table table-hover',
                            ],
                            'layout' => "{items}\n<div class=\"d-flex justify-content-between align-items-center mt-3\"><div class=\"summary\">{summary}</div>{pager}</div>",
                            'summaryOptions' => ['class' => 'summary text-muted'],
                            'pager' => [
                                'options' => ['class' => 'pagination'],
                                'linkContainerOptions' => ['class' => 'page-item'],
                                'linkOptions' => ['class' => 'page-link'],
                                'disabledListItemSubTagOptions' => ['class' => 'page-link'],
                            ],
                            'columns' => [
                                [
                                    'class' => 'yii\grid\SerialColumn',
                                    'header' => '#',
                                    'contentOptions' => ['style' => 'width: 50px; text-align: center;'],
                                ],
                                
                                [
                                    'attribute' => 'agenda_item_id',
                                    'label' => 'Agenda Item',
                                    'value' => function($model) {
                                        return $model->agendaItem 
                                            ? Html::encode($model->agendaItem->title)
                                            : '<span class="empty-cell">N/A</span>';
                                    },
                                    'format' => 'raw',
                                    'contentOptions' => ['style' => 'max-width: 200px;'],
                                ],
                                
                                [
                                    'attribute' => 'resolution_text',
                                    'label' => 'Resolution Text',
                                    'value' => function($model) {
                                        return \yii\helpers\StringHelper::truncate(Html::encode($model->resolution_text), 100);
                                    },
                                    'contentOptions' => ['class' => 'resolution-text'],
                                ],
                                
                                [
                                    'attribute' => 'resolution_date',
                                    'label' => 'Date',
                                    'format' => ['date', 'php:Y-m-d'],
                                    'contentOptions' => ['style' => 'width: 100px;'],
                                ],
                                
                                [
                                    'attribute' => 'status',
                                    'label' => 'Status',
                                    'value' => function($model) use ($statusBadges) {
                                        return $statusBadges[$model->status] ?? $model->status;
                                    },
                                    'format' => 'raw',
                                    'contentOptions' => ['style' => 'width: 100px; text-align: center;'],
                                ],
                                
                                [
                                    'attribute' => 'priority',
                                    'label' => 'Priority',
                                    'value' => function($model) use ($priorityLabels) {
                                        return $priorityLabels[$model->priority] ?? $model->priority;
                                    },
                                    'format' => 'raw',
                                    'contentOptions' => ['style' => 'width: 100px; text-align: center;'],
                                ],
                                
                                [
                                    'attribute' => 'approved_by',
                                    'label' => 'Approved By',
                                    'value' => function($model) {
                                        return $model->approvedBy 
                                            ? Html::encode($model->approvedBy->username)
                                            : '<span class="empty-cell">Not Approved</span>';
                                    },
                                    'format' => 'raw',
                                    'contentOptions' => ['style' => 'max-width: 150px;'],
                                ],
                                
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'contentOptions' => [
                                        'class' => 'text-center action-column'
                                    ],
                                    'header' => 'Actions',
                                    'template' => '{view} {update} {delete}',
                                    'buttons' => [
                                        'view' => function($url, $model) {
                                            return Html::a('<i class="fa fa-eye"></i>', $url, [
                                                'class' => 'btn btn-sm btn-outline-primary',
                                                'title' => 'View Details',
                                                'data-bs-toggle' => 'tooltip'
                                            ]);
                                        },
                                        'update' => function($url, $model) {
                                            return Html::a('<i class="fa fa-edit"></i>', $url, [
                                                'class' => 'btn btn-sm btn-outline-warning',
                                                'title' => 'Edit',
                                                'data-bs-toggle' => 'tooltip'
                                            ]);
                                        },
                                        'delete' => function($url, $model) {
                                            return Html::a('<i class="fa fa-trash"></i>', $url, [
                                                'class' => 'btn btn-sm btn-outline-danger',
                                                'title' => 'Delete',
                                                'data-bs-toggle' => 'tooltip',
                                                'data' => [
                                                    'confirm' => 'Are you sure you want to delete this resolution?',
                                                    'method' => 'post',
                                                ],
                                            ]);
                                        },
                                    ],
                                ],
                            ],
                        ]); ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa fa-file-contract fa-3x mb-3"></i>
                        <h5 class="text-muted">No Resolutions Found</h5>
                        <p class="text-muted mb-3">
                            <?php if ($meeting): ?>
                                No resolutions have been created for this meeting yet.
                            <?php else: ?>
                                No resolutions found.
                            <?php endif; ?>
                        </p>
                        <?php if ($meeting): ?>
                            <?= Html::a('<i class="fa fa-plus me-2"></i> Create First Resolution', 
                                ['create', 'meeting_id' => $meeting->id], 
                                ['class' => 'btn btn-submit']
                            ) ?>
                        <?php else: ?>
                            <?= Html::a('<i class="fa fa-plus me-2"></i> Create New Resolution', 
                                ['create'], 
                                ['class' => 'btn btn-submit']
                            ) ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                
                <?php Pjax::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
$(document).ready(function() {
    // Initialize tooltips
    $('[title]').tooltip({
        trigger: 'hover'
    });
    
    // Add hover effect to table rows
    $('table tbody tr').hover(
        function() {
            $(this).css('box-shadow', '0 2px 4px rgba(0,0,0,0.1)');
        },
        function() {
            $(this).css('box-shadow', 'none');
        }
    );
    
    // Confirm before deleting
    $('.btn-outline-danger').on('click', function(e) {
        var confirmMessage = $(this).data('confirm');
        if (confirmMessage) {
            if (!confirm(confirmMessage)) {
                e.preventDefault();
                return false;
            }
        }
        return true;
    });
    
    // Pjax reload handling
    $(document).on('pjax:success', function() {
        // Re-initialize tooltips after pjax reload
        $('[title]').tooltip({
            trigger: 'hover'
        });
    });
});
JS
);
?>