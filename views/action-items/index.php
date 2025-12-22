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
    /* Base container styling */
    .action-items-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        min-height: calc(100vh - 56px);
        padding: 20px;
        margin-top: 0;
        width: 100%;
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
        background: #fff;
    }
    
    .action-card-body {
        padding: 20px;
    }
    
    /* Header styling - consistent with participant file */
    .form-header {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .form-header i {
        font-size: 1.2rem;
        color: #3498db;
    }
    
    .icon-circle {
        background-color: #3498db;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        color: white;
    }
    
    .icon-circle i {
        font-size: 18px;
        color: white;
    }
    
    .double-line {
        border: 0;
        border-top: 3px solid #3498db;
        height: 3px;
        margin: 15px 0 25px;
        position: relative;
    }
    
    .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 1px solid #bdc3c7;
        position: absolute;
        top: 5px;
        left: 0;
    }

    /* Form controls */
    label {
        font-weight: 700;
        color: #2c3e50;
        font-size: 0.9rem;
    }
    
    .form-control:not(textarea),
    .form-select {
        height: 40px !important;
        padding: 8px 12px !important;
        font-size: 0.95rem;
        border: 1px solid #ddd;
        border-radius: 6px;
    }
    
    textarea.form-control {
        min-height: 120px !important;
        resize: vertical;
    }

    /* Statistics cards - improved alignment */
    .stats-container {
        background: #f8fafc;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 25px;
        border: 1px solid #e2e8f0;
    }
    
    .stat-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 15px;
        text-align: center;
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: #3498db;
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: #3498db;
        margin-bottom: 5px;
        line-height: 1;
    }
    
    .stat-label {
        font-size: 0.85rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }
    
    /* Meeting info box */
    .meeting-info {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
        font-size: 0.95rem;
    }
    
    .meeting-info label {
        font-weight: 600;
        color: #495057;
        display: block;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    
    .meeting-info .value {
        color: #2c3e50;
        font-weight: 500;
    }

    /* Buttons - consistent with participant file */
    .form-actions {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e1e8f0;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .btn {
        padding: 10px 24px;
        font-size: 0.95rem;
        font-weight: 600;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        color: white;
        border: none;
    }
    
    .btn-submit:hover {
        background: linear-gradient(135deg, #2980b9 0%, #1c6ea4 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        text-decoration: none;
    }
    
    .btn-cancel {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #495057;
    }
    
    .btn-cancel:hover {
        background: #e9ecef;
        border-color: #ced4da;
        color: #495057;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
    
    /* Table styling - consistent with participant file */
    .table-header {
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .table-responsive {
        border-radius: 8px;
        border: 1px solid #e1e8f0;
        overflow: hidden;
    }
    
    .table {
        margin-bottom: 0;
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table th {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        color: #2c3e50;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #3498db !important;
        padding: 15px;
        white-space: nowrap;
        vertical-align: middle;
    }
    
    .table td {
        padding: 15px;
        vertical-align: middle;
        border-top: 1px solid #eef6fb;
        color: #34495e;
        font-size: 0.95rem;
    }
    
    .table tbody tr {
        transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: rgba(52, 152, 219, 0.05);
        transform: translateX(2px);
    }
    
    .table-row-warning {
        background-color: rgba(255, 193, 7, 0.08) !important;
        border-left: 3px solid #ffc107;
    }
    
    /* Badges */
    .badge {
        padding: 6px 12px;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .badge-success { background-color: #28a745 !important; color: white; }
    .badge-warning { background-color: #ffc107 !important; color: #212529; }
    .badge-danger { background-color: #dc3545 !important; color: white; }
    .badge-secondary { background-color: #6c757d !important; color: white; }
    .badge-info { background-color: #17a2b8 !important; color: white; }
    .badge-primary { background-color: #3498db !important; color: white; }
    
    /* Avatar styling */
    .avatar-circle {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
    }
    
    .avatar-initials {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        font-weight: 700;
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        color: white;
    }
    
    /* Action buttons in table */
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
    }
    
    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-width: 40px;
    }
    
    .btn-outline-primary {
        color: #3498db;
        border: 1px solid #3498db;
        background: transparent;
    }
    
    .btn-outline-primary:hover {
        background: #3498db;
        color: white;
        text-decoration: none;
    }
    
    .btn-outline-info {
        color: #17a2b8;
        border: 1px solid #17a2b8;
        background: transparent;
    }
    
    .btn-outline-info:hover {
        background: #17a2b8;
        color: white;
        text-decoration: none;
    }
    
    .btn-outline-danger {
        color: #dc3545;
        border: 1px solid #dc3545;
        background: transparent;
    }
    
    .btn-outline-danger:hover {
        background: #dc3545;
        color: white;
        text-decoration: none;
    }
    
    /* Export options */
    .export-options {
        background: #f8fafc;
        border-radius: 8px;
        padding: 20px;
        margin-top: 30px;
        border: 1px solid #e2e8f0;
    }
    
    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #7f8c8d;
        background: #f8fafc;
        border-radius: 10px;
        margin: 20px 0;
    }
    
    .empty-state-icon {
        font-size: 4rem;
        color: #bdc3c7;
        margin-bottom: 20px;
        opacity: 0.7;
    }
    
    .empty-state-title {
        font-size: 1.5rem;
        margin-bottom: 15px;
        font-weight: 600;
        color: #2c3e50;
    }
    
    .empty-state-text {
        font-size: 1rem;
        margin-bottom: 25px;
        color: #7f8c8d;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    }
    
    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .action-items-container {
            padding: 15px;
            min-height: calc(100vh - 56px);
        }
        
        .action-card-header,
        .action-card-body {
            padding: 15px;
        }
        
        .form-header {
            font-size: 1.1rem;
        }
        
        .icon-circle {
            width: 32px;
            height: 32px;
        }
        
        .icon-circle i {
            font-size: 16px;
        }
        
        .table-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .form-actions .btn {
            width: 100%;
            justify-content: center;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 5px;
        }
        
        .action-buttons .btn-sm {
            width: 100%;
            justify-content: center;
        }
        
        .stats-container .row > div {
            margin-bottom: 15px;
        }
        
        .table-responsive {
            margin: 0 -15px;
            width: calc(100% + 30px);
            border-left: none;
            border-right: none;
            border-radius: 0;
        }
    }
    
    @media (max-width: 576px) {
        .action-items-container {
            padding: 10px;
        }
        
        .meeting-info {
            padding: 15px;
        }
        
        .stat-number {
            font-size: 1.8rem;
        }
        
        .table th,
        .table td {
            padding: 10px 8px;
        }
    }
    
    /* Print styles */
    @media print {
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
        
        .action-card-container {
            border: none !important;
            box-shadow: none !important;
        }
        
        .table {
            border: 1px solid #dee2e6;
        }
        
        .table th {
            background-color: #f8f9fa !important;
            color: #000 !important;
        }
        
        .action-items-container {
            background: white !important;
            padding: 0 !important;
        }
    }
</style>

<div class="action-items-container">
    <div class="action-card-container">
        <!-- Header Section -->
        <div class="action-card-header">
            <!-- Title with icon -->
            <div class="mb-3">
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-tasks"></i>
                    </span>
                    <?= $pageTitle ?>
                </h4>
            </div>

            <!-- Decorative double line -->
            <hr class="double-line">

            <!-- Meeting Information - Only show if meeting exists -->
            <?php if ($meeting): ?>
                <div class="meeting-info mb-4">
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label><i class="fas fa-heading me-2"></i>Meeting Title</label>
                            <div class="value"><?= Html::encode($meeting->title) ?></div>
                        </div>
                        <div class="col-md-6">
                            <label><i class="fas fa-clock me-2"></i>Meeting Time</label>
                            <div class="value">
                                <?= $meeting->start_time ? Yii::$app->formatter->asDate($meeting->start_time, 'medium') . ' ' . Yii::$app->formatter->asTime($meeting->start_time, 'short') : 'Not set' ?>
                                <?= $meeting->end_time ? ' - ' . Yii::$app->formatter->asTime($meeting->end_time, 'short') : '' ?>
                            </div>
                        </div>
                    </div>
                    <?php if ($meeting->location): ?>
                        <div class="row mt-3">
                            <div class="col-12">
                                <label><i class="fas fa-map-marker-alt me-2"></i>Location</label>
                                <div class="value"><?= Html::encode($meeting->location) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Statistics Row -->
            <?php if ($actionItems): ?>
            <div class="stats-container">
                <div class="row">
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
                        $status = strtolower($item->status);
                        if (isset($stats[$status])) {
                            $stats[$status]++;
                        } else {
                            $stats['pending']++;
                        }
                        
                        if ($item->due_date && strtotime($item->due_date) < time() && $item->status !== 'completed') {
                            $stats['overdue']++;
                        }
                    }
                    ?>
                    
                    <div class="col-md-3 col-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?= $stats['total'] ?></div>
                            <div class="stat-label">Total Items</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?= $stats['pending'] ?></div>
                            <div class="stat-label">Pending</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?= $stats['in_progress'] ?></div>
                            <div class="stat-label">In Progress</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-number"><?= $stats['overdue'] ?></div>
                            <div class="stat-label">Overdue</div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="form-actions">
                <?php if ($meeting): ?>
                    <?= Html::a(
                        '<i class="fa fa-arrow-left me-2"></i> Back to Meetings',
                        ['meetings/index'],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                    
                    <?= Html::a(
                        '<i class="fa fa-eye me-2"></i> View Meeting',
                        ['meetings/view', 'id' => $meeting->id],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                    
                    <?= Html::a(
                        '<i class="fa fa-plus me-2"></i> New Action Item',
                        ['create', 'meeting_id' => $meeting->id],
                        ['class' => 'btn btn-submit']
                    ) ?>
                <?php else: ?>
                    <?= Html::a(
                        '<i class="fa fa-arrow-left me-2"></i> Back to Dashboard',
                        ['company/dashboard', 'company_id' => Yii::$app->user->identity->company_id ?? null],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                    
                    <?= Html::a(
                        '<i class="fa fa-calendar me-2"></i> View Meetings',
                        ['meetings/index'],
                        ['class' => 'btn btn-cancel']
                    ) ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Body Section -->
        <div class="action-card-body">
            <?php if ($actionItems): ?>
                <!-- Action Items Table View -->
                <div class="mb-4">
                    <div class="table-header">
                        <h5 class="form-header mb-0">
                            <span class="icon-circle" style="width: 30px; height: 30px;">
                                <i class="fa fa-list-ul"></i>
                            </span>
                            Action Items List (<?= count($actionItems) ?>)
                        </h5>
                    </div>
                    <hr class="double-line">
                    
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th width="40" class="text-center">#</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th>Assigned To</th>
                                    <th>Related Agenda</th>
                                    <th width="140" class="text-center">Actions</th>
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
                                        <td class="text-center text-muted font-weight-bold">
                                            <?= $index + 1 ?>
                                        </td>
                                        <td>
                                            <div class="font-weight-medium mb-1">
                                                <?= Html::encode(mb_strimwidth($item->description, 0, 80, '...')) ?>
                                            </div>
                                            <!-- < ?php if ($item->notes): ?>
                                                <small class="text-muted d-block mt-1">
                                                    <i class="fas fa-sticky-note fa-xs me-1"></i>
                                                    < ?= Html::encode(mb_strimwidth($item->notes, 0, 50, '...')) ?>
                                                </small>
                                            < ?php endif; ?> -->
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
                                                <i class="fas fa-<?= $config['icon'] ?> fa-xs me-1"></i>
                                                <?= $config['label'] ?>
                                            </span>
                                            <?php if ($isOverdue): ?>
                                                <small class="text-danger d-block mt-1">
                                                    <i class="fas fa-exclamation-circle fa-xs me-1"></i>
                                                    Overdue
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($item->due_date): ?>
                                                <div class="<?= $isOverdue ? 'text-danger font-weight-bold' : 'text-gray-700' ?>">
                                                    <?= Yii::$app->formatter->asDate($item->due_date, 'medium') ?>
                                                </div>
                                                <?php if ($isOverdue): ?>
                                                    <small class="text-danger">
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
                                                    <div class="avatar-circle me-2">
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
                                                        <div class="text-sm font-weight-medium">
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
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($item->agenda_item_id && $item->agendaItem): ?>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-link fa-xs text-primary me-2"></i>
                                                    <span class="text-sm">
                                                        <?= Html::encode(mb_strimwidth($item->agendaItem->title, 0, 40, '...')) ?>
                                                    </span>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="action-buttons">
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
                    <div class="export-options">
                        <h5 class="form-header mb-3">
                            <span class="icon-circle" style="width: 30px; height: 30px;">
                                <i class="fa fa-download"></i>
                            </span>
                            Export Options
                        </h5>
                        <hr class="double-line">
                        
                        <div class="d-flex flex-wrap gap-2">
                            <?= Html::a('<i class="fas fa-file-pdf me-2"></i> PDF', 
                                '#', 
                                [
                                    'class' => 'btn btn-outline-danger',
                                    'onclick' => 'window.print(); return false;'
                                ]
                            ) ?>
                            
                            <?= Html::a('<i class="fas fa-print me-2"></i> Print', '#', 
                                [
                                    'class' => 'btn btn-outline-secondary',
                                    'onclick' => 'window.print(); return false;'
                                ]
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
                            No action items have been created for this meeting yet. Start tracking meeting outcomes by creating your first action item.
                        <?php else: ?>
                            No action items found. Create action items through meetings to track tasks and follow-ups.
                        <?php endif; ?>
                    </p>
                    <?php if ($meeting): ?>
                        <?= Html::a('<i class="fas fa-plus me-2"></i> Create Action Item', 
                            ['create', 'meeting_id' => $meeting->id], 
                            ['class' => 'btn btn-submit']
                        ) ?>
                    <?php else: ?>
                        <?= Html::a('<i class="fas fa-calendar me-2"></i> View Meetings', 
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
    
    // Initialize tooltips
    $('[title]').tooltip({
        placement: 'top',
        trigger: 'hover'
    });
});
JS;

$this->registerJs($js);
?>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">