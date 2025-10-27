<?php
/* @var $this yii\web\View */

use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Company Dashboard';

// Get company information
$companyId = Yii::$app->session->get('company_id');
$companyName = Yii::$app->session->get('company_name');

// Dummy data for the specific company
$meetingStats = [
    'total' => 24,
    'monthly' => 3
];

$resolutionStats = [
    'pending' => 8,
    'urgent' => 2,
    'approved' => 15,
    'rejected' => 1
];

$taskStats = [
    'active' => 12,
    'completed' => 18,
    'total' => 30
];

$completionRate = $taskStats['total'] > 0 ? 
    round(($taskStats['completed'] / $taskStats['total']) * 100) : 0;

$committeeStats = [
    'total' => 5
];

// Dummy upcoming meetings for this company
$upcomingMeetings = [
    (object)[
        'id' => 1,
        'title' => $companyName . ' Quarterly Board Meeting',
        'meeting_date' => date('Y-m-d H:i:s', strtotime('+2 days')),
        'type' => 'BOARD',
        'location' => 'Board Room A'
    ],
    (object)[
        'id' => 2,
        'title' => $companyName . ' Finance Committee Review',
        'meeting_date' => date('Y-m-d H:i:s', strtotime('+5 days')),
        'type' => 'COMMITTEE',
        'location' => 'Conference Room B'
    ],
    (object)[
        'id' => 3,
        'title' => $companyName . ' Annual General Meeting',
        'meeting_date' => date('Y-m-d H:i:s', strtotime('+10 days')),
        'type' => 'AGM',
        'location' => 'Main Auditorium'
    ],
    (object)[
        'id' => 4,
        'title' => $companyName . ' Strategy Planning Session',
        'meeting_date' => date('Y-m-d H:i:s', strtotime('+14 days')),
        'type' => 'BOARD',
        'location' => 'Executive Suite'
    ]
];

// Dummy pending actions for this company
$pendingActions = [
    (object)[
        'id' => 1,
        'title' => 'Review ' . $companyName . ' Q1 Financial Reports',
        'due_date' => date('Y-m-d', strtotime('+3 days')),
        'priority' => 'HIGH',
        'assigned_to' => 'Finance Committee'
    ],
    (object)[
        'id' => 2,
        'title' => 'Update ' . $companyName . ' Safety Protocols',
        'due_date' => date('Y-m-d', strtotime('+7 days')),
        'priority' => 'MEDIUM',
        'assigned_to' => 'Safety Committee'
    ],
    (object)[
        'id' => 3,
        'title' => 'Finalize ' . $companyName . ' Hiring Process',
        'due_date' => date('Y-m-d', strtotime('+5 days')),
        'priority' => 'MEDIUM',
        'assigned_to' => 'HR Committee'
    ],
    (object)[
        'id' => 4,
        'title' => 'Approve ' . $companyName . ' IT Budget',
        'due_date' => date('Y-m-d', strtotime('+2 days')),
        'priority' => 'HIGH',
        'assigned_to' => 'IT Committee'
    ]
];

// Dummy committee performance for this company
$committeePerformance = [
    (object)['name' => $companyName . ' Audit Committee', 'completion_rate' => 85],
    (object)['name' => $companyName . ' Finance Committee', 'completion_rate' => 92],
    (object)['name' => $companyName . ' HR Committee', 'completion_rate' => 78],
    (object)['name' => $companyName . ' Safety Committee', 'completion_rate' => 65],
    (object)['name' => $companyName . ' IT Committee', 'completion_rate' => 88]
];

// Dummy recent documents for this company
$recentDocuments = [
    (object)[
        'id' => 1,
        'document_name' => $companyName . ' Q4 Financial Report 2023.pdf',
        'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
    ],
    (object)[
        'id' => 2,
        'document_name' => $companyName . ' Board Meeting Agenda.docx',
        'created_at' => date('Y-m-d H:i:s', strtotime('-4 days'))
    ],
    (object)[
        'id' => 3,
        'document_name' => $companyName . ' Committee Minutes.pdf',
        'created_at' => date('Y-m-d H:i:s', strtotime('-6 days'))
    ],
    (object)[
        'id' => 4,
        'document_name' => $companyName . ' Budget Proposal 2024.xlsx',
        'created_at' => date('Y-m-d H:i:s', strtotime('-8 days'))
    ]
];

