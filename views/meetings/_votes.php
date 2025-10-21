<?php
use yii\helpers\Html;
?>

<!-- Card-based container for meeting votes -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Meeting Votes</h5>
        <?= Html::a('Add Vote', ['votes/create', 'meeting_id' => $meeting->id], [
            'class' => 'btn btn-light btn-sm',
            'data-toggle' => 'tooltip',
            'title' => 'Add a new vote for this meeting',
            'aria-label' => 'Add new vote'
        ]) ?>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Agenda Item</th>
                        <th scope="col">User</th>
                        <th scope="col">Vote</th>
                        <th scope="col">Created At</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($votes)): ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                <div class="alert alert-info" role="alert">
                                    No votes recorded yet. Click "Add Vote" to add one.
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $counter = 1; ?>
                        <?php foreach ($votes as $vote): ?>
                            <tr>
                                <td><?= $counter++ ?></td>
                                <td class="text-truncate" style="max-width: 200px;" title="<?= $vote->agendaItem ? Html::encode($vote->agendaItem->title) : '-' ?>">
                                    <?= $vote->agendaItem ? Html::encode($vote->agendaItem->title) : '-' ?>
                                </td>
                                <td class="text-truncate" style="max-width: 150px;" title="<?= $vote->user ? Html::encode($vote->user->username) : '-' ?>">
                                    <?= $vote->user ? Html::encode($vote->user->username) : '-' ?>
                                </td>
                                <td>
                                    <span class="badge <?= $vote->vote === 'yes' ? 'bg-success' : ($vote->vote === 'no' ? 'bg-danger' : ($vote->vote === 'abstain' ? 'bg-warning' : 'bg-secondary')) ?>">
                                        <?= Html::encode(ucfirst($vote->vote ?: 'Unknown')) ?>
                                    </span>
                                </td>
                                <td><?= Html::encode(Yii::$app->formatter->asDatetime($vote->created_at, 'php:Y-m-d H:i')) ?></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <?= Html::a('Edit', ['votes/update', 'id' => $vote->id], [
                                            'class' => 'btn btn-warning btn-sm',
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Edit this vote',
                                            'aria-label' => 'Edit vote'
                                        ]) ?>
                                        <?= Html::a('Delete', ['votes/delete', 'id' => $vote->id], [
                                            'class' => 'btn btn-danger btn-sm',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this vote?',
                                                'method' => 'post'
                                            ],
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Delete this vote',
                                            'aria-label' => 'Delete vote'
                                        ]) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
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
.table .text-center {
    text-align: center;
}

/* Vote badges */
.badge.bg-success { background-color: #28a745 !important; }
.badge.bg-danger { background-color: #dc3545 !important; }
.badge.bg-warning { background-color: #ffc107 !important; }
.badge.bg-secondary { background-color: #6c757d !important; }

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
        max-width: 100px;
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