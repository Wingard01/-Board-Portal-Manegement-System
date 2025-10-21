<?php
use yii\helpers\Html;

// Debug to check passed variables (remove after testing)
if (!isset($meeting)) {
    throw new \yii\base\InvalidArgumentException('The $meeting variable is not set in _details.php');
}
?>

<!-- Card-based container for meeting information -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Meeting Details</h5>
    </div>
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <tbody>
                    <tr>
                        <th scope="row">Title</th>
                        <td><?= Html::encode($meeting->title) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Start Time</th>
                        <td><?= Html::encode(Yii::$app->formatter->asDatetime($meeting->start_time, 'php:Y-m-d H:i')) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">End Time</th>
                        <td><?= Html::encode(Yii::$app->formatter->asDatetime($meeting->end_time, 'php:Y-m-d H:i')) ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Location</th>
                        <td><?= Html::encode($meeting->location ?: '-') ?></td>
                    </tr>
                    <tr>
                        <th scope="row">Description</th>
                        <td class="text-truncate" style="max-width: 400px;" title="<?= Html::encode($meeting->description) ?>">
                            <?= Html::encode($meeting->description ?: '-') ?>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Status</th>
                        <td>
                            <span class="badge <?= $meeting->status === 'scheduled' ? 'bg-primary' : ($meeting->status === 'completed' ? 'bg-success' : ($meeting->status === 'cancelled' ? 'bg-danger' : 'bg-secondary')) ?>">
                                <?= Html::encode(ucfirst($meeting->status ?: 'Unknown')) ?>
                            </span>
                        </td>
                    </tr>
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
.table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #333;
    width: 30%;
}
.table tbody tr:hover {
    background-color: #e9f1ff;
    transition: background-color 0.3s ease;
}
.table td, .table th {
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
.badge.bg-secondary {
    background-color: #6c757d !important;
}

/* Truncate long descriptions */
.text-truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem;
    }
    .table {
        font-size: 0.875rem;
    }
    .text-truncate {
        max-width: 200px;
    }
    .table th {
        width: 40%;
    }
}
CSS
);
?>