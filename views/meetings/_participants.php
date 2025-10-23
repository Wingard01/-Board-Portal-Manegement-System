<?php
use yii\helpers\Html;
?>

<!-- Card-based container for the participants -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Participants</h5>
        <?= Html::a('Add Participant', ['meeting-participants/create', 'meeting_id' => $meeting->id], [
            'class' => 'btn btn-light btn-sm',
            'data-toggle' => 'tooltip',
            'title' => 'Add a new participant to this meeting',
            'aria-label' => 'Add a new participant'
        ]) ?>
    </div>
    <div class="card-body p-4">
        <?php if (empty($participants)): ?>
            <div class="alert alert-info" role="alert">
                No participants yet. Click "Add Participant" to add one.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">User</th>
                            <th scope="col">Role (RBAC)</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participants as $participant): ?>
                            <tr>
                                <td><?= Html::encode($participant->user->username ?? '-') ?></td>
                                <td>
                                    <?php
                                    // Fetch RBAC role description if available
                                    $roleName = $participant->role_name ?? '-';
                                    $role = Yii::$app->authManager->getRole($roleName);
                                    ?>
                                    <span class="badge bg-primary">
                                        <?= Html::encode($role ? $role->description : $roleName) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <?= Html::a('Edit', ['meeting-participants/update', 'id' => $participant->id], [
                                            'class' => 'btn btn-warning btn-sm',
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Edit this participant',
                                            'aria-label' => 'Edit participant'
                                        ]) ?>
                                        <?= Html::a('Delete', ['meeting-participants/delete', 'id' => $participant->id], [
                                            'class' => 'btn btn-danger btn-sm',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this participant?',
                                                'method' => 'post',
                                            ],
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Delete this participant',
                                            'aria-label' => 'Delete participant'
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

/* Badge styling for roles */
.badge.bg-primary {
    background-color: #007bff !important;
    font-size: 0.875rem;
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
    $('[data-toggle="tooltip"]').tooltip();
});
JS
);
?>
