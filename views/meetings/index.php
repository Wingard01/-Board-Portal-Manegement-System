<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'All Meetings';
?>

<!-- Card-based container for the page -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h2 class="mb-0"><?= Html::encode($this->title) ?></h2>
        <?= Html::a('Create Meeting', ['create'], ['class' => 'btn btn-light', 'data-pjax' => '1']) ?>
    </div>
    <div class="card-body p-4">
        <?php if (empty($meetings)): ?>
            <div class="alert alert-info" role="alert">
                No meetings found. Click "Create Meeting" to schedule a new meeting.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Start Time</th>
                            <th scope="col">End Time</th>
                            <th scope="col">Location</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($meetings as $i => $meeting): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= Html::encode($meeting->title) ?></td>
                                <td><?= Yii::$app->formatter->asDatetime($meeting->start_time, 'php:Y-m-d H:i') ?></td>
                                <td><?= Yii::$app->formatter->asDatetime($meeting->end_time, 'php:Y-m-d H:i') ?></td>
                                <td><?= Html::encode($meeting->location) ?></td>
                                <td>
                                    <span class="badge <?= $meeting->status === 'scheduled' ? 'bg-primary' : ($meeting->status === 'completed' ? 'bg-success' : 'bg-danger') ?>">
                                        <?= Html::encode(ucfirst($meeting->status)) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <?= Html::a('View', ['view', 'id' => $meeting->id], [
                                            'class' => 'btn btn-primary btn-sm',
                                            'data-pjax' => '1',
                                            'data-toggle' => 'tooltip',
                                            'title' => 'View meeting details'
                                        ]) ?>
                                        <?= Html::a('Update', ['update', 'id' => $meeting->id], [
                                            'class' => 'btn btn-warning btn-sm',
                                            'data-pjax' => '1',
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Edit this meeting'
                                        ]) ?>
                                        <?= Html::a('Delete', ['delete', 'id' => $meeting->id], [
                                            'class' => 'btn btn-danger btn-sm',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this meeting?',
                                                'method' => 'post',
                                            ],
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Delete this meeting'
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
.badge.bg-primary {
    background-color: #007bff !important;
}
.badge.bg-success {
    background-color: #28a745 !important;
}
.badge.bg-danger {
    background-color: #dc3545 !important;
}

/* Button styling */
.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    transition: background-color 0.3s ease;
}
.btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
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

// Register JavaScript for PJAX and tooltips
$this->registerJs(<<<JS
$(document).on('ready pjax:success', function() {
    // Initialize Bootstrap tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Log PJAX success for debugging
    console.log('PJAX content loaded successfully');
});
$(document).on('pjax:error', function(event) {
    console.error('PJAX error:', event);
    // Fallback to full page reload if PJAX fails
    window.location.href = event.target.href;
});
JS
);
?>