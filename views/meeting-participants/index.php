<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;

$this->title = "Participants for " . $meeting->title;
?>

<div class="container-fluid mt-4">
    <div class="card shadow-sm border-0 rounded-3">
        <!-- Card Header -->
        <div class="card-header bg-primary text-white py-3 px-4 rounded-top-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fw-bold">
                        <i class="fas fa-users me-2"></i><?= Html::encode($this->title) ?>
                    </h3>
                    <small class="opacity-75">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Meeting Date: <?= Yii::$app->formatter->asDate($meeting->start_time) ?>
                    </small>
                </div>
                <div class="d-flex gap-2">
                    <?= Html::a('<i class="fas fa-plus-circle me-2"></i>Add Participant', 
                        ['create', 'meeting_id' => $meeting->id], 
                        ['class' => 'btn btn-light text-primary fw-bold']
                    ) ?>
                    <?= Html::a('<i class="fas fa-arrow-left me-2"></i>Back to Meeting', 
                        ['meetings/view', 'id' => $meeting->id], 
                        ['class' => 'btn btn-outline-light']
                    ) ?>
                </div>
            </div>
        </div>

        <div class="card-body">
            <!-- Statistics Row -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-0 bg-primary bg-opacity-10">
                        <div class="card-body text-center">
                            <h2 class="mb-0 text-primary"><?= count($participants) ?></h2>
                            <small class="text-muted">Total Participants</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-success bg-opacity-10">
                        <div class="card-body text-center">
                            <h2 class="mb-0 text-success">
                                <?= count(array_filter($participants, function($p) { 
                                    return $p->attendance_status === 'present'; 
                                })) ?>
                            </h2>
                            <small class="text-muted">Attended</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-info bg-opacity-10">
                        <div class="card-body text-center">
                            <h2 class="mb-0 text-info">
                                <?= count(array_filter($participants, function($p) { 
                                    return $p->rsvp_status === 'accepted'; 
                                })) ?>
                            </h2>
                            <small class="text-muted">Confirmed</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 bg-warning bg-opacity-10">
                        <div class="card-body text-center">
                            <h2 class="mb-0 text-warning"><?= $participationRate ?>%</h2>
                            <small class="text-muted">Company Participation Rate</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Participants Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Participant</th>
                            <th>Role</th>
                            <th>RSVP Status</th>
                            <th>Attendance</th>
                            <th width="150" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($participants)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No participants yet</h5>
                                        <p class="text-muted mb-3">Add participants to this meeting</p>
                                        <?= Html::a('<i class="fas fa-user-plus me-2"></i>Add First Participant', 
                                            ['create', 'meeting_id' => $meeting->id], 
                                            ['class' => 'btn btn-primary']
                                        ) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($participants as $index => $participant): ?>
                                <tr>
                                    <td class="text-muted"><?= $index + 1 ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <?= strtoupper(substr($participant->user->username, 0, 1)) ?>
                                            </div>
                                            <div>
                                                <strong><?= Html::encode($participant->user->username) ?></strong>
                                                <?php if ($participant->user->email): ?>
                                                    <div class="text-muted small"><?= Html::encode($participant->user->email) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($participant->role_name): ?>
                                            <?php
                                            $roleColors = [
                                                'admin' => 'danger',
                                                'manager' => 'warning',
                                                'user' => 'info',
                                                'guest' => 'secondary'
                                            ];
                                            $roleColor = $roleColors[$participant->role_name] ?? 'primary';
                                            ?>
                                            <span class="badge bg-<?= $roleColor ?>">
                                                <?= Html::encode($participant->role_name) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">No role</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $rsvpColors = [
                                            'accepted' => 'success',
                                            'tentative' => 'warning',
                                            'declined' => 'danger'
                                        ];
                                        $rsvpColor = $rsvpColors[$participant->rsvp_status] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?= $rsvpColor ?>">
                                            <?= ucfirst($participant->rsvp_status) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($participant->attendance_status): ?>
                                            <?php
                                            $attendanceColors = [
                                                'present' => 'success',
                                                'absent' => 'danger'
                                            ];
                                            $attendanceColor = $attendanceColors[$participant->attendance_status] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?= $attendanceColor ?>">
                                                <?= ucfirst($participant->attendance_status) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">Not set</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <?= Html::a('<i class="fas fa-edit"></i>', 
                                                ['update', 'id' => $participant->id], 
                                                [
                                                    'class' => 'btn btn-outline-primary',
                                                    'title' => 'Edit Participant'
                                                ]
                                            ) ?>
                                            <?= Html::a('<i class="fas fa-trash"></i>', 
                                                ['delete', 'id' => $participant->id], 
                                                [
                                                    'class' => 'btn btn-outline-danger',
                                                    'title' => 'Remove Participant',
                                                    'data' => [
                                                        'confirm' => 'Are you sure you want to remove this participant?',
                                                        'method' => 'post',
                                                    ]
                                                ]
                                            ) ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Quick Actions -->
            <div class="mt-4 pt-3 border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">
                            Showing <?= count($participants) ?> participant(s) from <?= $meeting->company->name ?? 'Company' ?>
                        </small>
                    </div>
                    <div class="d-flex gap-2">
                        <?= Html::a('<i class="fas fa-download me-2"></i>Export List', 
                            ['export', 'meeting_id' => $meeting->id], 
                            ['class' => 'btn btn-outline-secondary']
                        ) ?>
                        <?= Html::a('<i class="fas fa-envelope me-2"></i>Send Invitations', 
                            ['send-invitations', 'meeting_id' => $meeting->id], 
                            ['class' => 'btn btn-outline-info']
                        ) ?>
                        <?= Html::a('<i class="fas fa-plus me-2"></i>Add More', 
                            ['create', 'meeting_id' => $meeting->id], 
                            ['class' => 'btn btn-primary']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerCss(<<<CSS
.card {
    border-radius: 12px;
    transition: all 0.3s ease;
}
.card-header {
    border-bottom: none;
}
.avatar-circle {
    font-weight: 600;
    font-size: 1rem;
}
.table-hover tbody tr:hover {
    background-color: #f8f9fa;
    transform: translateY(-2px);
    transition: all 0.2s ease;
}
.empty-state {
    padding: 3rem 0;
}
.btn-group-sm .btn {
    border-radius: 6px !important;
}
.badge {
    font-size: 0.85em;
    padding: 0.35em 0.65em;
}
.bg-opacity-10 {
    --bs-bg-opacity: 0.1;
}
@media (max-width: 768px) {
    .card-header .d-flex {
        flex-direction: column;
        gap: 1rem;
    }
    .card-header .btn {
        width: 100%;
    }
    .table-responsive {
        font-size: 0.9rem;
    }
    .btn-group {
        flex-direction: column;
        gap: 0.25rem;
    }
    .btn-group .btn {
        border-radius: 6px !important;
        width: 100%;
    }
}
CSS
);

$this->registerJs(<<<JS
$(document).ready(function() {
    // Add hover effect to table rows
    $('.table tbody tr').hover(
        function() {
            $(this).addClass('shadow-sm');
        },
        function() {
            $(this).removeClass('shadow-sm');
        }
    );
    
    // Initialize tooltips
    $('[title]').tooltip();
    
    // Confirm before sending invitations
    $('.btn-outline-info').on('click', function(e) {
        if (!confirm('Are you sure you want to send invitation emails to all participants?')) {
            e.preventDefault();
        }
    });
});
JS
);
?>