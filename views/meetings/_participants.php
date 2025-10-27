<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var $meeting \app\models\Meetings */
/** @var $participants \app\models\MeetingParticipants[] */

// Safely get participants from the meeting relation
$participants = $meeting->participants ?? [];
?>

<!-- Participants Card -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-people-fill"></i> Meeting Participants
            <span class="badge bg-light text-dark ms-2"><?= count($participants) ?></span>
        </h5>
        <?= Html::a('<i class="bi bi-person-plus"></i> Add Participant', 
            ['meeting-participants/create', 'meeting_id' => $meeting->id], [
            'class' => 'btn btn-light btn-sm',
            'data-toggle' => 'tooltip',
            'title' => 'Add a new participant',
        ]) ?>
    </div>

    <div class="card-body p-4">
        <?php if (empty($participants)): ?>
            <div class="alert alert-info text-center" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                No participants have been added yet. Click "Add Participant" to include one.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="25%">Name</th>
                            <th width="25%">Email</th>
                            <th width="15%">Role</th>
                            <th width="15%">Status</th>
                            <th width="10%">Type</th>
                            <th width="10%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participants as $participant): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                            <?= strtoupper(substr($participant->getDisplayName(), 0, 1)) ?>
                                        </div>
                                        <div>
                                            <strong><?= Html::encode($participant->getDisplayName()) ?></strong>
                                            <?php if ($participant->isExternal()): ?>
                                                <span class="badge bg-secondary ms-1">External</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($participant->getDisplayEmail()): ?>
                                        <a href="mailto:<?= Html::encode($participant->getDisplayEmail()) ?>" class="text-decoration-none">
                                            <?= Html::encode($participant->getDisplayEmail()) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $participant->role === \app\models\MeetingParticipants::ROLE_CHAIRPERSON ? 'danger' : ($participant->role === \app\models\MeetingParticipants::ROLE_SECRETARY ? 'info' : 'primary') ?>">
                                        <?= Html::encode($participant->getRoleName()) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= ($participant->status === 'accepted') ? 'success' : (($participant->status === 'declined') ? 'danger' : 'warning') ?>">
                                        <?= ucfirst($participant->status ?? 'pending') ?>
                                    </span>
                                    <?php if ($participant->invitation_sent_at): ?>
                                        <br>
                                        <small class="text-muted">
                                            Sent: <?= Yii::$app->formatter->asRelativeTime($participant->invitation_sent_at) ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($participant->isExternal()): ?>
                                        <span class="badge bg-secondary">External</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Internal</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <?= Html::a('<i class="bi bi-pencil"></i>', 
                                            ['meeting-participants/update', 'id' => $participant->id], [
                                            'class' => 'btn btn-outline-warning',
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Edit participant',
                                        ]) ?>
                                        <?= Html::a('<i class="bi bi-trash"></i>', 
                                            ['meeting-participants/delete', 'id' => $participant->id], [
                                            'class' => 'btn btn-outline-danger',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to remove this participant?',
                                                'method' => 'post',
                                            ],
                                            'data-toggle' => 'tooltip',
                                            'title' => 'Delete participant',
                                        ]) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Summary -->
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="d-flex justify-content-between text-muted small">
                        <div>
                            <strong>Total:</strong> <?= count($participants) ?> participant(s)
                        </div>
                        <div>
                            <strong>Internal:</strong> <?= count(array_filter($participants, function($p) { return !$p->isExternal(); })) ?> 
                            | <strong>External:</strong> <?= count(array_filter($participants, function($p) { return $p->isExternal(); })) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// === Custom Styling ===
$this->registerCss(<<<CSS
.card {
    border-radius: 8px;
    overflow: hidden;
}
.card-header.bg-primary {
    background-color: #007bff !important;
}
.table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
}
.table tbody tr:hover {
    background-color: #e9f1ff;
    transition: 0.3s ease;
}
.badge {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
}
.avatar-sm {
    font-size: 0.8rem;
    font-weight: 600;
}
.btn-group .btn {
    border-radius: 4px;
}
.text-decoration-none:hover {
    text-decoration: underline !important;
}
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }
}
CSS
);

// === Tooltip Script ===
$this->registerJs(<<<JS
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
JS
);
?>