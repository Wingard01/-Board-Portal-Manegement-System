<?php
/* @var $this yii\web\View */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Board Portal Dashboard';

// Set defaults for all variables to prevent errors
$companyId = $companyId ?? null;
$userRole = $userRole ?? 'User';
$meetingStats = $meetingStats ?? ['total' => 0, 'monthly' => 0];
$resolutionStats = $resolutionStats ?? ['proposed' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0, 'urgent' => 0];
$taskStats = $taskStats ?? ['active' => 0, 'completion_rate' => 0];
$committeeStats = $committeeStats ?? ['total' => 0, 'active' => 0];
$departmentStats = $departmentStats ?? ['active' => 0, 'total' => 0];
$upcomingMeetings = $upcomingMeetings ?? [];
$meetings = $meetings ?? [];
$pendingActions = $pendingActions ?? [];
$recentDocuments = $recentDocuments ?? [];
$committeePerformance = $committeePerformance ?? [];

$user = Yii::$app->user->identity;
$userName = $user ? $user->username : 'Guest';

// For JavaScript chart
$proposedCount = $resolutionStats['proposed'] ?? 0;
$approvedCount = $resolutionStats['approved'] ?? 0;
$rejectedCount = $resolutionStats['rejected'] ?? 0;
?>
<div class="site-index">
    <div class="row" id="proBanner">
        <div class="col-12">
            <div id="bannerClose"></div>
        </div>
    </div>
    
    <!-- Quick Stats Row -->
    <div class="row">
     <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
    <div class="card">
        <div class="card-body text-center">
            
            <!-- Title Section -->
            <h5 class="mb-3 text-dark font-weight-normal">Total Meetings</h5>
            
            <!-- Main Stat -->
            <h2 class="mb-5 text-dark font-weight-bold">
                <?= $meetingStats['total'] ?>
            </h2>
            
            <!-- Icon Section -->
            <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent mb-4">
                <i class="mdi mdi-calendar-multiple icon-md absolute-center text-dark"></i>
            </div>
            
            <!-- Subtitle -->
            <p class="mt-4 mb-2">This Month</p>
            <br>
            
            <!-- Monthly Stat -->
            <h3 class="mb-0 font-weight-bold text-dark">
                <?= $meetingStats['monthly'] ?>
            </h3>
            
        </div>
    </div>
</div>

<div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
    <div class="card">
        <div class="card-body text-center">
            
            <!-- Title Section -->
            <h5 class="mb-3 text-dark font-weight-normal">Committees</h5>
            
            <!-- Main Stat -->
            <h2 class="mb-5 text-dark font-weight-bold">
                <?= $committeeStats['total'] ?? 0 ?>
            </h2>
            
            <!-- Icon Section -->
            <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent mb-4">
                <i class="mdi mdi-account-group icon-md absolute-center text-dark"></i>
            </div>
            
            <!-- Subtitle -->
            <p class="mt-4 mb-2">Active Committees</p>
            
            <!-- Active Committees Stat -->
            <h3 class="mb-0 font-weight-bold text-dark">
                <?= $committeeStats['active'] ?? 0 ?>
            </h3>
            
         <!--    <!-- Progress Bar Section ->
            <div class="mt-3">
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-success" 
                         role="progressbar" 
                         style="width: < ?= ($committeeStats['total'] ?? 0) > 0 ? (($committeeStats['active'] ?? 0) / ($committeeStats['total'] ?? 1)) * 100 : 0 ?>%"
                         aria-valuenow="< ?= $committeeStats['active'] ?? 0 ?>" 
                         aria-valuemin="0" 
                         aria-valuemax="< ?= $committeeStats['total'] ?? 0 ?>">
                    </div>
                </div>
                <small class="text-muted">
                    < ?= $committeeStats['active'] ?? 0 ?> of < ?= $committeeStats['total'] ?? 0 ?> active
                </small>
            </div> -->
            
        </div>
    </div>
