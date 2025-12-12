<?php
use yii\helpers\Html;
use yii\helpers\Url;

// Check if meeting exists before accessing its properties
if ($meeting) {
    $this->title = 'Action Items - ' . Html::encode($meeting->title);
    $pageTitle = 'Action Items - ' . Html::encode($meeting->title);
} else {
    $this->title = 'All Action Items';
    $pageTitle = 'All Action Items';
}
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
    
    /* Meeting info box - only show when meeting exists */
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
    
    /* Action items specific styles */
    .action-items-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        min-height: 100vh;
        padding: 20px;
    }
    
    .action-card-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 82, 204, 0.1);
        overflow: hidden;
        border: 1px solid #e1e8f0;
        margin-bottom: 30px;
    }
    
    .action-card-header {
        padding: 20px;
        border-bottom: 1px solid #e1e8f0;
    }
    
    .action-card-body {
        padding: 20px;
    }
    
    .action-item-card {
        background: white;
        border: 1px solid #e1e8f0;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    
    .action-item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border-color: #1a73e8;
    }
    
    .action-item-number {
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
    
    .action-item-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }
    
    .action-item-meta {
        display: flex;
        gap: 15px;
        font-size: 0.85rem;
        color: #666;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #f0f0f0;
    }
    
    .action-item-meta-item {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .action-item-actions {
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
    .badge-primary { background-color: #1a73e8 !important; }
    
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
    
    /* Table view */
    .table-responsive {
        border-radius: 8px;
        border: 1px solid #e1e8f0;
    }
    
    .table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table th {
        background-color: #f8fafc;
        color: #495057;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #dee2e6 !important;
        padding: 12px 15px;
        white-space: nowrap;
    }
    
    .table td {
        padding: 15px;
        vertical-align: middle;
        border-top: 1px solid #eef6fb;
    }
    
    .table tbody tr:hover {
        background-color: rgba(30, 136, 229, 0.03);
    }
    
    .table-row-warning {
        background-color: rgba(255, 193, 7, 0.05) !important;
    }
    
    /* Avatar styling */
    .avatar-circle {
        width: 32px;
        height: 32px;
    }
    
    .avatar-initials {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 600;
        background-color: #e3f2fd;
        color: #1e88e5;
    }
    
    .action-description {
        max-width: 300px;
    }
    
    @media (max-width: 768px) {
        .action-card-body {
            padding: 15px;
        }
        
        .action-item-actions {
            flex-direction: column;
        }
        
        .action-item-actions .btn {
            width: 100%;
        }
        
        .action-item-meta {
            flex-direction: column;
            gap: 5px;
        }
        
        .table-responsive {
            margin: 0 -15px;
            width: calc(100% + 30px);
        }
        
        .table {
            min-width: 800px;
        }
    }
    
   @media print {
    /* Hide sidebar and other elements */
    .sidebar, 
    .navbar, 
    .header, 
    .footer,
    .action-card-header,
    .action-item-actions,
    .btn-group,
    .empty-state .btn,
    .form-actions,
    .export-options,
    .btn {
        display: none !important;
    }
        
        .action-card-header,
        .action-item-actions,
        .btn-group,
        .empty-state .btn {
            display: none !important;
        }
        
        .action-card-container {
            border: none !important;
            box-shadow: none !important;
        }
        
        .action-item-card {
            break-inside: avoid;
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
        
        .table {
            border: 1px solid #dee2e6;
        }
        
        .table th {
            background-color: #f8f9fa !important;
            color: #000 !important;
        }
    }
</style>

<div class="action-items-container">
    <div class="action-card-container">
        <div class="action-card-header">
            <!-- Title with icon -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-tasks"></i>
                </span>
                <?= $pageTitle ?>
            </h4>

            <!-- Decorative double line -->
            <hr class="double-line">

            <!-- Meeting Information - Only show if meeting exists -->
            <?php if ($meeting): ?>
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
                </div>
            <?php endif; ?>

            <!-- Statistics Row -->
            <?php if ($actionItems): ?>
            <div class="row mb-4">
                <?php
                // Predefine all possible status values
                $stats = [
                    'total' => count($actionItems),
                    'pending' => 0,
                    'in_progress' => 0,
                    'completed' => 0,
                    'overdue' => 0
                ];
                
                foreach ($actionItems as $item) {
                    // Ensure the status value exists in the stats array
                    $status = strtolower($item->status);
                    if (isset($stats[$status])) {
                        $stats[$status]++;
                    } else {
                        // If status is not in predefined array, add to pending or other default category
                        $stats['pending']++;
                    }
                    
                    if ($item->due_date && strtotime($item->due_date) < time() && $item->status !== 'completed') {
                        $stats['overdue']++;
                    }
                }
                ?>
                
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['total'] ?></div>
                        <div class="stat-label">Total Items</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['pending'] ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['in_progress'] ?></div>
                        <div class="stat-label">In Progress</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-number"><?= $stats['overdue'] ?></div>
                        <div class="stat-label">Overdue</div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="form-actions">
                <?php if ($meeting): ?>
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
                        '<i class="fa fa-plus"></i> New Action Item',
                        ['create', 'meeting_id' => $meeting->id],
                        ['class' => 'btn btn-submit']
                    ) ?>
                <?php else: ?>
                    <?= Html::a(
                        '<i class="fa fa-arrow-left"></i> Back to Dashboard',
                        ['company/dashboard', 'company_id' => Yii::$app->user->identity->company_id ?? null],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                    
                    <?= Html::a(
                        '<i class="fa fa-calendar"></i> View Meetings',
                        ['meetings/index'],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="action-card-body">
            <?php if ($actionItems): ?>
                <!-- Action Items Table View -->
                <div class="mb-4">
                    <h5 class="form-header">
                        <span class="icon-circle">
                            <i class="fa fa-list-ul"></i>
                        </span>
                        Action Items List (<?= count($actionItems) ?>)
                    </h5>
                    <hr class="double-line">
                    
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th width="40">#</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th>Assigned To</th>
                                    <th>Related Agenda</th>
                                    <th width="120" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($actionItems as $index => $item): ?>
                                    <?php
                                    $isOverdue = $item->due_date && 
                                                strtotime($item->due_date) < time() && 
                                                strtolower($item->status) !== 'completed';
                                    ?>
                                    <tr class="<?= $isOverdue ? 'table-row-warning' : '' ?>">
                                        <td>
                                            <div class="text-center text-muted"><?= $index + 1 ?></div>
                                        </td>
                                        <td>
                                            <div class="action-description">
                                                <div class="font-weight-medium">
                                                    <?= Html::encode(mb_strimwidth($item->description, 0, 80, '...')) ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $status = strtolower($item->status);
                                            $statusConfig = [
                                                'pending' => ['class' => 'warning', 'icon' => 'clock', 'label' => 'Pending'],
                                                'in_progress' => ['class' => 'primary', 'icon' => 'sync-alt', 'label' => 'In Progress'],
                                                'completed' => ['class' => 'success', 'icon' => 'check', 'label' => 'Completed']
                                            ];
                                            $config = $statusConfig[$status] ?? ['class' => 'secondary', 'icon' => 'question', 'label' => ucfirst($status)];
                                            ?>
                                            <span class="badge badge-<?= $config['class'] ?>">
                                                <i class="fas fa-<?= $config['icon'] ?> fa-xs mr-1"></i>
                                                <?= $config['label'] ?>
                                            </span>
                                            <?php if ($isOverdue): ?>
                                                <small class="text-warning d-block mt-1">
                                                    <i class="fas fa-exclamation-circle fa-xs mr-1"></i>
                                                    Overdue
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($item->due_date): ?>
                                                <div class="<?= $isOverdue ? 'text-warning font-weight-bold' : 'text-gray-700' ?>">
                                                    <?= Yii::$app->formatter->asDate($item->due_date, 'medium') ?>
                                                </div>
                                                <?php if ($isOverdue): ?>
                                                    <small class="text-warning">
                                                        <?= floor((time() - strtotime($item->due_date)) / (60 * 60 * 24)) ?> days overdue
                                                    </small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted">Not set</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($item->assigned_to): ?>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle mr-2">
                                                        <div class="avatar-initials">
                                                            <?php 
                                                            $initials = 'U';
                                                            try {
                                                                if ($item->assignedUser) {
                                                                    $name = $item->assignedUser->username;
                                                                    $words = explode(' ', $name);
                                                                    $initials = '';
                                                                    foreach ($words as $word) {
                                                                        if (strlen($initials) < 2) {
                                                                            $initials .= strtoupper(substr($word, 0, 1));
                                                                        }
                                                                    }
                                                                }
                                                            } catch (\Exception $e) {
                                                                // Keep default values
                                                            }
                                                            ?>
                                                            <?= $initials ?>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="text-sm">
                                                            <?php 
                                                            try {
                                                                echo $item->assignedUser ? 
                                                                    Html::encode($item->assignedUser->username) : 
                                                                    'User ' . $item->assigned_to;
                                                            } catch (\Exception $e) {
                                                                echo 'User ' . $item->assigned_to;
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">Unassigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($item->agenda_item_id && $item->agendaItem): ?>
                                                <div class="agenda-link">
                                                    <i class="fas fa-link fa-xs text-primary mr-1"></i>
                                                    <span class="text-sm">
                                                        <?= Html::encode(mb_strimwidth($item->agendaItem->title, 0, 40, '...')) ?>
                                                    </span>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="action-item-actions">
                                                <?= Html::a('<i class="fas fa-eye"></i>', 
                                                    ['view', 'id' => $item->id], 
                                                    [
                                                        'class' => 'btn btn-sm btn-outline-info',
                                                        'title' => 'View details'
                                                    ]
                                                ) ?>
                                                <?= Html::a('<i class="fas fa-edit"></i>', 
                                                    ['update', 'id' => $item->id], 
                                                    [
                                                        'class' => 'btn btn-sm btn-outline-primary',
                                                        'title' => 'Edit item'
                                                    ]
                                                ) ?>
                                                <?= Html::a('<i class="fas fa-trash"></i>', 
                                                    ['delete', 'id' => $item->id], 
                                                    [
                                                        'class' => 'btn btn-sm btn-outline-danger',
                                                        'title' => 'Delete item',
                                                        'data' => [
                                                            'confirm' => 'Are you sure you want to delete this action item?',
                                                            'method' => 'post'
                                                        ]
                                                    ]
                                                ) ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Export Options -->
                <?php if ($meeting): ?>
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
    '#', 
    [
        'class' => 'btn btn-outline-danger btn-sm',
        'onclick' => 'window.print(); return false;'
    ]
) ?>
                            
                         <!--    < ?= Html::a('<i class="fas fa-file-excel mr-2"></i> Excel', 
                                ['export', 'format' => 'excel', 'meeting_id' => $meeting->id], 
                                ['class' => 'btn btn-outline-success btn-sm']
                            ) ?> -->
                            
                            <?= Html::a('<i class="fas fa-print mr-2"></i> Print', '#', 
                                ['class' => 'btn btn-outline-secondary btn-sm', 'onclick' => 'window.print(); return false;']
                            ) ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h5 class="empty-state-title">No Action Items Found</h5>
                    <p class="empty-state-text">
                        <?php if ($meeting): ?>
                            Start tracking meeting outcomes by creating your first action item.
                        <?php else: ?>
                            No action items found for this company.
                        <?php endif; ?>
                    </p>
                    <?php if ($meeting): ?>
                        <?= Html::a('<i class="fas fa-plus mr-2"></i> Create Action Item', 
                            ['create', 'meeting_id' => $meeting->id], 
                            ['class' => 'btn btn-submit']
                        ) ?>
                    <?php else: ?>
                        <?= Html::a('<i class="fas fa-calendar mr-2"></i> View Meetings', 
                            ['meetings/index'], 
                            ['class' => 'btn btn-submit']
                        ) ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// JavaScript for enhanced functionality
$js = <<<JS
$(document).ready(function() {
    // Add click handler to table rows
    $('table tbody tr').click(function(e) {
        // Don't trigger if clicking on buttons or links
        if (!$(e.target).is('a, button, .btn') && !$(e.target).parents('a, button, .btn').length) {
            var viewBtn = $(this).find('a:contains("View")');
            if (viewBtn.length) {
                window.location.href = viewBtn.attr('href');
            }
        }
    }).css('cursor', 'pointer');
    
    // Add hover effect
    $('table tbody tr').hover(
        function() {
            $(this).addClass('table-hover');
        },
        function() {
            $(this).removeClass('table-hover');
        }
    );
    
    // Add hover effect to action item cards
    $('.action-item-card').hover(
        function() {
            $(this).addClass('action-item-hover');
        },
        function() {
            $(this).removeClass('action-item-hover');
        }
    );
    
    // Print styles
    var printCSS = '\
        @media print {\
            .action-card-container {\
                box-shadow: none !important;\
                border: 1px solid #ddd !important;\
            }\
            .btn, .form-actions, .empty-state .btn, .action-item-actions {\
                display: none !important;\
            }\
            .action-item-card {\
                break-inside: avoid;\
                border: 1px solid #ddd !important;\
                box-shadow: none !important;\
            }\
            .table-responsive {\
                border: none !important;\
            }\
            .table th {\
                background-color: #f8f9fa !important;\
                color: #000 !important;\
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