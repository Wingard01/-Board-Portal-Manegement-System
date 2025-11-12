<?php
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

$css = <<<CSS
.board-dashboard {
    background: #f5f7fa;
    min-height: 100vh;
    padding-bottom: 2rem;
}
.stat-card {
    background: white;
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    text-align: center;
}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
}
.stat-card h5 {
    font-size: 0.95rem;
    color: #2d3748;
    font-weight: 600;
    margin-bottom: 0.5rem;
}
.stat-card h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0.5rem 0;
    color: #1a202c;
}
.stat-card p {
    margin: 0.5rem 0 0 0;
    color: #718096;
    font-size: 0.9rem;
}
.stat-card h3 {
    font-size: 1.25rem;
    margin: 0.5rem 0 0 0;
    font-weight: 600;
    color: #2d3748;
}
.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    margin: 0 auto 1rem auto;
}
.stat-card.primary .stat-icon { background: #e6f2ff; color: #2c5282; }
.stat-card.success .stat-icon { background: #e6f7ed; color: #2f855a; }
.stat-card.warning .stat-icon { background: #fff8e6; color: #d69e2e; }
.stat-card.info .stat-icon { background: #e6f7f7; color: #2c7a7b; }
.stat-card.purple .stat-icon { background: #f3e6ff; color: #6b46c1; }
.stat-card.danger .stat-icon { background: #ffe6e6; color: #c53030; }
.card-section {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.card-section h4 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.company-card {
    border-left: 4px solid #2c5282;
    background: #f7fafc;
    border-radius: 8px;
    padding: 1.25rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}
.company-card:hover {
    transform: translateX(6px);
    box-shadow: 0 4px 16px rgba(44, 82, 130, 0.15);
    background: white;
}
.company-card h5 {
    color: #2c5282;
    font-weight: 700;
    margin-bottom: 0.75rem;
    font-size: 1.1rem;
}
.btn-action {
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s ease;
}
.btn-primary-custom {
    background: #2c5282;
    border: none;
    color: white;
}
.btn-primary-custom:hover {
    background: #1a365d;
    transform: translateY(-2px);
}
.meeting-item, .action-item {
    padding: 1rem;
    margin-bottom: 1rem;
    background: #f7fafc;
    border-radius: 8px;
    border-left: 3px solid #2f855a;
    transition: all 0.2s ease;
}
.meeting-item:hover, .action-item:hover {
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.meeting-item.urgent, .action-item.urgent {
    border-left-color: #c53030;
    background: #fff5f5;
}
.action-item {
    border-left-color: #d69e2e;
    background: #fffbf0;
}
.quick-link {
    display: block;
    padding: 0.9rem 1rem;
    margin-bottom: 0.75rem;
    background: #f7fafc;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    color: #2d3748;
    text-decoration: none;
    transition: all 0.2s ease;
    font-weight: 600;
}
.quick-link:hover {
    background: white;
    border-color: #2c5282;
    color: #2c5282;
    text-decoration: none;
    transform: translateX(4px);
    box-shadow: 0 2px 8px rgba(44, 82, 130, 0.15);
}
.quick-link i {
    width: 24px;
    margin-right: 10px;
    color: #2c5282;
}
.badge-custom {
    padding: 0.35rem 0.75rem;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.75rem;
}
.list-group-item-custom {
    border: none;
    border-bottom: 1px solid #e2e8f0;
    padding: 1rem 0;
}
.progress-custom {
    height: 8px;
    border-radius: 4px;
    background: #e2e8f0;
}
CSS;
$this->registerCss($css);
?>

<div class="board-dashboard">
    
    <!-- Group Statistics -->
    <div class="row">
        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="stat-card primary">
                <div class="stat-icon">
                    <i class="fas fa-building"></i>
                </div>
                <h5>Companies</h5>
                <h2><?= isset($stats['total_companies']) ? $stats['total_companies'] : 0 ?></h2>
                <p><?= isset($stats['total_branches']) ? $stats['total_branches'] : 0 ?> Branches</p>
            </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h5>Board Members</h5>
                <h2><?= isset($stats['total_board_members']) ? $stats['total_board_members'] : 0 ?></h2>
                <p>All companies</p>
            </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="stat-card info">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h5>Meetings</h5>
                <h2><?= isset($meetingStats['monthly']) ? $meetingStats['monthly'] : 0 ?></h2>
                <p>This month</p>
            </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h5>Pending</h5>
                <h2><?= isset($resolutionStats['pending']) ? $resolutionStats['pending'] : 0 ?></h2>
                <p><?= isset($resolutionStats['urgent']) ? $resolutionStats['urgent'] : 0 ?> Urgent</p>
            </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="stat-card purple">
                <div class="stat-icon">
                    <i class="fas fa-users-cog"></i>
                </div>
                <h5>Committees</h5>
                <h2><?= isset($committeeStats['total']) ? $committeeStats['total'] : 0 ?></h2>
                <p><?= isset($committeeStats['active']) ? $committeeStats['active'] : 0 ?> Active</p>
            </div>
        </div>
        <div class="col-xl-2 col-lg-4 col-md-6">
            <div class="stat-card danger">
                <div class="stat-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h5>Active Tasks</h5>
                <h2><?= isset($taskStats['active']) ? $taskStats['active'] : 0 ?></h2>
                <p><?= isset($taskStats['completion_rate']) ? $taskStats['completion_rate'] : 0 ?>% Complete</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        
        <!-- Left Column: Companies & Meetings -->
        <div class="col-md-8">
            
            <!-- Quick Actions -->
            <div class="card-section">
                <h4><i class="fas fa-bolt"></i> Quick Actions</h4>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="<?= Url::to(['/meetings/create', 'group_id' => $group->id]) ?>" class="btn btn-primary-custom btn-block btn-action">
                            <i class="fas fa-calendar-plus"></i><br>
                            <small>Schedule Meeting</small>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= Url::to(['/boards/create', 'group_id' => $group->id]) ?>" class="btn btn-primary-custom btn-block btn-action">
                            <i class="fas fa-users"></i><br>
                            <small>Create Board</small>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= Url::to(['/company/add-subsidiary-company', 'group_id' => $group->id]) ?>" class="btn btn-primary-custom btn-block btn-action">
                            <i class="fas fa-plus"></i><br>
                            <small>Add Company</small>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= Url::to(['/group/index', 'group_id' => $group->id]) ?>" class="btn btn-primary-custom btn-block btn-action">
                            <i class="fas fa-sitemap"></i><br>
                            <small>View Hierarchy</small>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Your Companies & Boards -->
            <div class="card-section">
                <h4><i class="fas fa-building"></i> Your Companies</h4>

                <?php if (!empty($companies)): ?>
                    <?php foreach ($companies as $company): ?>
                        <div class="company-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h5>
                                        <?= Html::encode(isset($company['name']) ? $company['name'] : 'Unknown Company') ?>
                                        <span class="badge badge-success badge-custom ml-2"><?= isset($company['status']) ? $company['status'] : 'Active' ?></span>
                                    </h5>
                                    <p class="mb-2 text-muted">
                                        <small>
                                            <strong>Branches:</strong> <?= isset($company['subsidiaries']) ? count($company['subsidiaries']) : 0 ?>
                                        </small>
                                    </p>
                                    <div>
                                        <?= Html::a('<i class="fas fa-tachometer-alt"></i> Dashboard', 
                                            ['company/dashboard', 'id' => isset($company['id']) ? $company['id'] : ''], 
                                            ['class' => 'btn btn-sm btn-primary-custom mr-2']) ?>
                                        <?= Html::a('<i class="fas fa-users"></i> Board', 
                                            ['boards/index', 'company_id' => isset($company['id']) ? $company['id'] : ''], 
                                            ['class' => 'btn btn-sm btn-outline-secondary mr-2']) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center py-3">No companies in this group yet.</p>
                <?php endif; ?>
            </div>

            <!-- Upcoming Meetings & Pending Actions -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card-section">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0"><i class="fas fa-calendar-alt"></i> Upcoming Meetings</h4>
                            <a href="<?= Url::to(['/meetings', 'group_id' => $group->id]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <?php if (!empty($upcomingMeetings)): ?>
                            <?php foreach ($upcomingMeetings as $meeting): ?>
                                <div class="meeting-item">
                                    <strong><?= Html::encode($meeting->title) ?></strong><br>
                                    <small class="text-muted">
                                        <i class="far fa-calendar"></i> <?= Yii::$app->formatter->asDatetime($meeting->start_time) ?>
                                    </small>
                                    <div class="mt-2">
                                        <a href="<?= Url::to(['/meetings/view', 'id' => $meeting->id]) ?>" class="btn btn-sm btn-outline-primary">View</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No upcoming meetings</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card-section">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0"><i class="fas fa-tasks"></i> Pending Actions</h4>
                            <a href="<?= Url::to(['/action-item/index', 'group_id' => $group->id]) ?>" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <?php if (!empty($pendingActions)): ?>
                            <?php foreach ($pendingActions as $action): ?>
                                <div class="action-item <?= (isset($action->priority) && $action->priority === 'HIGH') ? 'urgent' : '' ?>">
                                    <strong><?= Html::encode(isset($action->title) ? $action->title : (isset($action->description) ? $action->description : 'Unknown Action')) ?></strong><br>
                                    <small class="text-muted">
                                        <?php if (isset($action->due_date)): ?>
                                            <i class="far fa-clock"></i> Due: <?= Yii::$app->formatter->asDate($action->due_date) ?>
                                        <?php endif; ?>
                                    </small>
                                    <div class="mt-2">
                                        <a href="<?= Url::to(['/action-item/update', 'id' => $action->id]) ?>" class="btn btn-sm btn-outline-primary">Update</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted text-center py-3">No pending actions</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Committee Performance -->
            <?php if (!empty($committeePerformance)): ?>
            <div class="card-section">
                <h4><i class="fas fa-chart-bar"></i> Committee Performance</h4>
                <?php foreach ($committeePerformance as $committee): ?>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="font-weight-medium">
                            <?php 
                            if (is_array($committee)) {
                                echo Html::encode(isset($committee['name']) ? $committee['name'] : 'Unknown Committee');
                            } else {
                                echo Html::encode(isset($committee->name) ? $committee->name : 'Unknown Committee');
                            }
                            ?>
                        </span>
                        <div class="d-flex align-items-center">
                            <div class="progress progress-custom mr-3" style="width: 120px;">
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
                                     style="width: <?= $completionRate ?>%">
                                </div>
                            </div>
                            <strong style="min-width: 40px;"><?= $completionRate ?>%</strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </div>

        <!-- Right Column: Quick Links & Info -->
        <div class="col-md-4">
            
            <!-- Quick Links -->
            <div class="card-section">
                <h4><i class="fas fa-link"></i> Quick Links</h4>
                <?= Html::a('<i class="fas fa-chart-bar"></i> Group Analytics', 
                    ['analytics/group', 'group_id' => $group->id], ['class' => 'quick-link']) ?>
                <?= Html::a('<i class="fas fa-file-invoice"></i> Financial Reports', 
                    ['reports/financial', 'group_id' => $group->id], ['class' => 'quick-link']) ?>
                <?= Html::a('<i class="fas fa-users"></i> Board Members', 
                    ['board-members/index', 'group_id' => $group->id], ['class' => 'quick-link']) ?>
                <?= Html::a('<i class="fas fa-folder-open"></i> Documents', 
                    ['documents/index', 'group_id' => $group->id], ['class' => 'quick-link']) ?>
            </div>

            <!-- Resolution Status -->
            <div class="card-section">
                <h4><i class="fas fa-chart-pie"></i> Resolution Status</h4>
                <div class="text-center">
                    <canvas id="resolutionChart" height="200"></canvas>
                </div>
                <div class="mt-3">
                    <div class="row text-center">
                        <div class="col-4">
                            <span class="badge badge-success badge-custom">Approved</span>
                            <h5 class="mt-2 mb-0"><?= $approved ?></h5>
                        </div>
                        <div class="col-4">
                            <span class="badge badge-warning badge-custom">Pending</span>
                            <h5 class="mt-2 mb-0"><?= $pending ?></h5>
                        </div>
                        <div class="col-4">
                            <span class="badge badge-danger badge-custom">Rejected</span>
                            <h5 class="mt-2 mb-0"><?= $rejected ?></h5>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Notifications -->
            <div class="card-section">
                <h4><i class="fas fa-bell"></i> Recent Notifications</h4>
                <div class="list-group list-group-flush">
                    <div class="list-group-item-custom">
                        <small class="text-muted">2 hours ago</small><br>
                        <strong><?= Html::encode($group->name) ?></strong><br>
                        <small>New meeting scheduled for next week</small>
                    </div>
                    <div class="list-group-item-custom">
                        <small class="text-muted">5 hours ago</small><br>
                        <strong>System Update</strong><br>
                        <small>Quarterly reports are now available</small>
                    </div>
                    <div class="list-group-item-custom">
                        <small class="text-muted">1 day ago</small><br>
                        <strong>Board Portal</strong><br>
                        <small>New features added to dashboard</small>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <?= Html::a('View All →', ['notifications/index', 'group_id' => $group->id], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
                </div>
            </div>

        </div>
    </div>

</div>

<?php
$this->registerJs(<<<JS
// Resolution chart
var ctx = document.getElementById('resolutionChart').getContext('2d');
var resolutionChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Approved', 'Pending', 'Rejected'],
        datasets: [{
            data: [{$approved}, {$pending}, {$rejected}],
            backgroundColor: ['#2f855a', '#d69e2e', '#c53030'],
            borderWidth: 3,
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
JS
);
?>