<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var $meeting app\models\Meetings */
/** @var $agendaItems app\models\AgendaItems[] */

$this->title = 'Meeting Agenda - ' . Html::encode($meeting->title);
?>

<div class="agenda-items-index">
    <!-- Header Section -->
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="page-title">
                    <i class="fas fa-list-alt text-primary"></i>
                    Meeting Agenda
                </h1>
                <p class="page-subtitle text-muted">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Meeting: <?= Html::encode($meeting->title) ?>
                    <?php if ($meeting->start_time): ?>
                        <span class="ml-2">
                            <i class="fas fa-clock mr-1"></i>
                            <?= Yii::$app->formatter->asDate($meeting->start_time) ?>
                        </span>
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-md-4 text-md-right">
                <?= Html::a('<i class="fas fa-plus-circle mr-2"></i> Add Agenda Item', 
                    ['create', 'meeting_id' => $meeting->id], 
                    ['class' => 'btn btn-primary btn-lg']
                ) ?>
                <?= Html::a('<i class="fas fa-arrow-left mr-2"></i> Back to Meetings', 
                    ['meetings/index'], 
                    ['class' => 'btn btn-outline-secondary btn-lg ml-2']
                ) ?>
            </div>
        </div>
    </div>

    <!-- Meeting Info Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body bg-light">
            <div class="row">
                <div class="col-md-4">
                    <div class="meeting-info">
                        <h6><i class="fas fa-calendar-day text-primary mr-2"></i>Meeting Details</h6>
                        <?php if ($meeting->start_time): ?>
                            <p class="mb-1"><strong>Date:</strong> <?= Yii::$app->formatter->asDate($meeting->start_time) ?></p>
                            <p class="mb-1"><strong>Time:</strong> 
                                <?= Yii::$app->formatter->asTime($meeting->start_time, 'short') ?>
                                <?php if ($meeting->end_time): ?>
                                    - <?= Yii::$app->formatter->asTime($meeting->end_time, 'short') ?>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                        <?php if ($meeting->location): ?>
                            <p class="mb-1"><strong>Location:</strong> <?= Html::encode($meeting->location) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="meeting-info">
                        <h6><i class="fas fa-info-circle text-primary mr-2"></i>Meeting Status</h6>
                        <p class="mb-1"><strong>Status:</strong> 
                            <span class="badge badge-<?= $meeting->status === 'completed' ? 'success' : ($meeting->status === 'in_progress' ? 'info' : 'warning') ?>">
                                <?= ucfirst($meeting->status) ?>
                            </span>
                        </p>
                        <?php if ($meeting->description): ?>
                            <p class="mb-1"><strong>Description:</strong> 
                                <?= mb_strimwidth(Html::encode($meeting->description), 0, 100, '...') ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="meeting-info">
                        <h6><i class="fas fa-chart-pie text-primary mr-2"></i>Agenda Statistics</h6>
                        <p class="mb-1"><strong>Total Items:</strong> <?= count($agendaItems) ?></p>
                        <p class="mb-1"><strong>Pending:</strong> 
                            <?= count(array_filter($agendaItems, function($item) { return $item->status === 'pending'; })) ?>
                        </p>
                        <p class="mb-1"><strong>Completed:</strong> 
                            <?= count(array_filter($agendaItems, function($item) { return $item->status === 'completed'; })) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($agendaItems): ?>
        <!-- Agenda Items Cards View -->
        <div class="row mb-4">
            <?php foreach ($agendaItems as $index => $item): ?>
                <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                    <div class="card agenda-item-card h-100 shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge badge-light agenda-number"><?= $index + 1 ?></span>
                                <span class="badge badge-<?= 
                                    $item->priority == 3 ? 'danger' : 
                                    ($item->priority == 2 ? 'warning' : 'success')
                                ?> ml-1">
                                    <?= $item->priority == 3 ? 'High' : ($item->priority == 2 ? 'Medium' : 'Low') ?> Priority
                                </span>
                            </div>
                            <span class="badge badge-<?= 
                                $item->status === 'completed' ? 'success' : 
                                ($item->status === 'in_progress' ? 'info' : 'secondary')
                            ?>">
                                <?= ucfirst($item->status) ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= Html::encode(mb_strimwidth($item->title, 0, 60, '...')) ?>
                            </h5>
                            <?php if ($item->description): ?>
                                <p class="card-text text-muted">
                                    <?= mb_strimwidth(Html::encode($item->description), 0, 120, '...') ?>
                                </p>
                            <?php endif; ?>
                            
                            <div class="agenda-item-meta mt-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">
                                            <i class="fas fa-user mr-1"></i>
                                            <?php 
                                            try {
                                                echo $item->createdBy ? 
                                                    Html::encode($item->createdBy->username) : 
                                                    'Not assigned';
                                            } catch (\Exception $e) {
                                                echo 'Not assigned';
                                            }
                                            ?>
                                        </small>
                                    </div>
                                    <div>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar mr-1"></i>
                                            <?= $item->created_at ? Yii::$app->formatter->asDate($item->created_at) : 'N/A' ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="action-buttons">
                                <?= Html::a('<i class="fas fa-eye"></i> View', 
                                    ['view', 'id' => $item->id], 
                                    ['class' => 'btn btn-sm btn-outline-info']
                                ) ?>
                                <?= Html::a('<i class="fas fa-edit"></i> Edit', 
                                    ['update', 'id' => $item->id], 
                                    ['class' => 'btn btn-sm btn-outline-primary ml-1']
                                ) ?>
                                <?= Html::a('<i class="fas fa-trash"></i>', 
                                    ['delete', 'id' => $item->id], 
                                    [
                                        'class' => 'btn btn-sm btn-outline-danger ml-1',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this agenda item?',
                                            'method' => 'post'
                                        ]
                                    ]
                                ) ?>
                                <?= Html::a('<i class="fas fa-tasks"></i>', 
                                    ['action-items/index', 'meeting_id' => $meeting->id, 'agenda_item_id' => $item->id], 
                                    [
                                        'class' => 'btn btn-sm btn-outline-success ml-1',
                                        'title' => 'Action Items',
                                        'data-toggle' => 'tooltip'
                                    ]
                                ) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Table View (Alternative) -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-table mr-2"></i>
                    Agenda Items List View
                </h6>
                <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-primary active" id="cardViewBtn">
                        <i class="fas fa-th-large"></i> Cards
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="tableViewBtn">
                        <i class="fas fa-table"></i> Table
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive" id="tableView" style="display: none;">
                    <table class="table table-hover" id="agendaItemsTable">
                        <thead class="thead-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($agendaItems as $index => $item): ?>
                                <tr>
                                    <td class="text-center">
                                        <span class="badge badge-light"><?= $index + 1 ?></span>
                                    </td>
                                    <td>
                                        <strong><?= Html::encode($item->title) ?></strong>
                                    </td>
                                    <td>
                                        <?= $item->description ? 
                                            mb_strimwidth(Html::encode($item->description), 0, 80, '...') : 
                                            '<span class="text-muted">No description</span>'
                                        ?>
                                    </td>
                                    <td>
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
                                        <span class="badge badge-<?= $priorityColors[$item->priority] ?? 'secondary' ?>">
                                            <?= $priorityLabels[$item->priority] ?? 'Not set' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'pending' => 'secondary',
                                            'in_progress' => 'info',
                                            'completed' => 'success'
                                        ];
                                        ?>
                                        <span class="badge badge-<?= $statusColors[$item->status] ?? 'secondary' ?>">
                                            <?= ucfirst($item->status) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php 
                                        try {
                                            echo $item->createdBy ? 
                                                '<div class="d-flex align-items-center">
                                                    <i class="fas fa-user-circle text-muted mr-2"></i>
                                                    <span>' . Html::encode($item->createdBy->username) . '</span>
                                                </div>' : 
                                                '<span class="text-muted">Not assigned</span>';
                                        } catch (\Exception $e) {
                                            echo '<span class="text-muted">Not assigned</span>';
                                        }
                                        ?>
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
                                                    'class' => 'btn btn-sm btn-outline-primary ml-1',
                                                    'title' => 'Edit',
                                                    'data-toggle' => 'tooltip'
                                                ]
                                            ) ?>
                                            <?= Html::a('<i class="fas fa-tasks"></i>', 
                                                ['action-items/index', 'meeting_id' => $meeting->id, 'agenda_item_id' => $item->id], 
                                                [
                                                    'class' => 'btn btn-sm btn-outline-success ml-1',
                                                    'title' => 'Action Items',
                                                    'data-toggle' => 'tooltip'
                                                ]
                                            ) ?>
                                            <?= Html::a('<i class="fas fa-trash"></i>', 
                                                ['delete', 'id' => $item->id], 
                                                [
                                                    'class' => 'btn btn-sm btn-outline-danger ml-1',
                                                    'title' => 'Delete',
                                                    'data-toggle' => 'tooltip',
                                                    'data' => [
                                                        'confirm' => 'Are you sure you want to delete this agenda item?',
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
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title text-muted mb-3">
                            <i class="fas fa-download mr-2"></i>Export Options
                        </h6>
                        <div class="btn-group">
                            <?= Html::a('<i class="fas fa-file-pdf"></i> Export as PDF', 
                                ['export', 'format' => 'pdf', 'meeting_id' => $meeting->id], 
                                ['class' => 'btn btn-outline-danger', 'target' => '_blank']
                            ) ?>
                            <?= Html::a('<i class="fas fa-file-excel"></i> Export as Excel', 
                                ['export', 'format' => 'excel', 'meeting_id' => $meeting->id], 
                                ['class' => 'btn btn-outline-success ml-2']
                            ) ?>
                            <?= Html::a('<i class="fas fa-print"></i> Print Agenda', '#', 
                                ['class' => 'btn btn-outline-secondary ml-2', 'onclick' => 'window.print(); return false;']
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
                <i class="fas fa-list-alt fa-4x text-muted mb-4"></i>
                <h3 class="text-muted">No Agenda Items Found</h3>
                <p class="text-muted mb-4">Get started by creating your first agenda item for this meeting.</p>
                <?= Html::a('<i class="fas fa-plus mr-2"></i> Create First Agenda Item', 
                    ['create', 'meeting_id' => $meeting->id], 
                    ['class' => 'btn btn-primary btn-lg']
                ) ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
// CSS Styles
$css = <<<CSS
.agenda-items-index {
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

.meeting-info h6 {
    color: #4a5568;
    font-weight: 600;
    margin-bottom: 10px;
    font-size: 0.9rem;
}

.meeting-info p {
    margin-bottom: 5px;
    font-size: 0.9rem;
}

.agenda-item-card {
    border: 1px solid #e3e6f0;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.agenda-item-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
}

.agenda-item-card .card-header {
    background-color: #f8f9fc;
    border-bottom: 1px solid #e3e6f0;
    border-radius: 10px 10px 0 0 !important;
}

.agenda-number {
    font-size: 0.9rem;
    font-weight: 600;
    background-color: #e3f2fd;
    color: #1565c0;
    padding: 5px 10px;
}

.card-title {
    color: #2d3748;
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 10px;
}

.card-text {
    font-size: 0.95rem;
    line-height: 1.5;
}

.agenda-item-meta {
    border-top: 1px solid #f1f1f1;
    padding-top: 10px;
}

.action-buttons {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.action-buttons .btn {
    border-radius: 6px;
    font-size: 0.85rem;
    padding: 5px 10px;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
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

.badge {
    font-weight: 500;
    padding: 5px 10px;
    font-size: 0.85rem;
}

.empty-state {
    padding: 40px 20px;
}

.empty-state i {
    opacity: 0.3;
}

.btn-group .btn.active {
    background-color: #1e88e5;
    color: white;
    border-color: #1e88e5;
}

.btn-group .btn {
    border-radius: 6px;
}

@media (max-width: 768px) {
    .page-header {
        text-align: center;
    }
    
    .page-header .text-md-right {
        text-align: center !important;
        margin-top: 15px;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 3px;
    }
    
    .action-buttons .btn {
        width: 100%;
        margin-bottom: 5px;
    }
    
    .agenda-item-card .card-footer .action-buttons {
        flex-direction: row;
        flex-wrap: wrap;
    }
    
    .agenda-item-card .card-footer .action-buttons .btn {
        flex: 1;
        min-width: 60px;
        margin-bottom: 0;
    }
}

@media print {
    .page-header, .card-header, .action-buttons, .btn-group, .empty-state .btn {
        display: none !important;
    }
    
    .agenda-item-card {
        break-inside: avoid;
        border: 1px solid #dee2e6;
        box-shadow: none !important;
        margin-bottom: 15px;
    }
    
    .agenda-item-card .card-header {
        background-color: #f8f9fa !important;
    }
}
CSS;

$this->registerCss($css);

// JavaScript for view toggle
$js = <<<JS
$(function () {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // View toggle functionality
    $('#cardViewBtn').click(function() {
        $('#tableView').hide();
        $('.row.mb-4').show();
        $(this).addClass('active');
        $('#tableViewBtn').removeClass('active');
    });
    
    $('#tableViewBtn').click(function() {
        $('.row.mb-4').hide();
        $('#tableView').show();
        $(this).addClass('active');
        $('#cardViewBtn').removeClass('active');
    });
    
    // Make table rows clickable for viewing
    $('#agendaItemsTable tbody tr').click(function(e) {
        if (!$(e.target).is('a, button, .btn')) {
            var viewUrl = $(this).find('a[title="View"]').attr('href');
            if (viewUrl) {
                window.location.href = viewUrl;
            }
        }
    }).css('cursor', 'pointer');
    
    // Add row hover effect
    $('#agendaItemsTable tbody tr').hover(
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