<?php
use yii\helpers\Html;

// Debug to check passed variables (remove after testing)
if (!isset($meeting)) {
    throw new \yii\base\InvalidArgumentException('The $meeting variable is not set in _agenda.php');
}
if (!isset($agendaItems)) {
    throw new \yii\base\InvalidArgumentException('The $agendaItems variable is not set in _agenda.php');
}
?>

<!-- Card-based container for the agenda items -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Agenda Items</h5>
        <?= Html::a('Add Agenda Item', ['agenda-items/create', 'meeting_id' => $meeting->id], [
            'class' => 'btn btn-light btn-sm',
            'data-toggle' => 'tooltip',
            'title' => 'Add a new agenda item to this meeting',
            'aria-label' => 'Add a new agenda item'
        ]) ?>
    </div>
    <div class="card-body p-4">
        <?php if (empty($agendaItems)): ?>
            <div class="alert alert-info" role="alert">
                No agenda items yet. Click "Add Agenda Item" to add one.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Title</th>
                            <th scope="col">Description</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($agendaItems as $item): ?>
                            <tr>
                                <td><?= Html::encode($item->title) ?></td>
                                <td class="text-truncate" style="max-width: 300px;" title="<?= Html::encode($item->description) ?>">
                                    <?= Html::encode($item->description) ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <?= Html::a('Edit', ['agenda-items/update', 'id' => $item->id], [
                                            'class' => 'btn btn-warning btn-sm',
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Edit this agenda item',
                                            'aria-label' => 'Edit agenda item'
                                        ]) ?>
                                        <?= Html::a('Delete', ['agenda-items/delete', 'id' => $item->id], [
                                            'class' => 'btn btn-danger btn-sm',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this agenda item?',
                                                'method' => 'post'
                                            ],
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Delete this agenda item',
                                            'aria-label' => 'Delete agenda item'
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
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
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

/* Truncate long descriptions */
.text-truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Button styling */
.btn-light {
    background-color: #fff;
    border-color: #fff;
    color: #007bff;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.btn-light:hover {
    background-color: #f8f9fa;
    border-color: #f8f9fa;
    color: #0056b3;
    transform: translateY(-1px);
}
.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.btn-warning:hover {
    background-color: #e0a800;
    border-color: #e0a800;
    transform: translateY(-1px);
}
.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.btn-danger:hover {
    background-color: #c82333;
    border-color: #c82333;
    transform: translateY(-1px);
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
    .text-truncate {
        max-width: 150px;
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