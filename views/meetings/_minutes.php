<?php
use yii\helpers\Html;

/** @var $meeting \app\models\Meetings */

// Load minutes from the meeting relationship
$minutes = $meeting->minutes ?: [];
?>

<!-- Card-based container for meeting minutes -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Meeting Minutes</h5>
        <div class="d-flex gap-2">
            <?= Html::a('Add Minutes', ['minutes/create', 'meeting_id' => $meeting->id], [
                'class' => 'btn btn-light btn-sm',
                'data-toggle' => 'tooltip',
                'title' => 'Add new minutes for this meeting',
                'aria-label' => 'Add new minutes'
            ]) ?>
            <?= Html::a('Generate PDF', ['minutes/generate-pdf', 'meeting_id' => $meeting->id], [
                'class' => 'btn btn-info btn-sm',
                'target' => '_blank',
                'data-toggle' => 'tooltip',
                'title' => 'Generate a PDF of the meeting minutes',
                'aria-label' => 'Generate PDF of minutes'
            ]) ?>
        </div>
    </div>
    <div class="card-body p-4">
        <?php if (empty($minutes)): ?>
            <div class="alert alert-info" role="alert">
                No minutes recorded yet. Click "Add Minutes" to add one.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Content</th>
                            <th scope="col">Status</th>
                            <th scope="col">Created By</th>
                            <th scope="col">Approved By</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($minutes as $index => $minute): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td class="text-truncate" style="max-width: 300px;" title="<?= Html::encode($minute->content) ?>">
                                <?= Html::encode($minute->content ?: '-') ?>
                            </td>
                            <td>
                                <span class="badge <?= $minute->status === 'draft' ? 'bg-secondary' : ($minute->status === 'approved' ? 'bg-success' : ($minute->status === 'pending' ? 'bg-warning' : 'bg-danger')) ?>">
                                    <?= Html::encode(ucfirst($minute->status ?: 'Unknown')) ?>
                                </span>
                            </td>
                            <td><?= $minute->createdBy ? Html::encode($minute->createdBy->username) : '-' ?></td>
                            <td><?= $minute->approvedBy ? Html::encode($minute->approvedBy->username) : '-' ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <?= Html::a('Edit', ['minutes/update', 'id' => $minute->id], [
                                        'class' => 'btn btn-warning btn-sm',
                                        'data-toggle' => 'tooltip',
                                        'title' => 'Edit this minute',
                                        'aria-label' => 'Edit minute'
                                    ]) ?>
                                    <?= Html::a('Delete', ['minutes/delete', 'id' => $minute->id], [
                                        'class' => 'btn btn-danger btn-sm',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this minute?',
                                            'method' => 'post'
                                        ],
                                        'data-toggle' => 'tooltip',
                                        'title' => 'Delete this minute',
                                        'aria-label' => 'Delete minute'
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

/* Status badges */
.badge.bg-secondary { background-color: #6c757d !important; }
.badge.bg-success { background-color: #28a745 !important; }
.badge.bg-warning { background-color: #ffc107 !important; }
.badge.bg-danger { background-color: #dc3545 !important; }

/* Truncate long content */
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
.btn-info {
    background-color: #17a2b8;
    border-color: #17a2b8;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.btn-info:hover {
    background-color: #138496;
    border-color: #138496;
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