<?php
/**
 * GROUP DASHBOARD
 * Copy this section to: views/group/dashboard.php
 */

/* @var $this yii\web\View */
/* @var $group app\models\Group */
/* @var $stats array */
/* @var $meetingStats array */
/* @var $resolutionStats array */
/* @var $taskStats array */
/* @var $committeeStats array */
/* @var $companies array */
/* @var $committeePerformance array */
/* @var $upcomingMeetings array */
/* @var $pendingActions array */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = $group->name . ' - Group Dashboard';

// Prepare data for JavaScript chart
$approved = isset($resolutionStats['approved']) ? $resolutionStats['approved'] : 0;
$pending = isset($resolutionStats['pending']) ? $resolutionStats['pending'] : 0;
$rejected = isset($resolutionStats['rejected']) ? $resolutionStats['rejected'] : 0;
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
                    <h5 class="mb-2 text-dark font-weight-normal">Companies</h5>
                    <h2 class="mb-4 text-dark font-weight-bold"><?= isset($stats['total_companies']) ? $stats['total_companies'] : 0 ?></h2>
                    <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-office-building icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">Total Branches</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= isset($stats['total_branches']) ? $stats['total_branches'] : 0 ?></h3>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="mb-2 text-dark font-weight-normal">Board Members</h5>
                    <h2 class="mb-4 text-dark font-weight-bold"><?= isset($stats['total_board_members']) ? $stats['total_board_members'] : 0 ?></h2>
                    <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-account-tie icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">All Companies</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= isset($stats['active_boards']) ? $stats['active_boards'] : 0 ?> Boards</h3>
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
                    <h5 class="mb-2 text-dark font-weight-normal">Pending Resolutions</h5>
                    <h2 class="mb-4 text-dark font-weight-bold"><?= isset($resolutionStats['pending']) ? $resolutionStats['pending'] : 0 ?></h2>
                    <div class="dashboard-progress dashboard-progress-1 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-file-document icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">Require Action</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= isset($resolutionStats['urgent']) ? $resolutionStats['urgent'] : 0 ?> Urgent</h3>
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
                            <a href="<?= Url::to(['/meetings/create', 'group_id' => $group->id]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-calendar-plus mr-2"></i>
                                Schedule Meeting
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/boards/create', 'group_id' => $group->id]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-account-multiple mr-2"></i>
                                Create Board
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/company/add-subsidiary-company', 'group_id' => $group->id]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-office-building-plus mr-2"></i>
                                Add Company
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/group/index', 'group_id' => $group->id]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-sitemap mr-2"></i>
                                View Hierarchy
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Your Companies -->
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Your Companies</h4>
                    <div class="list-wrapper">
                        <?php if (!empty($companies)): ?>
                            <?php foreach ($companies as $company): ?>
                                <div class="list-item border-bottom py-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 font-weight-bold">
                                                <?= Html::encode(isset($company['name']) ? $company['name'] : 'Unknown Company') ?>
                                                <span class="badge badge-success ml-2"><?= isset($company['status']) ? $company['status'] : 'Active' ?></span>
                                            </h6>
                                            <p class="mb-2 text-muted small">
                                                <i class="mdi mdi-office-building mr-1"></i>
                                                <strong>Branches:</strong> <?= isset($company['subsidiaries']) ? count($company['subsidiaries']) : 0 ?>
                                            </p>
                                            <div>
                                                <?= Html::a('<i class="mdi mdi-view-dashboard"></i> Dashboard', 
                                                    ['company/dashboard', 'id' => isset($company['id']) ? $company['id'] : ''], 
                                                    ['class' => 'btn btn-sm btn-primary mr-2']) ?>
                                                <?= Html::a('<i class="mdi mdi-account-group"></i> Board', 
                                                    ['boards/index', 'company_id' => isset($company['id']) ? $company['id'] : ''], 
                                                    ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-3 text-muted">
                                No companies in this group yet.
                            </div>
                        <?php endif; ?>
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
                                <a href="<?= Url::to(['/meetings', 'group_id' => $group->id]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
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
                                <a href="<?= Url::to(['/action-item/index', 'group_id' => $group->id]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="list-wrapper">
                                <?php if (!empty($pendingActions)): ?>
                                    <?php foreach ($pendingActions as $action): ?>
                                        <div class="list-item border-bottom py-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?= Html::encode(isset($action->title) ? $action->title : (isset($action->description) ? $action->description : 'Unknown Action')) ?></h6>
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

            <!-- Committee Performance -->
            <?php if (!empty($committeePerformance)): ?>
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Committee Performance</h4>
                    <div class="list-wrapper">
                        <?php foreach ($committeePerformance as $committee): ?>
                            <div class="list-item border-bottom py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="font-weight-medium">
                                        <?php 
                                        if (is_array($committee)) {
                                            echo Html::encode(isset($committee['name']) ? $committee['name'] : 'Unknown Committee');
                                        } else {
                                            echo Html::encode(isset($committee->name) ? $committee->name : 'Unknown Committee');
                                        }
                                        ?>
                                    </span>
                                    <div class="progress" style="width: 100px; height: 8px;">
                                        <?php 
                                        $completionRate = 0;
                                        if (is_array($committee)) {
                                            $completionRate = isset($committee['completion_rate']) ? $committee['completion_rate'] : 0;
                                        } else {
                                            $completionRate = isset($committee->completion_rate) ? $committee->completion_rate : 0;
                                        }
                                        $progressClass = $completionRate >= 80 ? 'success' : ($completionRate >= 50 ? 'warning' : 'danger');
                                        ?>
                                        <div class="progress-bar bg-<?= $progressClass ?>" 
                                             role="progressbar" 
                                             style="width: <?= $completionRate ?>%">
                                        </div>
                                    </div>
                                    <small class="text-muted font-weight-bold"><?= $completionRate ?>%</small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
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
                        <a href="<?= Url::to(['/meetings', 'group_id' => $group->id]) ?>" class="btn btn-outline-primary btn-block">View All Meetings</a>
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
                                <h5 class="mt-1"><?= $approved ?></h5>
                            </div>
                            <div class="col-4">
                                <span class="badge badge-warning">Pending</span>
                                <h5 class="mt-1"><?= $pending ?></h5>
                            </div>
                            <div class="col-4">
                                <span class="badge badge-danger">Rejected</span>
                                <h5 class="mt-1"><?= $rejected ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="card mt-4">
                <div class="card-body">
                    <h4 class="card-title mb-4">Quick Links</h4>
                    <div class="list-wrapper">
                        <a href="<?= Url::to(['analytics/group', 'group_id' => $group->id]) ?>" class="list-item border-bottom py-2 d-block text-dark">
                            <i class="mdi mdi-chart-bar mr-2 text-primary"></i>
                            Group Analytics
                        </a>
                        <a href="<?= Url::to(['reports/financial', 'group_id' => $group->id]) ?>" class="list-item border-bottom py-2 d-block text-dark">
                            <i class="mdi mdi-file-chart mr-2 text-primary"></i>
                            Financial Reports
                        </a>
                        <a href="<?= Url::to(['board-members/index', 'group_id' => $group->id]) ?>" class="list-item border-bottom py-2 d-block text-dark">
                            <i class="mdi mdi-account-group mr-2 text-primary"></i>
                            Board Members
                        </a>
                        <a href="<?= Url::to(['documents/index', 'group_id' => $group->id]) ?>" class="list-item py-2 d-block text-dark">
                            <i class="mdi mdi-folder-open mr-2 text-primary"></i>
                            Documents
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
                        <a href="<?= Url::to(['/documents', 'group_id' => $group->id]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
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
                                                    <a href="<?= Yii::$app->urlManager->createUrl(['documents/download', 'id' => $document->id]) ?>" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       title="Download Document"
                                                       data-pjax="0">
                                                        <i class="mdi mdi-download"></i>
                                                    </a>
                                                    <?php if (in_array(strtolower($document->file_type), ['pdf', 'jpg', 'jpeg', 'png', 'gif'])): ?>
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
                                            <small><?= Html::a('Upload your first document', ['/documents/create', 'group_id' => $group->id], ['class' => 'text-primary']) ?></small>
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
            data: [{$approved}, {$pending}, {$rejected}],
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

// Add hover effects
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