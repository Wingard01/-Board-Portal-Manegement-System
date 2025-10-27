<?php
/* @var $this yii\web\View */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Board Portal Dashboard';

// Dummy Data Arrays
$meetingStats = ['total' => 47, 'monthly' => 8];
$resolutionStats = ['pending' => 12, 'urgent' => 3, 'approved' => 28, 'rejected' => 5];
$taskStats = ['active' => 18, 'completion_rate' => 65];
$committeeStats = ['total' => 8];
$departmentStats = ['active' => 6];

$upcomingMeetings = [
    (object)[
        'id' => 1,
        'title' => 'Quarterly Board Meeting - Q1 2024',
        'meeting_date' => '2024-03-15 14:00:00',
        'type' => 'BOARD',
        'location' => 'Board Room A'
    ],
    (object)[
        'id' => 2,
        'title' => 'Audit Committee Review',
        'meeting_date' => '2024-03-18 10:00:00',
        'type' => 'COMMITTEE',
        'location' => 'Conference Room B'
    ],
    (object)[
        'id' => 3,
        'title' => 'Annual General Meeting 2024',
        'meeting_date' => '2024-03-25 09:00:00',
        'type' => 'AGM',
        'location' => 'Main Auditorium'
    ],
    (object)[
        'id' => 4,
        'title' => 'Finance Committee Budget Review',
        'meeting_date' => '2024-03-20 11:00:00',
        'type' => 'COMMITTEE',
        'location' => 'Finance Dept. Room'
    ]
];

$pendingActions = [
    (object)[
        'id' => 1,
        'title' => 'Review Financial Q4 Reports',
        'due_date' => '2024-03-12',
        'priority' => 'HIGH',
        'assigned_to' => 'Finance Committee'
    ],
    (object)[
        'id' => 2,
        'title' => 'Update Safety Protocols',
        'due_date' => '2024-03-20',
        'priority' => 'MEDIUM',
        'assigned_to' => 'Safety Committee'
    ],
    (object)[
        'id' => 3,
        'title' => 'Hiring Process Documentation',
        'due_date' => '2024-03-25',
        'priority' => 'MEDIUM',
        'assigned_to' => 'HR Committee'
    ],
    (object)[
        'id' => 4,
        'title' => 'IT Infrastructure Upgrade Plan',
        'due_date' => '2024-03-15',
        'priority' => 'HIGH',
        'assigned_to' => 'IT Committee'
    ]
];

$committeePerformance = [
    (object)['name' => 'Audit Committee', 'completion_rate' => 85],
    (object)['name' => 'Finance Committee', 'completion_rate' => 92],
    (object)['name' => 'HR Committee', 'completion_rate' => 78],
    (object)['name' => 'Safety Committee', 'completion_rate' => 65],
    (object)['name' => 'IT Committee', 'completion_rate' => 45],
    (object)['name' => 'Compliance Committee', 'completion_rate' => 88]
];

