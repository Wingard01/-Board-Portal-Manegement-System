<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var $meeting app\models\Meetings */
/** @var $agendaItems app\models\AgendaItems[] */

$this->title = 'Meeting Agenda - ' . Html::encode($meeting->title);
?>

<!-- Inline CSS for double line and compact inputs -->
<style>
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
    .form-control:not(textarea),
    .form-select { height: 32px !important; padding: 4px 8px !important; font-size: 0.9rem; }
    textarea.form-control { min-height: 100px !important; }
    .form-group.d-flex { gap: 8px; justify-content: flex-start; }
    .form-group.d-flex .btn { width: 140px; text-align: center; }
    ::placeholder { color: #6c757d !important; opacity: 1 !important; }
    ::-webkit-input-placeholder { color: #6c757d !important; }
    :-ms-input-placeholder { color: #6c757d !important; }
    ::-ms-input-placeholder { color: #6c757d !important; }
    
    /* Additional styles */
    .field-hint {
        font-size: 12px;
        color: #6c757d;
        margin-top: 4px;
        font-style: italic;
    }
    
    .form-actions {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #dee2e6;
        display: flex;
        gap: 10px;
    }
    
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
    
    /* Meeting info box */
    .meeting-info {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }
    
    .meeting-info label {
        font-weight: 600;
        color: #495057;
        display: block;
        margin-bottom: 4px;
    }
    
    .meeting-info .value {
        color: #6c757d;
    }
    
    /* Action items checkbox styling */
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    .form-check-input:checked {
        background-color: #1a73e8;
        border-color: #1a73e8;
    }
    
    .form-check-label {
        font-weight: normal;
        cursor: pointer;
    }
    
    .form-check {
        padding-left: 1.5rem;
    }
    
    .form-check-input {
        margin-left: -1.5rem;
        margin-top: 0.3rem;
    }
    
    .alert-info {
        background-color: #e7f3fe;
        border-color: #b8daff;
        color: #004085;
        padding: 0.75rem 1.25rem;
        border-radius: 0.25rem;
        font-size: 0.9rem;
    }
    
    /* Agenda items index specific styles */
    .agenda-items-index {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        min-height: 100vh;
        padding: 20px;
    }
    
    .agenda-card-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 82, 204, 0.1);
        overflow: hidden;
        border: 1px solid #e1e8f0;
        margin-bottom: 30px;
    }
    
    .agenda-card-header {
        padding: 20px;
        border-bottom: 1px solid #e1e8f0;
    }
    
    .agenda-card-body {
        padding: 20px;
    }
    
    .agenda-item-card {
        background: white;
        border: 1px solid #e1e8f0;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    
    .agenda-item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border-color: #1a73e8;
    }
    
    .agenda-item-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        background-color: #e3f2fd;
        color: #1a73e8;
        border-radius: 50%;
        font-weight: 600;
        font-size: 0.9rem;
        margin-right: 10px;
    }
    
    .agenda-item-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }
    
    .agenda-item-meta {
        display: flex;
        gap: 15px;
        font-size: 0.85rem;
        color: #666;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #f0f0f0;
    }
    
    .agenda-item-meta-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .agenda-item-actions {
        margin-top: 15px;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-sm {
        padding: 4px 12px;
        font-size: 0.85rem;
    }
    
    .btn-outline-primary {
        color: #1a73e8;
        border-color: #1a73e8;
    }
    
    .btn-outline-primary:hover {
        background-color: #1a73e8;
        color: white;
    }
    
    .btn-outline-info {
        color: #17a2b8;
        border-color: #17a2b8;
    }
    
    .btn-outline-info:hover {
        background-color: #17a2b8;
        color: white;
    }
    
    .btn-outline-success {
        color: #28a745;
        border-color: #28a745;
    }
    
    .btn-outline-success:hover {
        background-color: #28a745;
        color: white;
    }
    
    .btn-outline-danger {
        color: #dc3545;
        border-color: #dc3545;
    }
    
    .btn-outline-danger:hover {
        background-color: #dc3545;
        color: white;
    }
    
    .badge {
        padding: 4px 8px;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 4px;
    }
    
    .badge-success { background-color: #28a745 !important; }
    .badge-warning { background-color: #ffc107 !important; color: #212529; }
    .badge-danger { background-color: #dc3545 !important; }
    .badge-secondary { background-color: #6c757d !important; }
    .badge-info { background-color: #17a2b8 !important; }
    
    .empty-state {
        text-align: center;
        padding: 50px 20px;
        color: #6c757d;
    }
    
    .empty-state-icon {
        font-size: 3rem;
        color: #adb5bd;
        margin-bottom: 15px;
    }
    
    .empty-state-title {
        font-size: 1.25rem;
        margin-bottom: 10px;
        font-weight: 500;
    }
    
    .empty-state-text {
        font-size: 0.95rem;
        margin-bottom: 20px;
    }
    
    .stat-card {
        background: white;
        border: 1px solid #e1e8f0;
        border-radius: 8px;
        padding: 15px;
        text-align: center;
        margin-bottom: 15px;
    }
    
    .stat-number {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1a73e8;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 0.85rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    @media (max-width: 768px) {
        .agenda-card-body {
            padding: 15px;
        }
        
        .agenda-item-actions {
            flex-direction: column;
        }
        
        .agenda-item-actions .btn {
            width: 100%;
        }
        
        .agenda-item-meta {
            flex-direction: column;
            gap: 5px;
        }
    }
</style>

<div class="agenda-items-index">
    <div class="agenda-card-container">
        <div class="agenda-card-header">
            <!-- Title with icon -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-list-alt"></i>
                </span>
                Meeting Agenda
            </h4>

            <!-- Decorative double line -->
            <hr class="double-line">

            <!-- Meeting Information -->
            <div class="meeting-info mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <label>Meeting Title</label>
                        <div class="value"><?= Html::encode($meeting->title) ?></div>
                    </div>
                    <div class="col-md-6">
                        <label>Meeting Time</label>
                        <div class="value">
                            <?= $meeting->start_time ? Yii::$app->formatter->asDate($meeting->start_time) . ' ' . Yii::$app->formatter->asTime($meeting->start_time, 'short') : 'Not set' ?>
                            <?= $meeting->end_time ? ' - ' . Yii::$app->formatter->asTime($meeting->end_time, 'short') : '' ?>
                        </div>
                    </div>
                </div>
                <?php if ($meeting->location): ?>
                    <div class="row mt-2">
                        <div class="col-12">
                            <label>Location</label>
                            <div class="value"><?= Html::encode($meeting->location) ?></div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if ($meeting->description): ?>
                    <div class="row mt-2">
                        <div class="col-12">
                            <label>Description</label>
                            <div class="value"><?= Html::encode($meeting->description) ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Statistics Row -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= count($agendaItems) ?></div>
                        <div class="stat-label">Total Items</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">
                            <?= count(array_filter($agendaItems, function($item) { return $item->status === 'pending'; })) ?>
                        </div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">
                            <?= count(array_filter($agendaItems, function($item) { return $item->status === 'in_progress'; })) ?>
                        </div>
                        <div class="stat-label">In Progress</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number">
                            <?= count(array_filter($agendaItems, function($item) { return $item->status === 'completed'; })) ?>
                        </div>
                        <div class="stat-label">Completed</div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-actions">
                <?= Html::a(
                    '<i class="fa fa-arrow-left"></i> Back to Meetings',
                    ['meetings/index'],
                    ['class' => 'btn btn-cancel']
                ) ?>
                
                <?= Html::a(
                    '<i class="fa fa-eye"></i> View Meeting',
                    ['meetings/view', 'id' => $meeting->id],
                    ['class' => 'btn btn-cancel']
                ) ?>
                
                <?= Html::a(
                    '<i class="fa fa-plus"></i> Add Agenda Item',
                    ['create', 'meeting_id' => $meeting->id],
                    ['class' => 'btn btn-submit']
                ) ?>
            </div>
        </div>

        <div class="agenda-card-body">
            <?php if ($agendaItems): ?>
                <!-- Agenda Items List -->
                <div class="mb-4">
                    <h5 class="form-header">
                        <span class="icon-circle">
                            <i class="fa fa-tasks"></i>
                        </span>
                        Agenda Items (<?= count($agendaItems) ?>)
                    </h5>
                    <hr class="double-line">
                    
                    <?php foreach ($agendaItems as $index => $item): ?>
                        <div class="agenda-item-card">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center">
                                    <span class="agenda-item-number"><?= $index + 1 ?></span>
                                    <div>
                                        <div class="agenda-item-title">
                                            <?= Html::encode($item->title) ?>
                                        </div>
                                        <div>
                                            <?php
                                            $priorityColors = [
                                                1 => 'success',
                                                2 => 'warning',
                                                3 => 'danger'
                                            ];
                                            $priorityLabels = [
                                                1 => 'Low',
                                                2 => 'Medium',
                                                3 => 'High'
                                            ];
                                            ?>
                                            <span class="badge badge-<?= $priorityColors[$item->priority] ?? 'secondary' ?> mr-2">
                                                <?= $priorityLabels[$item->priority] ?? 'Not set' ?> Priority
                                            </span>
                                            <?php
                                            $statusColors = [
                                                'pending' => 'secondary',
                                                'in_progress' => 'info',
                                                'completed' => 'success',
                                                'deferred' => 'warning',
                                                'cancelled' => 'danger'
                                            ];
                                            ?>
                                            <span class="badge badge-<?= $statusColors[$item->status] ?? 'secondary' ?>">
                                                <?= ucfirst($item->status) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if ($item->description): ?>
                                <div class="mb-3">
                                    <p class="mb-0" style="font-size: 0.9rem; color: #555; line-height: 1.5;">
                                        <?= nl2br(Html::encode(mb_strimwidth($item->description, 0, 200, '...'))) ?>
                                    </p>
                                </div>
                            <?php endif; ?>
                            
                            <div class="agenda-item-meta">
                                <div class="agenda-item-meta-item">
                                    <i class="fas fa-user text-muted"></i>
                                    <span>
                                        <?php 
                                        try {
                                            echo $item->createdBy ? 
                                                Html::encode($item->createdBy->username) : 
                                                'Not assigned';
                                        } catch (\Exception $e) {
                                            echo 'Not assigned';
                                        }
                                        ?>
                                    </span>
                                </div>
                                
                                <div class="agenda-item-meta-item">
                                    <i class="fas fa-calendar text-muted"></i>
                                    <span>
                                        <?= $item->created_at ? Yii::$app->formatter->asDate($item->created_at) : 'N/A' ?>
                                    </span>
                                </div>
                                
                                <?php if ($item->presenter): ?>
                                    <div class="agenda-item-meta-item">
                                        <i class="fas fa-user-tie text-muted"></i>
                                        <span><?= Html::encode($item->presenter) ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($item->estimated_duration): ?>
                                    <div class="agenda-item-meta-item">
                                        <i class="fas fa-clock text-muted"></i>
                                        <span><?= $item->estimated_duration ?> minutes</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="agenda-item-actions">
                                <?= Html::a('<i class="fas fa-eye mr-1"></i> View', 
                                    ['view', 'id' => $item->id], 
                                    ['class' => 'btn btn-outline-info btn-sm']
                                ) ?>
                                
                                <?= Html::a('<i class="fas fa-edit mr-1"></i> Edit', 
                                    ['update', 'id' => $item->id], 
                                    ['class' => 'btn btn-outline-primary btn-sm']
                                ) ?>
                                
                                <?= Html::a('<i class="fas fa-tasks mr-1"></i> Actions', 
                                    ['action-items/index', 'meeting_id' => $meeting->id, 'agenda_item_id' => $item->id], 
                                    ['class' => 'btn btn-outline-success btn-sm']
                                ) ?>
                                
                                <?= Html::a('<i class="fas fa-file-alt mr-1"></i> Resolutions', 
                                    ['resolutions/index', 'agenda_item_id' => $item->id], 
                                    ['class' => 'btn btn-outline-warning btn-sm']
                                ) ?>
                                
                                <?= Html::a('<i class="fas fa-trash mr-1"></i>', 
                                    ['delete', 'id' => $item->id], 
                                    [
                                        'class' => 'btn btn-outline-danger btn-sm',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this agenda item?',
                                            'method' => 'post'
                                        ]
                                    ]
                                ) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Export Options -->
                <div class="mt-4">
                    <h5 class="form-header">
                        <span class="icon-circle">
                            <i class="fa fa-download"></i>
                        </span>
                        Export Options
                    </h5>
                    <hr class="double-line">
                    
                    <div class="d-flex flex-wrap gap-2">
                        <?= Html::a('<i class="fas fa-file-pdf mr-2"></i> PDF', 
                            ['export', 'format' => 'pdf', 'meeting_id' => $meeting->id], 
                            ['class' => 'btn btn-outline-danger btn-sm', 'target' => '_blank']
                        ) ?>
                        
                        <?= Html::a('<i class="fas fa-file-excel mr-2"></i> Excel', 
                            ['export', 'format' => 'excel', 'meeting_id' => $meeting->id], 
                            ['class' => 'btn btn-outline-success btn-sm']
                        ) ?>
                        
                        <?= Html::a('<i class="fas fa-print mr-2"></i> Print', '#', 
                            ['class' => 'btn btn-outline-secondary btn-sm', 'onclick' => 'window.print(); return false;']
                        ) ?>
                    </div>
                </div>

            <?php else: ?>
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-list-alt"></i>
                    </div>
                    <h5 class="empty-state-title">No Agenda Items Found</h5>
                    <p class="empty-state-text">Get started by creating your first agenda item for this meeting.</p>
                    <?= Html::a('<i class="fas fa-plus mr-2"></i> Create First Agenda Item', 
                        ['create', 'meeting_id' => $meeting->id], 
                        ['class' => 'btn btn-submit']
                    ) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// JavaScript for enhanced functionality
$js = <<<JS
$(document).ready(function() {
    // Add click handler to agenda item cards
    $('.agenda-item-card').click(function(e) {
        // Don't trigger if clicking on buttons or links
        if (!$(e.target).is('a, button, .btn') && !$(e.target).parents('a, button, .btn').length) {
            var viewBtn = $(this).find('a:contains("View")');
            if (viewBtn.length) {
                window.location.href = viewBtn.attr('href');
            }
        }
    }).css('cursor', 'pointer');
    
    // Add hover effect
    $('.agenda-item-card').hover(
        function() {
            $(this).addClass('agenda-item-hover');
        },
        function() {
            $(this).removeClass('agenda-item-hover');
        }
    );
    
    // Print styles
    var printCSS = '\
        @media print {\
            .agenda-card-container {\
                box-shadow: none !important;\
                border: 1px solid #ddd !important;\
            }\
            .btn, .form-actions, .empty-state .btn {\
                display: none !important;\
            }\
            .agenda-item-actions {\
                display: none !important;\
            }\
            .agenda-item-card {\
                break-inside: avoid;\
                border: 1px solid #ddd !important;\
                box-shadow: none !important;\
            }\
        }\
    ';
    
    $('<style>').text(printCSS).appendTo('head');
});
JS;

$this->registerJs($js);
?>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">