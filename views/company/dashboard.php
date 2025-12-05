<?php
/* @var $this yii\web\View */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Board Portal Dashboard';

// Use the real data passed from controller
$committeeStats = ['total' => 8]; // You can replace this with real data later
$departmentStats = ['active' => 6]; // You can replace this with real data later

// Committee performance - you can replace with real data later
$committeePerformance = [
    (object)['name' => 'Audit Committee', 'completion_rate' => 85],
    (object)['name' => 'Finance Committee', 'completion_rate' => 92],
    (object)['name' => 'HR Committee', 'completion_rate' => 78],
    (object)['name' => 'Safety Committee', 'completion_rate' => 65],
    (object)['name' => 'IT Committee', 'completion_rate' => 45],
    (object)['name' => 'Compliance Committee', 'completion_rate' => 88]
];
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
                    <h5 class="mb-2 text-dark font-weight-normal">Total Meetings</h5>
                    <h2 class="mb-4 text-dark font-weight-bold"><?= $meetingStats['total'] ?></h2>
                    <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-calendar-multiple icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">This Month</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= $meetingStats['monthly'] ?></h3>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="mb-2 text-dark font-weight-normal">Pending Resolutions</h5>
                    <h2 class="mb-4 text-dark font-weight-bold"><?= $resolutionStats['pending'] ?></h2>
                    <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-file-document icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">Require Action</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= $resolutionStats['urgent'] ?> Urgent</h3>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="mb-2 text-dark font-weight-normal">Active Tasks</h5>
                    <h2 class="mb-4 text-dark font-weight-bold"><?= $taskStats['active'] ?></h2>
                    <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-checkbox-marked-circle-outline icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">Completion Rate</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= $taskStats['completion_rate'] ?>%</h3>
                </div>
            </div>
        </div>
       <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
    <div class="card">
        <div class="card-body text-center">
            <h5 class="mb-2 text-dark font-weight-normal">Committees</h5>
            <h2 class="mb-4 text-dark font-weight-bold"><?= $committeeStats['total'] ?? 0 ?></h2>
            <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                <i class="mdi mdi-account-group icon-md absolute-center text-dark"></i>
            </div>
            <p class="mt-4 mb-0">Active Committees</p>
            <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= $committeeStats['active'] ?? 0 ?></h3>
            
            <!-- Progress and additional info -->
            <div class="mt-3">
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-success" 
                         role="progressbar" 
                         style="width: <?= ($committeeStats['total'] ?? 0) > 0 ? (($committeeStats['active'] ?? 0) / ($committeeStats['total'] ?? 1)) * 100 : 0 ?>%"
                         aria-valuenow="<?= $committeeStats['active'] ?? 0 ?>" 
                         aria-valuemin="0" 
                         aria-valuemax="<?= $committeeStats['total'] ?? 0 ?>">
                    </div>
                </div>
                <small class="text-muted">
                    <?= $committeeStats['active'] ?? 0 ?> of <?= $committeeStats['total'] ?? 0 ?> active
                </small>
            </div>
        </div>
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
                            <a href="<?= Url::to(['/meetings/create']) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-calendar-plus mr-2"></i>
                                Schedule Meeting
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/departments/create']) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-office-building mr-2"></i>
                                Add Department
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/resolution/create']) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-file-document-edit mr-2"></i>
                                Create Resolution
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/documents/create']) ?>" class="btn btn-primary btn-block p-3">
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
                                <a href="<?= Url::to(['/meetings']) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="list-wrapper">
                                <?php if (!empty($upcomingMeetings)): ?>
                                    <?php foreach ($upcomingMeetings as $meeting): ?>
                                        <div class="list-item border-bottom py-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?= Html::encode($meeting->title) ?></h6>
                                                    <p class="mb-1 text-muted small">
                                                        <i class="mdi mdi-calendar mr-1"></i>
                                                        <?= Yii::$app->formatter->asDatetime($meeting->start_time) ?>
                                                    </p>
                                                    <?php if ($meeting->location): ?>
                                                        <p class="mb-1 text-muted small">
                                                            <i class="mdi mdi-map-marker mr-1"></i>
                                                            <?= Html::encode($meeting->location) ?>
                                                        </p>
                                                    <?php endif; ?>
                                                    <span class="badge badge-primary">
                                                        <?= ucfirst($meeting->status) ?>
                                                    </span>
                                                </div>
                                                <a href="<?= Url::to(['/meetings/view', 'id' => $meeting->id]) ?>" class="btn btn-sm btn-outline-secondary">View</a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-3 text-muted">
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
                                <a href="<?= Url::to(['/action-item/index']) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="list-wrapper">
                                <?php if (!empty($pendingActions)): ?>
                                    <?php foreach ($pendingActions as $action): ?>
                                        <div class="list-item border-bottom py-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?= Html::encode($action->title ?? $action->description) ?></h6>
                                                    <?php if (isset($action->assigned_to)): ?>
                                                        <p class="mb-1 text-muted small">
                                                            <i class="mdi mdi-account mr-1"></i>
                                                            <?= Html::encode($action->assigned_to) ?>
                                                        </p>
                                                    <?php endif; ?>
                                                    <?php if (isset($action->due_date)): ?>
                                                        <p class="mb-1 text-muted small">
                                                            <i class="mdi mdi-clock-outline mr-1"></i>
                                                            Due: <?= Yii::$app->formatter->asDate($action->due_date) ?>
                                                        </p>
                                                    <?php endif; ?>
                                                    <?php if (isset($action->priority)): ?>
                                                        <span class="badge badge-<?= $action->priority === 'HIGH' ? 'danger' : ($action->priority === 'MEDIUM' ? 'warning' : 'secondary') ?>">
                                                            <?= $action->priority ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <a href="<?= Url::to(['/action-item/update', 'id' => $action->id]) ?>" class="btn btn-sm btn-outline-primary">Update</a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-3 text-muted">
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
                            switch ($meeting->status) {
                                case 'scheduled':
                                    $alertClass = 'alert-info';
                                    break;
                                case 'created':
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
                                    <strong><?= Yii::$app->formatter->asDate($meeting->start_time, 'php:d M') ?></strong> - 
                                    <?= Html::encode($meeting->title) ?> 
                                    <?php if ($meeting->status !== 'scheduled'): ?>
                                        <em>(<?= ucfirst($meeting->status) ?>)</em>
                                    <?php endif; ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-secondary py-2 mb-1">
                            No upcoming meetings
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="mt-3">
            <a href="<?= Url::to(['/meetings']) ?>" class="btn btn-outline-primary btn-block">View All Meetings</a>
        </div>
    </div>
</div>


            <!-- Resolution Status -->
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
                                <span class="badge badge-warning">Pending</span>
                                <h5 class="mt-1"><?= $resolutionStats['pending'] ?></h5>
                            </div>
                            <div class="col-4">
                                <span class="badge badge-danger">Rejected</span>
                                <h5 class="mt-1"><?= $resolutionStats['rejected'] ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Committee Performance -->
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Committee Performance</h4>
                    <div class="list-wrapper">
                        <?php foreach ($committeePerformance as $committee): ?>
                            <div class="list-item border-bottom py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-medium"><?= Html::encode($committee->name) ?></span>
                                    <div class="progress" style="width: 100px; height: 8px;">
                                        <div class="progress-bar bg-<?= $committee->completion_rate >= 80 ? 'success' : ($committee->completion_rate >= 50 ? 'warning' : 'danger') ?>" 
                                             role="progressbar" 
                                             style="width: <?= $committee->completion_rate ?>%">
                                        </div>
                                    </div>
                                    <small class="text-muted font-weight-bold"><?= $committee->completion_rate ?>%</small>
                                </div>
                            </div>
                        <?php endforeach; ?>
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
                        <a href="<?= Url::to(['/documents']) ?>" class="btn btn-sm btn-outline-primary">View All</a>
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
            <tr>
                <td>
                    <i class="mdi mdi-file-<?= $document->document_type === 'pdf' ? 'pdf' : ($document->document_type === 'word' ? 'word' : ($document->document_type === 'excel' ? 'excel' : 'file')) ?> mr-2 text-<?= $document->document_type === 'pdf' ? 'danger' : ($document->document_type === 'word' ? 'primary' : ($document->document_type === 'excel' ? 'success' : 'secondary')) ?>"></i>
                    <?= Html::encode($document->file_name) ?>
                </td>
                <td>
                    <span class="badge badge-<?= $document->document_type === 'pdf' ? 'danger' : ($document->document_type === 'word' ? 'primary' : ($document->document_type === 'excel' ? 'success' : 'secondary')) ?>">
                        <?= strtoupper($document->document_type) ?>
                    </span>
                </td>
                <td><?= Html::encode($document->meeting->title ?? '-') ?></td>
                <td><?= Yii::$app->formatter->asRelativeTime($document->created_at) ?></td>
                <td>
                    <?php if (!empty($document->file_path)): ?>
                        <!-- Download Button -->
                        <a href="<?= Yii::$app->urlManager->createUrl(['documents/download', 'id' => $document->id]) ?>" 
                           class="btn btn-sm btn-outline-primary" 
                           title="Download Document"
                           data-pjax="0">
                            <i class="mdi mdi-download"></i>
                        </a>
                        
                        <!-- View Button - Only for PDFs and Images -->
                        <?php if (in_array(strtolower($document->file_type), ['pdf', 'jpg', 'jpeg', 'png', 'gif'])): ?>
                            <a href="<?= Yii::$app->urlManager->createUrl(['documents/view-file', 'id' => $document->id]) ?>" 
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
                        <button class="btn btn-sm btn-outline-warning" 
                                title="File Info: <?= Html::encode($document->file_name) ?>\nSize: <?= Yii::$app->formatter->asShortSize($document->file_size) ?>\nType: <?= strtoupper($document->file_type) ?>"
                                onclick="alert('File: <?= Html::encode($document->file_name) ?>\nSize: <?= Yii::$app->formatter->asShortSize($document->file_size) ?>\nType: <?= strtoupper($document->file_type) ?>')">
                            <i class="mdi mdi-information"></i>
                        </button>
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
                <small><?= Html::a('Upload your first document', ['/documents/create'], ['class' => 'text-primary']) ?></small>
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
// Resolution chart
var ctx = document.getElementById('resolutionChart').getContext('2d');
var resolutionChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Approved', 'Pending', 'Rejected'],
        datasets: [{
            data: [{$resolutionStats['approved']}, {$resolutionStats['pending']}, {$resolutionStats['rejected']}],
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

// Close banner
$('#bannerClose').click(function() {
    $('#proBanner').slideUp();
});

// Add some interactivity
$('.list-item').hover(
    function() {
        $(this).css('background-color', '#f8f9fa');
    },
    function() {
        $(this).css('background-color', '');
    }
);
JS
);
?>