</div>
   <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
    <div class="card">
        <div class="card-body text-center">
            
            <!-- Title Section -->
            <h5 class="mb-3 text-dark font-weight-normal">Active Tasks</h5>
            
            <!-- Main Stat -->
            <h2 class="mb-5 text-dark font-weight-bold">
                <?= $taskStats['active'] ?>
            </h2>
            
            <!-- Icon Section -->
            <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent mb-4">
                <i class="mdi mdi-checkbox-marked-circle-outline icon-md absolute-center text-dark"></i>
            </div>
            
            <!-- Subtitle -->
            <p class="mt-4 mb-2">Completion Rate</p>
            
            <!-- Completion Rate Stat -->
            <h3 class="mb-0 font-weight-bold text-dark">
                <?= $taskStats['completion_rate'] ?>%
            </h3>
            
        </div>
    </div>
</div>
        
     <!-- Proposed Resolutions Card -->
<div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
    <div class="card">
        <div class="card-body text-center">
            
            <!-- Title Section -->
            <h5 class="mb-3 text-dark font-weight-normal">Proposed Resolutions</h5>
            
            <!-- Main Stat -->
            <h2 class="mb-5 text-dark font-weight-bold">
                <?= $resolutionStats['proposed'] ?>
            </h2>
            
            <!-- Icon Section -->
            <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent mb-4">
                <i class="mdi mdi-file-document icon-md absolute-center text-dark"></i>
            </div>
            
            <!-- Subtitle -->
            <p class="mt-4 mb-2">Require Action</p>
            
            <!-- Action Stat -->
            <h3 class="mb-0 font-weight-bold text-dark">
                <?= $resolutionStats['urgent'] ?> Urgent
            </h3>
            
            <!-- Conditional Pending Review -->
            <?php if (($resolutionStats['proposed'] ?? 0) > 0): ?>
                <div class="mt-3">
                    <small class="text-muted">
                        <?= $resolutionStats['proposed'] ?> pending review
                    </small>
                </div>
            <?php endif; ?>
            
        </div>
    </div>
