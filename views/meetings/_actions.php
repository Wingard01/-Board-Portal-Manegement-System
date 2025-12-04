<?php
use yii\helpers\Html;

/** @var $meeting \app\models\Meetings */

// Load action items from the meeting relationship
$actions = $meeting->actionItems ?: [];
?>

<!-- Card-based container for the action items -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Action Items</h5>
        <?= Html::a('Add Action Item', ['action-items/create', 'meeting_id' => $meeting->id], [
            'class' => 'btn btn-light btn-sm',
            'data-toggle' => 'tooltip',
            'title' => 'Add a new action item to this meeting',
            'aria-label' => 'Add a new action item'
        ]) ?>
    </div>
    <div class="card-body p-4">
        <?php if (empty($actions)): ?>
            <div class="alert alert-info" role="alert">
                No action items yet. Click "Add Action Item" to add one.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Description</th>
                            <th scope="col">Agenda Item</th>
                            <th scope="col">Assigned To</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($actions as $action): ?>
                            <tr>
                                <td><?= Html::encode($action->description) ?></td>
                                <td><?= $action->agendaItem ? Html::encode($action->agendaItem->title) : '-' ?></td>
                                <td><?= $action->assignedTo ? Html::encode($action->assignedTo->username) : '-' ?></td>
                                <td>
                                    <span class="badge <?= $action->status === 'pending' ? 'bg-warning' : ($action->status === 'completed' ? 'bg-success' : 'bg-danger') ?>">
                                        <?= Html::encode(ucfirst($action->status)) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <?= Html::a('Edit', ['action-items/update', 'id' => $action->id], [
                                            'class' => 'btn btn-warning btn-sm',
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Edit this action item',
                                            'aria-label' => 'Edit action item'
                                        ]) ?>
                                        <?= Html::a('Delete', ['action-items/delete', 'id' => $action->id], [
                                            'class' => 'btn btn-danger btn-sm',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this action item?',
                                                'method' => 'post'
                                            ],
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Delete this action item',
                                            'aria-label' => 'Delete action item'
                                        ]) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Register custom CSS for the blue color scheme and professional styling
$this->registerCss(<<<CSS
/* Card styling */
.card {
    border-radius: 8px;
    overflow: hidden;
}

/* Blue color scheme for card header */
.card-header.bg-primary {
    background-color: #007bff !important;
    border-bottom: none;
}

/* Table styling */
.table {
    border-radius: 6px;
    overflow: hidden;
}
.table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #333;
}
.table tbody tr:hover {
    background-color: #e9f1ff;
    transition: background-color 0.3s ease;
}
.table tbody td {
    vertical-align: middle;
}

/* Status badges */
.badge.bg-warning {
    background-color: #ffc107 !important;
}
.badge.bg-success {
    background-color: #28a745 !important;
}
.badge.bg-danger {
    background-color: #dc3545 !important;
}

/* Button styling */
.btn-light {
    background-color: #fff;
    border-color: #fff;
    color: #007bff;
}
.btn-light:hover {
    background-color: #f8f9fa;
    border-color: #f8f9fa;
    color: #0056b3;
}
.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
}
.btn-warning:hover {
    background-color: #e0a800;
    border-color: #e0a800;
}
.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
}
.btn-danger:hover {
    background-color: #c82333;
    border-color: #c82333;
}

/* Button group spacing */
.d-flex.gap-2 {
    gap: 0.5rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem;
    }
    .table-responsive {
        font-size: 0.875rem;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    .d-flex.gap-2 {
        flex-wrap: wrap;
    }
}
CSS
);

// Register JavaScript for tooltips
$this->registerJs(<<<JS
$(document).ready(function() {
    // Initialize Bootstrap tooltips
    $('[data-toggle="tooltip"]').tooltip();
});
JS
);
?>