$recentDocuments = [
    (object)[
        'id' => 1,
        'document_name' => 'Q4 Financial Report 2023.pdf',
        'document_type' => 'pdf',
        'meeting' => (object)['title' => 'Board Meeting - March 2024'],
        'uploaded_at' => '2024-03-10 14:30:00'
    ],
    (object)[
        'id' => 2,
        'document_name' => 'AGM Agenda - March 2024.docx',
        'document_type' => 'word',
        'meeting' => (object)['title' => 'Annual General Meeting 2024'],
        'uploaded_at' => '2024-03-08 09:15:00'
    ],
    (object)[
        'id' => 3,
        'document_name' => 'Safety Committee Minutes.pdf',
        'document_type' => 'pdf',
        'meeting' => (object)['title' => 'Safety Committee Review'],
        'uploaded_at' => '2024-03-05 16:45:00'
    ],
    (object)[
        'id' => 4,
        'document_name' => 'Budget Proposal 2024.xlsx',
        'document_type' => 'excel',
        'meeting' => (object)['title' => 'Finance Committee Meeting'],
        'uploaded_at' => '2024-03-03 11:20:00'
    ]
];
?>
<div class="site-index">
    <div class="row" id="proBanner">
        <div class="col-12">
            <!-- <span class="d-flex align-items-center purchase-popup"> -->
                <!-- <p class="mb-0">Welcome to Board Portal System - Super Administrator Dashboard</p> -->
                <div id="bannerClose"></div>
            <!-- </span> -->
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
                    <div class="dashboard-progress dashboard-progress-2 d-flex align-items-center justify-content-center item-parent">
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
                    <div class="dashboard-progress dashboard-progress-3 d-flex align-items-center justify-content-center item-parent">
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
                    <h2 class="mb-4 text-dark font-weight-bold"><?= $committeeStats['total'] ?></h2>
                    <div class="dashboard-progress dashboard-progress-4 d-flex align-items-center justify-content-center item-parent">
                        <i class="mdi mdi-account-group icon-md absolute-center text-dark"></i>
                    </div>
                    <p class="mt-4 mb-0">Active Departments</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= $departmentStats['active'] ?></h3>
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
                            <a href="<?= Url::to(['/meeting/create']) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-calendar-plus mr-2"></i>
                                Schedule Meeting
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/department/create']) ?>" class="btn btn-success btn-block p-3">
                                <i class="mdi mdi-office-building mr-2"></i>
                                Add Department
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/resolution/create']) ?>" class="btn btn-info btn-block p-3">
                                <i class="mdi mdi-file-document-edit mr-2"></i>
                                Create Resolution
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/document/upload']) ?>" class="btn btn-warning btn-block p-3">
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
                                <a href="<?= Url::to(['/meeting/index']) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                            <div class="list-wrapper">
                                <?php foreach ($upcomingMeetings as $meeting): ?>
                                    <div class="list-item border-bottom py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1"><?= Html::encode($meeting->title) ?></h6>
                                                <p class="mb-1 text-muted small">
                                                    <i class="mdi mdi-calendar mr-1"></i>
                                                    <?= Yii::$app->formatter->asDatetime($meeting->meeting_date) ?>
                                                </p>
                                                <p class="mb-1 text-muted small">
                                                    <i class="mdi mdi-map-marker mr-1"></i>
                                                    <?= Html::encode($meeting->location) ?>
                                                </p>
                                                <span class="badge badge-<?= $meeting->type === 'AGM' ? 'danger' : ($meeting->type === 'BOARD' ? 'primary' : 'success') ?>">
                                                    <?= $meeting->type ?>
                                                </span>
                                            </div>
                                            <a href="#" class="btn btn-sm btn-outline-secondary">View</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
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
                                <?php foreach ($pendingActions as $action): ?>
                                    <div class="list-item border-bottom py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1"><?= Html::encode($action->title) ?></h6>
                                                <p class="mb-1 text-muted small">
                                                    <i class="mdi mdi-account mr-1"></i>
                                                    <?= Html::encode($action->assigned_to) ?>
                                                </p>
                                                <p class="mb-1 text-muted small">
                                                    <i class="mdi mdi-clock-outline mr-1"></i>
                                                    Due: <?= Yii::$app->formatter->asDate($action->due_date) ?>
                                                </p>
                                                <span class="badge badge-<?= $action->priority === 'HIGH' ? 'danger' : ($action->priority === 'MEDIUM' ? 'warning' : 'secondary') ?>">
                                                    <?= $action->priority ?>
                                                </span>
                                            </div>
                                            <a href="#" class="btn btn-sm btn-outline-primary">Update</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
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
                        <h5 class="text-primary">March 2024</h5>
                        <div class="row text-center mt-3">
                            <div class="col-12 mb-2">
                                <div class="alert alert-info py-2 mb-1">
                                    <small><strong>15 Mar</strong> - Board Meeting</small>
                                </div>
                            </div>
                            <div class="col-12 mb-2">
                                <div class="alert alert-success py-2 mb-1">
                                    <small><strong>18 Mar</strong> - Audit Committee</small>
                                </div>
                            </div>
                            <div class="col-12 mb-2">
                                <div class="alert alert-danger py-2 mb-1">
                                    <small><strong>25 Mar</strong> - AGM 2024</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="#" class="btn btn-outline-primary btn-block">Full Calendar</a>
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
                        <a href="<?= Url::to(['/document/index']) ?>" class="btn btn-sm btn-outline-primary">View All</a>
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
                                <?php foreach ($recentDocuments as $document): ?>
                                    <tr>
                                        <td>
                                            <i class="mdi mdi-file-<?= $document->document_type === 'pdf' ? 'pdf' : ($document->document_type === 'word' ? 'word' : 'excel') ?> mr-2 text-<?= $document->document_type === 'pdf' ? 'danger' : ($document->document_type === 'word' ? 'primary' : 'success') ?>"></i>
                                            <?= Html::encode($document->document_name) ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $document->document_type === 'pdf' ? 'danger' : ($document->document_type === 'word' ? 'primary' : 'success') ?>">
                                                <?= strtoupper($document->document_type) ?>
                                            </span>
                                        </td>
                                        <td><?= Html::encode($document->meeting->title) ?></td>
                                        <td><?= Yii::$app->formatter->asRelativeTime($document->uploaded_at) ?></td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-download"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-outline-info">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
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