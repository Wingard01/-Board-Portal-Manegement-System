<?php
/* @var $this yii\web\View */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Company Dashboard';

// ========================
// Dummy Data Arrays
// ========================
$meetingStats = ['total' => 47, 'monthly' => 8];
$resolutionStats = ['pending' => 12, 'urgent' => 3, 'approved' => 28, 'rejected' => 5];
$taskStats = ['active' => 18, 'completion_rate' => 65];
$committeeStats = ['total' => 8];
$departmentStats = ['active' => 6];

$upcomingMeetings = [
    (object)['id'=>1,'title'=>'Quarterly Board Meeting','meeting_date'=>'2024-03-15 14:00:00','type'=>'BOARD','location'=>'Board Room A'],
    (object)['id'=>2,'title'=>'Audit Committee Review','meeting_date'=>'2024-03-18 10:00:00','type'=>'COMMITTEE','location'=>'Conference Room B'],
    (object)['id'=>3,'title'=>'Annual General Meeting','meeting_date'=>'2024-03-25 09:00:00','type'=>'AGM','location'=>'Main Auditorium'],
    (object)['id'=>4,'title'=>'Finance Committee Budget Review','meeting_date'=>'2024-03-20 11:00:00','type'=>'COMMITTEE','location'=>'Finance Dept. Room']
];

$pendingActions = [
    (object)['id'=>1,'title'=>'Review Financial Q4 Reports','due_date'=>'2024-03-12','priority'=>'HIGH','assigned_to'=>'Finance Committee'],
    (object)['id'=>2,'title'=>'Update Safety Protocols','due_date'=>'2024-03-20','priority'=>'MEDIUM','assigned_to'=>'Safety Committee'],
    (object)['id'=>3,'title'=>'Hiring Process Documentation','due_date'=>'2024-03-25','priority'=>'MEDIUM','assigned_to'=>'HR Committee'],
    (object)['id'=>4,'title'=>'IT Infrastructure Upgrade Plan','due_date'=>'2024-03-15','priority'=>'HIGH','assigned_to'=>'IT Committee']
];

$committeePerformance = [
    (object)['name'=>'Audit Committee','completion_rate'=>85],
    (object)['name'=>'Finance Committee','completion_rate'=>92],
    (object)['name'=>'HR Committee','completion_rate'=>78],
    (object)['name'=>'Safety Committee','completion_rate'=>65],
    (object)['name'=>'IT Committee','completion_rate'=>45],
    (object)['name'=>'Compliance Committee','completion_rate'=>88]
];

$recentDocuments = [
    (object)['id'=>1,'document_name'=>'Q4 Financial Report 2023.pdf','document_type'=>'pdf','meeting'=>(object)['title'=>'Board Meeting'],'uploaded_at'=>'2024-03-10 14:30:00'],
    (object)['id'=>2,'document_name'=>'AGM Agenda.docx','document_type'=>'word','meeting'=>(object)['title'=>'Annual General Meeting'],'uploaded_at'=>'2024-03-08 09:15:00'],
    (object)['id'=>3,'document_name'=>'Safety Committee Minutes.pdf','document_type'=>'pdf','meeting'=>(object)['title'=>'Safety Committee Review'],'uploaded_at'=>'2024-03-05 16:45:00'],
    (object)['id'=>4,'document_name'=>'Budget Proposal.xlsx','document_type'=>'excel','meeting'=>(object)['title'=>'Finance Committee Meeting'],'uploaded_at'=>'2024-03-03 11:20:00']
];
?>

<div class="site-index">

    <!-- Quick Stats Row -->
    <div class="row">
        <div class="col-xl-3 col-lg-6 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Total Meetings</h5>
                    <h2><?= $meetingStats['total'] ?></h2>
                    <p>This Month: <?= $meetingStats['monthly'] ?></p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Pending Resolutions</h5>
                    <h2><?= $resolutionStats['pending'] ?></h2>
                    <p>Urgent: <?= $resolutionStats['urgent'] ?></p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Active Tasks</h5>
                    <h2><?= $taskStats['active'] ?></h2>
                    <p>Completion Rate: <?= $taskStats['completion_rate'] ?>%</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Committees</h5>
                    <h2><?= $committeeStats['total'] ?></h2>
                    <p>Departments: <?= $departmentStats['active'] ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="row mt-4">
        <div class="col-md-8">
            <!-- Upcoming Meetings -->
            <div class="card mb-4">
                <div class="card-body">
                    <h4>Upcoming Meetings</h4>
                    <?php foreach ($upcomingMeetings as $m): ?>
                        <div class="border-bottom py-2">
                            <strong><?= Html::encode($m->title) ?></strong><br>
                            <?= Yii::$app->formatter->asDatetime($m->meeting_date) ?> - <?= Html::encode($m->location) ?>
                            <span class="badge badge-primary"><?= $m->type ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Pending Actions -->
            <div class="card mb-4">
                <div class="card-body">
                    <h4>Pending Actions</h4>
                    <?php foreach ($pendingActions as $a): ?>
                        <div class="border-bottom py-2">
                            <strong><?= Html::encode($a->title) ?></strong><br>
                            Assigned to: <?= Html::encode($a->assigned_to) ?><br>
                            Due: <?= Yii::$app->formatter->asDate($a->due_date) ?>
                            <span class="badge badge-<?= $a->priority=='HIGH'?'danger':($a->priority=='MEDIUM'?'warning':'secondary') ?>"><?= $a->priority ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Committee Performance -->
            <div class="card mb-4">
                <div class="card-body">
                    <h4>Committee Performance</h4>
                    <?php foreach ($committeePerformance as $c): ?>
                        <div class="mb-2">
                            <strong><?= Html::encode($c->name) ?></strong>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar bg-<?= $c->completion_rate>=80?'success':($c->completion_rate>=50?'warning':'danger') ?>" style="width:<?= $c->completion_rate ?>%"></div>
                            </div>
                            <small><?= $c->completion_rate ?>%</small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Documents -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4>Recent Documents</h4>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Meeting</th>
                                <th>Uploaded</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentDocuments as $d): ?>
                                <tr>
                                    <td><?= Html::encode($d->document_name) ?></td>
                                    <td><?= strtoupper($d->document_type) ?></td>
                                    <td><?= Html::encode($d->meeting->title) ?></td>
                                    <td><?= Yii::$app->formatter->asRelativeTime($d->uploaded_at) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
