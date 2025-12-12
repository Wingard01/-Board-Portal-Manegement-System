<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $participants app\models\MeetingParticipants[] */
/* @var $meeting app\models\Meetings */

$this->title = "Participants for " . $meeting->title;
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['view', 'id' => $meeting->id]];
$this->params['breadcrumbs'][] = $this->title;

// Statistics calculations
$participantsCount = count($participants);
$presentCount = count(array_filter($participants, function($p) { 
    return $p->attendance_status === 'present'; 
}));
$acceptedCount = count(array_filter($participants, function($p) { 
    return $p->rsvp_status === 'accepted'; 
}));

// Add participation rate calculation
$totalUsers = 0; // You'll need to get the total users count from your database
$participationRate = $totalUsers > 0 ? round(($participantsCount / $totalUsers) * 100) : 0;
?>

<style>
    /* Unified design styles from the first code */
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
        position: relative;
    }
    .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }

    /* Make all form labels bold */
    label {
        font-weight: 700;
        color: #4b4a4aff;
    }
    
    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10,12,14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-header i { font-size: 1.1rem; color: rgb(10,12,14); }
    .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }
    .icon-circle i { font-size: 10px; color: #000; }
    
    /* Statistics styles */
    .stats-container {
        margin-top: 20px;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #dee2e6;
    }
    
    .stat-item {
        text-align: center;
        margin-bottom: 10px;
    }
    
    .stat-number {
        font-size: 1.2rem;
        font-weight: 600;
        color: #1a73e8;
    }
    
    .stat-label {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    /* Button styles */
    .btn-submit {
        background-color: #1a73e8;
        border-color: #1a73e8;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-submit:hover {
        background-color: #0d62d9;
        border-color: #0d62d9;
        color: white;
    }
    
    .btn-cancel {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #495057;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-cancel:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #495057;
        text-decoration: none;
    }
    
    /* Additional table styles */
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: white;
    }
    
    .table-hover tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f5f9ff;
        transform: translateY(-1px);
    }
    
    .badge {
        font-size: 0.85em;
        padding: 4px 8px;
        border-radius: 4px;
    }
    
    .empty-state {
        padding: 3rem 0;
        text-align: center;
    }
    
    .empty-state i {
        color: #dee2e6;
    }
    
    .action-buttons .btn {
        padding: 4px 8px;
        font-size: 0.85rem;
    }
</style>

<div class="participant-index">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with users icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-users"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Company Info -->
                <div class="alert alert-info mb-3">
                    <i class="fa fa-building"></i> This meeting belongs to: <strong><?= $meeting->company->name ?? 'Unknown Company' ?></strong>
                    | <i class="fa fa-calendar"></i> Meeting Date: <?= Yii::$app->formatter->asDate($meeting->start_time) ?>
                </div>

                <!-- Statistics Container -->
                <div class="stats-container mb-4">
                    <div class="row">
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <div class="stat-number"><?= $participantsCount ?></div>
                                <div class="stat-label">Total Participants</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <div class="stat-number"><?= $presentCount ?></div>
                                <div class="stat-label">Present</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <div class="stat-number"><?= $acceptedCount ?></div>
                                <div class="stat-label">Confirmed</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="stat-item">
                                <div class="stat-number"><?= $participationRate ?>%</div>
                                <div class="stat-label">Participation Rate</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between mb-3">
                    <div>
                        <?= Html::a('<i class="fa fa-arrow-left"></i> Back to Meeting', 
                            ['meetings/view', 'id' => $meeting->id], 
                            ['class' => 'btn btn-cancel']
                        ) ?>
                       
                    </div>
                    <div class="d-flex gap-2">
                        <?= Html::a('<i class="fa fa-plus-circle"></i> Add Participant', 
                            ['create', 'meeting_id' => $meeting->id], 
                            ['class' => 'btn btn-submit']
                        ) ?>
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
                                <th width="120" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($participants)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="fa fa-users fa-3x mb-3"></i>
                                            <h5 class="text-muted">No participants yet</h5>
                                            <p class="text-muted mb-3">Add participants to this meeting</p>
                                            <?= Html::a('<i class="fa fa-user-plus me-2"></i> Add First Participant', 
                                                ['create', 'meeting_id' => $meeting->id], 
                                                ['class' => 'btn btn-submit']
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
                                                <div class="avatar-circle bg-primary me-3">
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
                                        <td class="text-center action-buttons">
                                            <div class="d-flex justify-content-center gap-1">
                                                <?= Html::a('<i class="fa fa-edit"></i>', 
                                                    ['update', 'id' => $participant->id], 
                                                    [
                                                        'class' => 'btn btn-sm btn-outline-primary',
                                                        'title' => 'Edit Participant',
                                                        'data-bs-toggle' => 'tooltip'
                                                    ]
                                                ) ?>
                                                <?= Html::a('<i class="fa fa-trash"></i>', 
                                                    ['delete', 'id' => $participant->id], 
                                                    [
                                                        'class' => 'btn btn-sm btn-outline-danger',
                                                        'title' => 'Remove Participant',
                                                        'data' => [
                                                            'confirm' => 'Are you sure you want to remove this participant?',
                                                            'method' => 'post',
                                                        ],
                                                        'data-bs-toggle' => 'tooltip'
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
                                <i class="fa fa-info-circle"></i> Showing <?= count($participants) ?> participant(s)
                            </small>
                        </div>
                        <div class="d-flex gap-2">
                            <?= Html::a('<i class="fa fa-plus me-2"></i> Add More', 
                                ['create', 'meeting_id' => $meeting->id], 
                                ['class' => 'btn btn-submit btn-sm']
                            ) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
$(document).ready(function() {
    // Initialize tooltips
    $('[title]').tooltip({
        trigger: 'hover'
    });
    
    // Add hover effect to table rows
    $('table tbody tr').hover(
        function() {
            $(this).css('box-shadow', '0 2px 4px rgba(0,0,0,0.1)');
        },
        function() {
            $(this).css('box-shadow', 'none');
        }
    );
});
JS
);
?>