</div>
        
    

    <!-- Main Dashboard Content -->
    <div class="row">
        <div class="col-md-8">
            <!-- Quick Actions Panel -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Quick Actions</h4>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/meetings/create', 'company_id' => $companyId]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-calendar-plus mr-2"></i>
                                Schedule Meeting
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/departments/add-department', 'company_id' => $companyId]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-office-building mr-2"></i>
                                Add Department
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/resolutions/create', 'company_id' => $companyId]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-file-document-edit mr-2"></i>
                                Create Resolution
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/documents/create', 'company_id' => $companyId]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-upload mr-2"></i>
                                Upload Document
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity & Meetings -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title mb-0">Upcoming Meetings</h4>
                                <a href="<?= Url::to(['/meetings', 'company_id' => $companyId]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="list-wrapper">
                                <?php if (!empty($upcomingMeetings)): ?>
                                    <?php foreach ($upcomingMeetings as $meeting): ?>
                                        <div class="list-item border-bottom py-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?= Html::encode($meeting->title ?? 'No Title') ?></h6>
                                                    <p class="mb-1 text-muted small">
                                                        <i class="mdi mdi-calendar mr-1"></i>
                                                        <?= Yii::$app->formatter->asDatetime($meeting->start_time ?? date('Y-m-d H:i:s')) ?>
                                                    </p>
                                                    <?php if ($meeting->location ?? false): ?>
                                                        <p class="mb-1 text-muted small">
                                                            <i class="mdi mdi-map-marker mr-1"></i>
                                                            <?= Html::encode($meeting->location) ?>
                                                        </p>
                                                    <?php endif; ?>
                                                    <span class="badge badge-<?= 
                                                        ($meeting->status ?? '') === 'scheduled' ? 'primary' : 
                                                        (($meeting->status ?? '') === 'completed' ? 'success' : 
                                                        (($meeting->status ?? '') === 'cancelled' ? 'danger' : 'secondary')) 
                                                    ?>">
                                                        <?= ucfirst($meeting->status ?? 'Unknown') ?>
                                                    </span>
                                                </div>
                                                <a href="<?= Url::to(['/meetings/view', 'id' => $meeting->id]) ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-3 text-muted">
                                        <i class="mdi mdi-calendar-blank mdi-24px d-block mb-2"></i>
                                        No upcoming meetings
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="card-title mb-0">Pending Actions</h4>
                                <a href="<?= Url::to(['/action-items/index', 'company_id' => $companyId]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="list-wrapper">
                                <?php if (!empty($pendingActions)): ?>
                                    <?php foreach ($pendingActions as $action): ?>
                                        <div class="list-item border-bottom py-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?= Html::encode($action->title ?? $action->description ?? 'No Title') ?></h6>
                                                    <?php if ($action->assigned_to ?? false): ?>
                                                        <p class="mb-1 text-muted small">
                                                            <i class="mdi mdi-account mr-1"></i>
                                                            <?= Html::encode($action->assigned_to) ?>
                                                        </p>
                                                    <?php endif; ?>
                                                    <?php if ($action->due_date ?? false): ?>
                                                        <p class="mb-1 text-muted small">
                                                            <i class="mdi mdi-clock-outline mr-1"></i>
                                                            Due: <?= Yii::$app->formatter->asDate($action->due_date) ?>
                                                        </p>
                                                    <?php endif; ?>
                                                    <?php if ($action->priority ?? false): ?>
                                                        <span class="badge badge-<?= 
                                                            strtoupper($action->priority) === 'HIGH' ? 'danger' : 
                                                            (strtoupper($action->priority) === 'MEDIUM' ? 'warning' : 'secondary') 
                                                        ?>">
                                                            <?= $action->priority ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <a href="<?= Url::to(['/action-items/update', 'id' => $action->id]) ?>" class="btn btn-sm btn-outline-primary">Update</a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-3 text-muted">
                                        <i class="mdi mdi-check-circle-outline mdi-24px d-block mb-2"></i>
                                        No pending actions
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar - Quick Stats & Calendar -->
        <div class="col-md-4">
            <!-- Calendar Widget -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Meeting Calendar</h4>
                    <div class="text-center p-3 border rounded bg-light">
                        <h5 class="text-primary"><?= date('F Y') ?></h5>
                        <div class="row text-center mt-3">
                            <?php if (!empty($meetings)): ?>
                                <?php foreach ($meetings as $meeting): ?>
                                    <?php
                                        // Set alert color based on meeting status
                                        $alertClass = 'alert-secondary';
                                        switch ($meeting->status ?? '') {
                                            case 'scheduled':
                                                $alertClass = 'alert-info';
                                                break;
                                            case 'created':
                                            case 'completed':
                                                $alertClass = 'alert-success';
                                                break;
                                            case 'cancelled':
                                                $alertClass = 'alert-danger';
                                                break;
                                            default:
                                                $alertClass = 'alert-secondary';
                                        }
                                    ?>
                                    <div class="col-12 mb-2">
                                        <div class="alert <?= $alertClass ?> py-2 mb-1">
                                            <small>
                                                <strong><?= Yii::$app->formatter->asDate($meeting->start_time ?? date('Y-m-d H:i:s'), 'php:d M') ?></strong> - 
                                                <?= Html::encode($meeting->title ?? 'Meeting') ?> 
                                                <?php if (($meeting->status ?? '') !== 'scheduled'): ?>
                                                    <em>(<?= ucfirst($meeting->status ?? 'Unknown') ?>)</em>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <div class="alert alert-secondary py-2 mb-1">
                                        <i class="mdi mdi-calendar-blank mr-1"></i>
                                        No meetings this month
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?= Url::to(['/meetings', 'company_id' => $companyId]) ?>" class="btn btn-outline-primary btn-block">View All Meetings</a>
                    </div>
                </div>
            </div>

 <!--            <!-- Resolution Status ->
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Resolution Status</h4>
                    <div class="text-center">
                        <canvas id="resolutionChart" height="200"></canvas>
                    </div>
                    <div class="mt-3 text-center">
                        <div class="row">
                            <div class="col-4">
                                <span class="badge badge-success">Approved</span>
                                <h5 class="mt-1"><?= $resolutionStats['approved'] ?></h5>
                            </div>
                            <div class="col-4">
                                <span class="badge badge-warning">Proposed</span>
                                <h5 class="mt-1"><?= $resolutionStats['proposed'] ?></h5>
                            </div>
                            <div class="col-4">
                                <span class="badge badge-danger">Rejected</span>
                                <h5 class="mt-1"><?= $resolutionStats['rejected'] ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
 -->
            <!-- Committee Performance -->
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Committee Performance</h4>
                    <div class="list-wrapper">
                        <?php if (!empty($committeePerformance)): ?>
                            <?php foreach ($committeePerformance as $committee): ?>
                                <div class="list-item border-bottom py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="font-weight-medium"><?= Html::encode($committee->name ?? 'Unknown') ?></span>
                                        <div class="progress" style="width: 100px; height: 8px;">
                                            <div class="progress-bar bg-<?= 
                                                ($committee->completion_rate ?? 0) >= 80 ? 'success' : 
                                                (($committee->completion_rate ?? 0) >= 50 ? 'warning' : 'danger') 
                                            ?>" 
                                                 role="progressbar" 
                                                 style="width: <?= min(100, $committee->completion_rate ?? 0) ?>%">
                                            </div>
                                        </div>
                                        <small class="text-muted font-weight-bold"><?= number_format($committee->completion_rate ?? 0, 1) ?>%</small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-3 text-muted">
                                <i class="mdi mdi-chart-line mdi-24px d-block mb-2"></i>
                                No performance data available for committees
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Documents -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title mb-0">Recent Documents</h4>
                        <a href="<?= Url::to(['/documents', 'company_id' => $companyId]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Document Name</th>
                                    <th>Type</th>
                                    <th>Meeting</th>
                                    <th>Uploaded</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recentDocuments)): ?>
                                    <?php foreach ($recentDocuments as $document): ?>
                                        <?php
                                            // Determine file icon and color based on file extension or document_type
                                            if (isset($document->document_type)) {
                                                // Use document_type if available
                                                $docType = strtolower($document->document_type);
                                                if ($docType === 'pdf') {
                                                    $icon = 'file-pdf';
                                                    $color = 'danger';
                                                } elseif ($docType === 'word') {
                                                    $icon = 'file-word';
                                                    $color = 'primary';
                                                } elseif ($docType === 'excel') {
                                                    $icon = 'file-excel';
                                                    $color = 'success';
                                                } else {
                                                    $icon = 'file';
                                                    $color = 'secondary';
                                                }
                                                $displayType = strtoupper($docType);
                                            } else {
                                                // Fallback to file extension
                                                $fileExtension = strtolower(pathinfo($document->file_name ?? '', PATHINFO_EXTENSION));
                                                $icon = 'file';
                                                $color = 'secondary';
                                                
                                                if (in_array($fileExtension, ['pdf'])) {
                                                    $icon = 'file-pdf';
                                                    $color = 'danger';
                                                } elseif (in_array($fileExtension, ['doc', 'docx'])) {
                                                    $icon = 'file-word';
                                                    $color = 'primary';
                                                } elseif (in_array($fileExtension, ['xls', 'xlsx', 'csv'])) {
                                                    $icon = 'file-excel';
                                                    $color = 'success';
                                                } elseif (in_array($fileExtension, ['ppt', 'pptx'])) {
                                                    $icon = 'file-powerpoint';
                                                    $color = 'warning';
                                                } elseif (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
                                                    $icon = 'file-image';
                                                    $color = 'info';
                                                }
                                                $displayType = strtoupper($fileExtension ?: 'FILE');
                                            }
                                        ?>
                                        <tr>
                                            <td>
                                                <i class="mdi mdi-<?= $icon ?> mr-2 text-<?= $color ?>"></i>
                                                <?= Html::encode($document->file_name ?? 'Unknown File') ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?= $color ?>">
                                                    <?= $displayType ?>
                                                </span>
                                            </td>
                                            <td><?= Html::encode($document->meeting->title ?? '-') ?></td>
                                            <td><?= Yii::$app->formatter->asRelativeTime($document->created_at ?? time()) ?></td>
                                            <td>
                                                <?php if ($document->file_path ?? false): ?>
                                                    <!-- Download Button -->
                                                    <a href="<?= Url::to(['documents/download', 'id' => $document->id]) ?>" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="Download Document"
                                                       data-pjax="0">
                                                        <i class="mdi mdi-download"></i>
                                                    </a>
                                                    
                                                    <!-- View Button - Only for PDFs and Images -->
                                                    <?php 
                                                    $fileType = isset($document->file_type) ? strtolower($document->file_type) : 
                                                               (isset($document->document_type) ? strtolower($document->document_type) : 
                                                               strtolower(pathinfo($document->file_name ?? '', PATHINFO_EXTENSION)));
                                                    ?>
                                                    <?php if (in_array($fileType, ['pdf', 'jpg', 'jpeg', 'png', 'gif'])): ?>
                                                        <a href="<?= Url::to(['documents/view-file', 'id' => $document->id]) ?>" 
                                                           target="_blank" 
                                                           class="btn btn-sm btn-outline-info"
                                                           title="View Document"
                                                           data-pjax="0">
                                                            <i class="mdi mdi-eye"></i>
                                                        </a>
                                                    <?php else: ?>
                                                        <!-- For non-viewable files, show disabled view button -->
                                                        <button class="btn btn-sm btn-outline-secondary" disabled title="Preview not available for this file type">
                                                            <i class="mdi mdi-eye-off"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                    <!-- Quick Info Button -->
                                                    <?php if (isset($document->file_size)): ?>
                                                        <button class="btn btn-sm btn-outline-warning" 
                                                                title="File Info: <?= Html::encode($document->file_name) ?>\nSize: <?= Yii::$app->formatter->asShortSize($document->file_size) ?>\nType: <?= strtoupper($displayType) ?>"
                                                                onclick="alert('File: <?= Html::encode($document->file_name) ?>\nSize: <?= Yii::$app->formatter->asShortSize($document->file_size) ?>\nType: <?= strtoupper($displayType) ?>')">
                                                            <i class="mdi mdi-information"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">No file available</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="mdi mdi-file-document-off mdi-24px d-block mb-2"></i>
                                            No documents uploaded yet.
                                            <br>
                                            <small><?= Html::a('Upload your first document', ['/documents/create', 'company_id' => $companyId], ['class' => 'text-primary']) ?></small>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// JavaScript for dashboard functionality