// Get document type icon and color
function getDocumentTypeInfo($filename) {
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    switch ($extension) {
        case 'pdf':
            return ['icon' => 'file-pdf', 'color' => 'danger'];
        case 'doc':
        case 'docx':
            return ['icon' => 'file-word', 'color' => 'primary'];
        case 'xls':
        case 'xlsx':
            return ['icon' => 'file-excel', 'color' => 'success'];
        case 'ppt':
        case 'pptx':
            return ['icon' => 'file-powerpoint', 'color' => 'warning'];
        default:
            return ['icon' => 'file', 'color' => 'secondary'];
    }
}
?>
<div class="site-index">
    <div class="row" id="proBanner">
        <div class="col-12">
            <!-- <span class="d-flex align-items-center purchase-popup"> -->
                <!-- <p class="mb-0">Welcome to < ?= Html::encode($companyName) ?> - Board Portal System</p> -->
                <div id="bannerClose"></div>
            <!-- </span> -->
        </div>
    </div>
    
    <!-- Company Header -->
    <!-- <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="card-title text-white"><?= Html::encode($companyName) ?> Dashboard</h2>
                            <p class="card-text">Company Performance Overview & Analytics</p>
                        </div>
                        <div class="col-md-4 text-right">
                            <div class="company-stats">
                                <div class="row">
                                    <div class="col-6">
                                        <h4 class="text-white"><?= $committeeStats['total'] ?></h4>
                                        <small>Active Committees</small>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-white"><?= $meetingStats['monthly'] ?></h4>
                                        <small>This Month's Meetings</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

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
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= $completionRate ?>%</h3>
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
                    <p class="mt-4 mb-0">Active Tasks</p>
                    <h3 class="mb-0 font-weight-bold mt-2 text-dark"><?= $taskStats['active'] ?></h3>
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
                            <a href="<?= Url::to(['/meetings/create', 'company_id' => $companyId]) ?>" class="btn btn-primary btn-block p-3">
                                <i class="mdi mdi-calendar-plus mr-2"></i>
                                Schedule Meeting
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/committees/create', 'company_id' => $companyId]) ?>" class="btn btn-success btn-block p-3">
                                <i class="mdi mdi-account-group mr-2"></i>
                                Add Committee
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/actions/create', 'company_id' => $companyId]) ?>" class="btn btn-info btn-block p-3">
                                <i class="mdi mdi-checkbox-marked-circle-outline mr-2"></i>
                                Create Action
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= Url::to(['/documents/create', 'company_id' => $companyId]) ?>" class="btn btn-warning btn-block p-3">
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
                                <a href="<?= Url::to(['/meetings/index', 'company_id' => $companyId]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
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
                                                <?php if ($meeting->location): ?>
                                                    <p class="mb-1 text-muted small">
                                                        <i class="mdi mdi-map-marker mr-1"></i>
                                                        <?= Html::encode($meeting->location) ?>
                                                    </p>
                                                <?php endif; ?>
                                                <span class="badge badge-<?= $meeting->type === 'AGM' ? 'danger' : ($meeting->type === 'BOARD' ? 'primary' : 'success') ?>">
                                                    <?= $meeting->type ?>
                                                </span>
                                            </div>
                                            <a href="<?= Url::to(['/meetings/view', 'id' => $meeting->id]) ?>" class="btn btn-sm btn-outline-secondary">View</a>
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
                                <a href="<?= Url::to(['/actions/index', 'company_id' => $companyId]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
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
                                            <a href="<?= Url::to(['/actions/update', 'id' => $action->id]) ?>" class="btn btn-sm btn-outline-primary">Update</a>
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
                        <h5 class="text-primary"><?= date('F Y') ?></h5>
                        <div class="row text-center mt-3">
                            <?php foreach (array_slice($upcomingMeetings, 0, 3) as $meeting): ?>
                                <div class="col-12 mb-2">
                                    <div class="alert alert-<?= $meeting->type === 'AGM' ? 'danger' : ($meeting->type === 'BOARD' ? 'primary' : 'success') ?> py-2 mb-1">
                                        <small>
                                            <strong><?= date('d M', strtotime($meeting->meeting_date)) ?></strong> - 
                                            <?= Html::encode($meeting->title) ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?= Url::to(['/calendar/index', 'company_id' => $companyId]) ?>" class="btn btn-outline-primary btn-block">Full Calendar</a>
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
                        <a href="<?= Url::to(['/documents/index', 'company_id' => $companyId]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Document Name</th>
                                    <th>Type</th>
                                    <th>Uploaded</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentDocuments as $document): ?>
                                    <?php $docType = getDocumentTypeInfo($document->document_name); ?>
                                    <tr>
                                        <td>
                                            <i class="mdi mdi-<?= $docType['icon'] ?> mr-2 text-<?= $docType['color'] ?>"></i>
                                            <?= Html::encode($document->document_name) ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $docType['color'] ?>">
                                                <?= strtoupper(pathinfo($document->document_name, PATHINFO_EXTENSION)) ?>
                                            </span>
                                        </td>
                                        <td><?= Yii::$app->formatter->asRelativeTime($document->created_at) ?></td>
                                        <td>
                                            <a href="<?= Url::to(['/documents/download', 'id' => $document->id]) ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="mdi mdi-download"></i>
                                            </a>
                                            <a href="<?= Url::to(['/documents/view', 'id' => $document->id]) ?>" class="btn btn-sm btn-outline-info">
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