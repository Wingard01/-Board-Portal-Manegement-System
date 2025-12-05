<?php
/**
 * BRANCH DASHBOARD
 * Copy this file to: views/branch/dashboard.php
 */

/* @var $this yii\web\View */
/* @var $branch app\models\Company */
/* @var $stats array */
/* @var $meetingStats array */
/* @var $taskStats array */
/* @var $performanceMetrics array */
/* @var $upcomingMeetings array */
/* @var $pendingActions array */
/* @var $recentActivities array */
/* @var $recentDocuments array */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = $branch->name . ' - Branch Dashboard';

// Get parent company and group info
$company = $branch->parent ?? null;
$group = $company ? ($company->group ?? null) : null;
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
                    <h5 class="mb-2 text-dark font-weight-normal">Active Clients</h5>
                    <h2 class="mb-4 text-dark font-weight-bold"><?= isset($stats['active_clients']) ? $stats['active_clients'] : 0 ?></h2>
                    <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-account-multiple icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">This Month</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= isset($stats['new_clients_monthly']) ? $stats['new_clients_monthly'] : 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="mb-2 text-dark font-weight-normal">Team Members</h5>
                    <h2 class="mb-4 text-dark font-weight-bold"><?= isset($stats['team_members']) ? $stats['team_members'] : 0 ?></h2>
                    <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-account-group icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">Departments</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= isset($stats['department_count']) ? $stats['department_count'] : 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="mb-2 text-dark font-weight-normal">Meetings</h5>
                    <h2 class="mb-4 text-dark font-weight-bold"><?= isset($meetingStats['total']) ? $meetingStats['total'] : 0 ?></h2>
                    <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-calendar-multiple icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">This Month</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= isset($meetingStats['monthly']) ? $meetingStats['monthly'] : 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="mb-2 text-dark font-weight-normal">Active Tasks</h5>
                    <h2 class="mb-4 text-dark font-weight-bold"><?= isset($taskStats['active']) ? $taskStats['active'] : 0 ?></h2>
                    <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-checkbox-marked-circle-outline icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">Completion Rate</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= isset($taskStats['completion_rate']) ? $taskStats['completion_rate'] : 0 ?>%</h3>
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
                            <a href="<?= Url::to(['/meetings/create', 'branch_id' => $branch->id]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-calendar-plus mr-2"></i>
                                Schedule Meeting
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/tasks/create', 'branch_id' => $branch->id]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-checkbox-marked-circle-outline mr-2"></i>
                                Create Task
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/reports/branch', 'id' => $branch->id]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-file-chart mr-2"></i>
                                Generate Report
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/team/manage', 'branch_id' => $branch->id]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-account-multiple-plus mr-2"></i>
                                Manage Team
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
                                <a href="<?= Url::to(['/meetings', 'branch_id' => $branch->id]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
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
                                                    <?php if (isset($meeting->location)): ?>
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
                                <a href="<?= Url::to(['/action-item/index', 'branch_id' => $branch->id]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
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

            <!-- Branch Performance Metrics -->
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Branch Performance</h4>
                    <div class="list-wrapper">
                        <?php if (!empty($performanceMetrics)): ?>
                            <?php foreach ($performanceMetrics as $metric): ?>
                                <div class="list-item border-bottom py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="font-weight-medium"><?= Html::encode($metric['name']) ?></span>
                                        <div class="progress" style="width: 100px; height: 8px;">
                                            <div class="progress-bar bg-<?= $metric['value'] >= 80 ? 'success' : ($metric['value'] >= 50 ? 'warning' : 'danger') ?>" 
                                                 role="progressbar" 
                                                 style="width: <?= $metric['value'] ?>%">
                                            </div>
                                        </div>
                                        <small class="text-muted font-weight-bold"><?= $metric['value'] ?>%</small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="list-item border-bottom py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-medium">Operational Efficiency</span>
                                    <div class="progress" style="width: 100px; height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 85%"></div>
                                    </div>
                                    <small class="text-muted font-weight-bold">85%</small>
                                </div>
                            </div>
                            <div class="list-item border-bottom py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-medium">Task Completion</span>
                                    <div class="progress" style="width: 100px; height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= isset($taskStats['completion_rate']) ? $taskStats['completion_rate'] : 78 ?>%"></div>
                                    </div>
                                    <small class="text-muted font-weight-bold"><?= isset($taskStats['completion_rate']) ? $taskStats['completion_rate'] : 78 ?>%</small>
                                </div>
                            </div>
                            <div class="list-item border-bottom py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-medium">Client Satisfaction</span>
                                    <div class="progress" style="width: 100px; height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 92%"></div>
                                    </div>
                                    <small class="text-muted font-weight-bold">92%</small>
                                </div>
                            </div>
                            <div class="list-item py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-medium">Meeting Attendance</span>
                                    <div class="progress" style="width: 100px; height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 88%"></div>
                                    </div>
                                    <small class="text-muted font-weight-bold">88%</small>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="col-md-4">
            <!-- Meeting Calendar -->
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Meeting Calendar</h4>
                    <div class="text-center p-3 border rounded bg-light">
                        <h5 class="text-primary"><?= date('F Y') ?></h5>
                        <div class="row text-center mt-3">
                            <?php if (!empty($upcomingMeetings)): ?>
                                <?php foreach (array_slice($upcomingMeetings, 0, 5) as $meeting): ?>
                                    <div class="col-12 mb-2">
                                        <div class="alert alert-info py-2 mb-1">
                                            <small>
                                                <strong><?= Yii::$app->formatter->asDate($meeting->start_time, 'php:d M') ?></strong> - 
                                                <?= Html::encode($meeting->title) ?>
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
                        <a href="<?= Url::to(['/meetings', 'branch_id' => $branch->id]) ?>" class="btn btn-outline-primary btn-block">View All Meetings</a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Recent Activity</h4>
                    <div class="list-wrapper">
                        <?php if (!empty($recentActivities)): ?>
                            <?php foreach ($recentActivities as $activity): ?>
                                <div class="list-item border-bottom py-3">
                                    <small class="text-muted"><?= isset($activity->created_at) ? Yii::$app->formatter->asRelativeTime($activity->created_at) : 'Recently' ?></small>
                                    <h6 class="mb-1"><?= Html::encode($activity->title) ?></h6>
                                    <p class="text-muted small mb-0"><?= Html::encode($activity->description) ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="list-item border-bottom py-3">
                                <small class="text-muted">2 hours ago</small>
                                <h6 class="mb-1">Meeting Completed</h6>
                                <p class="text-muted small mb-0">Branch operations review concluded</p>
                            </div>
                            <div class="list-item border-bottom py-3">
                                <small class="text-muted">5 hours ago</small>
                                <h6 class="mb-1">Task Assigned</h6>
                                <p class="text-muted small mb-0">New task assigned to team</p>
                            </div>
                            <div class="list-item py-3">
                                <small class="text-muted">1 day ago</small>
                                <h6 class="mb-1">Report Generated</h6>
                                <p class="text-muted small mb-0">Weekly performance report published</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Quick Links</h4>
                    <div class="list-wrapper">
                        <a href="<?= Url::to(['/analytics/branch', 'id' => $branch->id]) ?>" class="list-item border-bottom py-2 d-block text-dark">
                            <i class="mdi mdi-chart-line mr-2 text-primary"></i>
                            Branch Analytics
                        </a>
                        <a href="<?= Url::to(['/team/index', 'branch_id' => $branch->id]) ?>" class="list-item border-bottom py-2 d-block text-dark">
                            <i class="mdi mdi-account-group mr-2 text-primary"></i>
                            Team Directory
                        </a>
                        <a href="<?= Url::to(['/documents/index', 'branch_id' => $branch->id]) ?>" class="list-item border-bottom py-2 d-block text-dark">
                            <i class="mdi mdi-folder-open mr-2 text-primary"></i>
                            Documents
                        </a>
                        <a href="<?= Url::to(['/branch/settings', 'id' => $branch->id]) ?>" class="list-item py-2 d-block text-dark">
                            <i class="mdi mdi-cog mr-2 text-primary"></i>
                            Branch Settings
                        </a>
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
                        <a href="<?= Url::to(['/documents', 'branch_id' => $branch->id]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Document Name</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Uploaded</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recentDocuments)): ?>
                                    <?php foreach ($recentDocuments as $document): ?>
                                        <tr>
                                            <td>
                                                <i class="mdi mdi-file-<?= isset($document->document_type) && $document->document_type === 'pdf' ? 'pdf' : (isset($document->document_type) && $document->document_type === 'word' ? 'word' : (isset($document->document_type) && $document->document_type === 'excel' ? 'excel' : 'file')) ?> mr-2 text-<?= isset($document->document_type) && $document->document_type === 'pdf' ? 'danger' : (isset($document->document_type) && $document->document_type === 'word' ? 'primary' : (isset($document->document_type) && $document->document_type === 'excel' ? 'success' : 'secondary')) ?>"></i>
                                                <?= Html::encode($document->file_name) ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?= isset($document->document_type) && $document->document_type === 'pdf' ? 'danger' : (isset($document->document_type) && $document->document_type === 'word' ? 'primary' : (isset($document->document_type) && $document->document_type === 'excel' ? 'success' : 'secondary')) ?>">
                                                    <?= strtoupper($document->document_type ?? 'FILE') ?>
                                                </span>
                                            </td>
                                            <td><?= Html::encode($document->category ?? 'General') ?></td>
                                            <td><?= Yii::$app->formatter->asRelativeTime($document->created_at) ?></td>
                                            <td>
                                                <?php if (!empty($document->file_path)): ?>
                                                    <a href="<?= Yii::$app->urlManager->createUrl(['documents/download', 'id' => $document->id]) ?>" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="Download Document"
                                                       data-pjax="0">
                                                        <i class="mdi mdi-download"></i>
                                                    </a>
                                                    <?php if (isset($document->file_type) && in_array(strtolower($document->file_type), ['pdf', 'jpg', 'jpeg', 'png', 'gif'])): ?>
                                                        <a href="<?= Yii::$app->urlManager->createUrl(['documents/view-file', 'id' => $document->id]) ?>" 
                                                           target="_blank" 
                                                           class="btn btn-sm btn-outline-info"
                                                           title="View Document"
                                                           data-pjax="0">
                                                            <i class="mdi mdi-eye"></i>
                                                        </a>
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
                                            <small><?= Html::a('Upload your first document', ['/documents/create', 'branch_id' => $branch->id], ['class' => 'text-primary']) ?></small>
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
$this->registerJs(<<<JS
// Add hover effects
$('.list-item').hover(
    function() {
        $(this).css('background-color', '#f8f9fa');
    },
    function() {
        $(this).css('background-color', '');
    }
);

// Close banner
$('#bannerClose').click(function() {
    $('#proBanner').slideUp();
});
JS
);
?>