$this->registerJs(<<<JS
// Resolution chart - Updated to show Proposed instead of Pending
var ctx = document.getElementById('resolutionChart').getContext('2d');
var resolutionChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Approved', 'Proposed', 'Rejected'],
        datasets: [{
            data: [{$approvedCount}, {$proposedCount}, {$rejectedCount}],
            backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: {
            display: false
        },
        cutoutPercentage: 70
    }
});

// Add hover effects
$('.list-item').hover(
    function() {
        $(this).css('background-color', '#f8f9fa');
        $(this).addClass('shadow-sm');
    },
    function() {
        $(this).css('background-color', '');
        $(this).removeClass('shadow-sm');
    }
);

// Card hover effects
$('.card').hover(
    function() {
        $(this).addClass('shadow');
        $(this).css('transform', 'translateY(-5px)');
    },
    function() {
        $(this).removeClass('shadow');
        $(this).css('transform', 'translateY(0)');
    }
);

// Auto-refresh dashboard every 5 minutes
setTimeout(function() {
    location.reload();
}, 300000);

// Initialize tooltips
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
JS
);

// Add CSS for better visuals
$this->registerCss(<<<CSS
.dashboard-progress {
    height: 80px;
    margin: 10px 0;
}

.absolute-center {
    position: absolute;
}

.item-parent {
    position: relative;
}

.card {
    transition: transform 0.3s, box-shadow 0.3s;
    margin-bottom: 20px;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.list-item {
    transition: all 0.3s;
    cursor: pointer;
}

.list-item:hover {
    background-color: #f8f9fa;
}

.progress {
    border-radius: 10px;
}

.progress-bar {
    border-radius: 10px;
}

.badge {
    font-size: 0.8em;
    padding: 0.3em 0.6em;
}

.table td, .table th {
    vertical-align: middle;
}

.shadow {
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}

.shadow-sm {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
}
CSS
);
?>