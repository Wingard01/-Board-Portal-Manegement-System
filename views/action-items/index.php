<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Action Items - ' . Html::encode($meeting->title);
?>

<div class="action-items-index">
    <!-- Header Section -->
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="page-title">
                    <i class="fas fa-tasks text-primary"></i>
                    Action Items
                </h1>
                <p class="page-subtitle text-muted">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Meeting: <?= Html::encode($meeting->title) ?>
                </p>
            </div>
            <div class="col-md-4 text-md-right">
                <?= Html::a('<i class="fas fa-plus-circle mr-1"></i> Add Action Item', 
                    ['create', 'meeting_id' => $meeting->id], 
                    ['class' => 'btn btn-primary btn-lg']
                ) ?>
            </div>
        </div>
    </div>

    <?php if ($actionItems): ?>
        <!-- Stats Cards -->
        <div class="row mb-4">
            <?php
            $statusCounts = [
                'pending' => 0,
                'in_progress' => 0,
                'completed' => 0,
                'overdue' => 0
            ];
            
            foreach ($actionItems as $item) {
                $statusCounts[$item->status]++;
                if ($item->due_date && strtotime($item->due_date) < time() && $item->status !== 'completed') {
                    $statusCounts['overdue']++;
                }
            }
            ?>
            
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Action Items
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= count($actionItems) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-tasks fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Pending
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= $statusCounts['pending'] ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                    Overdue
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= $statusCounts['overdue'] ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card stat-card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Completed
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= $statusCounts['completed'] ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Items Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-list mr-1"></i>
                    Action Items List
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="actionItemsTable">
                        <thead class="thead-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Due Date</th>
                                <th>Assigned To</th>
                                <th>Agenda Item</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($actionItems as $index => $item): ?>
                                <?php
                                // Determine row class based on status and overdue
                                $rowClass = '';
                                $isOverdue = $item->due_date && 
                                            strtotime($item->due_date) < time() && 
                                            $item->status !== 'completed';
                                
                                if ($isOverdue) {
                                    $rowClass = 'table-danger';
                                } elseif ($item->status === 'completed') {
                                    $rowClass = 'table-success';
                                } elseif ($item->status === 'in_progress') {
                                    $rowClass = 'table-info';
                                }
                                ?>
                                <tr class="<?= $rowClass ?>">
                                    <td class="text-center">
                                        <span class="badge badge-light"><?= $index + 1 ?></span>
                                    </td>
                                    <td>
                                        <div class="action-item-description">
                                            <strong><?= Html::encode(mb_strimwidth($item->description, 0, 100, '...')) ?></strong>
                                            <?php if (strlen($item->description) > 100): ?>
                                                <small class="text-muted d-block mt-1">
                                                    <a href="#" class="view-more" data-description="<?= Html::encode($item->description) ?>">
                                                        <i class="fas fa-eye mr-1"></i>View full description
                                                    </a>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'in_progress' => 'info',
                                            'completed' => 'success'
                                        ];
                                        $statusColor = $statusColors[$item->status] ?? 'secondary';
                                        ?>
                                        <span class="badge badge-<?= $statusColor ?>">
                                            <?= ucfirst(str_replace('_', ' ', $item->status)) ?>
                                        </span>
                                        <?php if ($isOverdue): ?>
                                            <br>
                                            <small class="text-danger">
                                                <i class="fas fa-exclamation-circle"></i> Overdue
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($item->due_date): ?>
                                            <div class="<?= $isOverdue ? 'text-danger font-weight-bold' : '' ?>">
                                                <?= Yii::$app->formatter->asDate($item->due_date) ?>
                                            </div>
                                            <?php if ($isOverdue): ?>
                                                <small class="text-danger">
                                                    <?= floor((time() - strtotime($item->due_date)) / (60 * 60 * 24)) ?> days
                                                </small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">Not set</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($item->assigned_to): ?>
                                            <div class="assigned-user">
                                                <div class="user-avatar">
                                                    <i class="fas fa-user-circle"></i>
                                                </div>
                                                <div class="user-info">
                                                    <span class="user-name">
                                                        <?php 
                                                        try {
                                                            echo $item->assignedUser ? 
                                                                Html::encode($item->assignedUser->username) : 
                                                                'User ID: ' . $item->assigned_to;
                                                        } catch (\Exception $e) {
                                                            echo 'User ID: ' . $item->assigned_to;
                                                        }
                                                        ?>
                                                    </span>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">Unassigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($item->agenda_item_id): ?>
                                            <?php 
                                            try {
                                                echo $item->agendaItem ? 
                                                    '<span class="badge badge-light">' . 
                                                    Html::encode(mb_strimwidth($item->agendaItem->title, 0, 30, '...')) . 
                                                    '</span>' : 
                                                    'Agenda Item ID: ' . $item->agenda_item_id;
                                            } catch (\Exception $e) {
                                                echo 'Agenda Item ID: ' . $item->agenda_item_id;
                                            }
                                            ?>
                                        <?php else: ?>
                                            <span class="text-muted">Not linked</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <?= Html::a('<i class="fas fa-eye"></i>', 
                                                ['view', 'id' => $item->id], 
                                                [
                                                    'class' => 'btn btn-sm btn-outline-info',
                                                    'title' => 'View',
                                                    'data-toggle' => 'tooltip'
                                                ]
                                            ) ?>
                                            <?= Html::a('<i class="fas fa-edit"></i>', 
                                                ['update', 'id' => $item->id], 
                                                [
                                                    'class' => 'btn btn-sm btn-outline-primary',
                                                    'title' => 'Edit',
                                                    'data-toggle' => 'tooltip'
                                                ]
                                            ) ?>
                                            <?= Html::a('<i class="fas fa-trash"></i>', 
                                                ['delete', 'id' => $item->id], 
                                                [
                                                    'class' => 'btn btn-sm btn-outline-danger',
                                                    'title' => 'Delete',
                                                    'data-toggle' => 'tooltip',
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
        </div>

        <!-- Export Options -->
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-body">
                        <h6 class="card-title text-muted mb-3">
                            <i class="fas fa-download mr-2"></i>Export Options
                        </h6>
                        <div class="btn-group">
                            <?= Html::a('<i class="fas fa-file-pdf"></i> PDF', 
                                ['export', 'format' => 'pdf', 'meeting_id' => $meeting->id], 
                                ['class' => 'btn btn-outline-danger', 'target' => '_blank']
                            ) ?>
                            <?= Html::a('<i class="fas fa-file-excel"></i> Excel', 
                                ['export', 'format' => 'excel', 'meeting_id' => $meeting->id], 
                                ['class' => 'btn btn-outline-success']
                            ) ?>
                            <?= Html::a('<i class="fas fa-print"></i> Print', '#', 
                                ['class' => 'btn btn-outline-secondary', 'onclick' => 'window.print(); return false;']
                            ) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- Empty State -->
        <div class="text-center py-5">
            <div class="empty-state">
                <i class="fas fa-tasks fa-4x text-muted mb-4"></i>
                <h3 class="text-muted">No Action Items Found</h3>
                <p class="text-muted mb-4">Get started by creating your first action item for this meeting.</p>
                <?= Html::a('<i class="fas fa-plus mr-2"></i> Create Action Item', 
                    ['create', 'meeting_id' => $meeting->id], 
                    ['class' => 'btn btn-primary btn-lg']
                ) ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Description Modal -->
<div class="modal fade" id="descriptionModal" tabindex="-1" role="dialog" aria-labelledby="descriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="descriptionModalLabel">
                    <i class="fas fa-align-left mr-2"></i>Action Item Description
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="fullDescription"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php
// CSS Styles
$css = <<<CSS
.action-items-index {
    background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
    min-height: 100vh;
    padding: 20px;
}

.page-header {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    margin-bottom: 30px;
}

.page-title {
    color: #2d3748;
    font-weight: 600;
    margin-bottom: 5px;
}

.page-subtitle {
    font-size: 1rem;
}

.stat-card {
    border-radius: 10px;
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.border-left-primary {
    border-left: 4px solid #4e73df !important;
}

.border-left-warning {
    border-left: 4px solid #f6c23e !important;
}

.border-left-danger {
    border-left: 4px solid #e74a3b !important;
}

.border-left-success {
    border-left: 4px solid #1cc88a !important;
}

.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
}

.card-header {
    border-bottom: 1px solid #e3e6f0;
    background-color: #f8f9fc;
    border-radius: 10px 10px 0 0 !important;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #4a5568;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.table td {
    vertical-align: middle;
    border-top: 1px solid #e3e6f0;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
}

.badge {
    font-weight: 500;
    padding: 5px 10px;
}

.assigned-user {
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-avatar {
    width: 32px;
    height: 32px;
    background: #e3f2fd;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1e88e5;
}

.user-name {
    font-weight: 500;
    font-size: 0.9rem;
}

.action-buttons {
    display: flex;
    gap: 5px;
}

.action-buttons .btn {
    width: 32px;
    height: 32px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
}

.empty-state {
    padding: 40px 20px;
}

.empty-state i {
    opacity: 0.3;
}

.table-danger {
    background-color: rgba(231, 74, 59, 0.05);
}

.table-success {
    background-color: rgba(28, 200, 138, 0.05);
}

.table-info {
    background-color: rgba(78, 115, 223, 0.05);
}

.action-item-description {
    max-width: 300px;
}

.view-more {
    color: #1e88e5;
    text-decoration: none;
    font-size: 0.85rem;
}

.view-more:hover {
    text-decoration: underline;
}

.btn-group .btn {
    border-radius: 6px;
    margin-right: 10px;
}

@media (max-width: 768px) {
    .page-header {
        text-align: center;
    }
    
    .page-header .text-md-right {
        text-align: center !important;
        margin-top: 15px;
    }
    
    .stat-card {
        margin-bottom: 15px;
    }
    
    .table-responsive {
        border: none;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 3px;
    }
    
    .action-buttons .btn {
        width: 100%;
    }
}

@media print {
    .page-header, .card-header, .action-buttons, .btn-group, .empty-state .btn {
        display: none !important;
    }
    
    .card {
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
}
CSS;

$this->registerCss($css);

// JavaScript for modal and tooltips
$js = <<<JS
$(function () {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Handle view more description
    $('.view-more').click(function(e) {
        e.preventDefault();
        var description = $(this).data('description');
        $('#fullDescription').text(description);
        $('#descriptionModal').modal('show');
    });
    
    // Make table rows clickable for viewing
    $('table tbody tr').click(function(e) {
        if (!$(e.target).is('a, button, .btn')) {
            var viewUrl = $(this).find('a[title="View"]').attr('href');
            if (viewUrl) {
                window.location.href = viewUrl;
            }
        }
    }).css('cursor', 'pointer');
    
    // Add row hover effect
    $('table tbody tr').hover(
        function() {
            $(this).addClass('table-hover');
        },
        function() {
            $(this).removeClass('table-hover');
        }
    );
});
JS;

$this->registerJs($js);
?>

<!-- Add Font Awesome if not already added -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Add Bootstrap JS if not already added -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>