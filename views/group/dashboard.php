<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $company app\models\Company */
/* @var $meetingStats array */

$this->title = $company->name . ' - Dashboard';
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $company->name, 'url' => ['view', 'id' => $company->id]];
$this->params['breadcrumbs'][] = 'Dashboard';
?>
<div class="company-dashboard">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h1 class="card-title">
                        <i class="fas fa-tachometer-alt"></i>
                        <?= Html::encode($company->name) ?> - Group Dashboard
                    </h1>
                </div>
                <div class="card-body">
                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card text-white bg-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4><?= $company->getSubsidiariesCount() ?></h4>
                                            <p>Subsidiaries</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-building fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4><?= $company->getMembersCount() ?></h4>
                                            <p>Total Members</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-users fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4><?= $meetingStats['total'] ?></h4>
                                            <p>Total Meetings</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-calendar-alt fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4><?= $meetingStats['monthly'] ?></h4>
                                            <p>This Month</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-chart-line fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-2 text-center">
                                            <?= Html::a('<i class="fas fa-building fa-2x"></i><br>Add Subsidiary', 
                                                ['add-subsidiary', 'id' => $company->id], 
                                                ['class' => 'btn btn-outline-primary btn-block']) ?>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <?= Html::a('<i class="fas fa-users fa-2x"></i><br>Manage Members', 
                                                ['/company-member/index', 'company_id' => $company->id], 
                                                ['class' => 'btn btn-outline-info btn-block']) ?>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <?= Html::a('<i class="fas fa-calendar-plus fa-2x"></i><br>Schedule Meeting', 
                                                ['/meetings/create', 'company_id' => $company->id], 
                                                ['class' => 'btn btn-outline-success btn-block']) ?>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <?= Html::a('<i class="fas fa-file-alt fa-2x"></i><br>View Reports', 
                                                ['#'], 
                                                ['class' => 'btn btn-outline-warning btn-block']) ?>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <?= Html::a('<i class="fas fa-edit fa-2x"></i><br>Update Company', 
                                                ['update', 'id' => $company->id], 
                                                ['class' => 'btn btn-outline-secondary btn-block']) ?>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <?= Html::a('<i class="fas fa-eye fa-2x"></i><br>View Details', 
                                                ['view', 'id' => $company->id], 
                                                ['class' => 'btn btn-outline-dark btn-block']) ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Recent Subsidiaries</h5>
                                </div>
                                <div class="card-body">
                                    <?php
                                    $recentSubsidiaries = $company->getSubsidiaryCompanies()
                                        ->orderBy(['created_at' => SORT_DESC])
                                        ->limit(5)
                                        ->all();
                                    ?>
                                    <?php if ($recentSubsidiaries): ?>
                                        <div class="list-group">
                                            <?php foreach ($recentSubsidiaries as $subsidiary): ?>
                                                <a href="<?= \yii\helpers\Url::to(['subsidiary/dashboard', 'id' => $subsidiary->id]) ?>" 
                                                   class="list-group-item list-group-item-action">
                                                    <div class="d-flex w-100 justify-content-between">
                                                        <h6 class="mb-1"><?= Html::encode($subsidiary->name) ?></h6>
                                                        <small><?= Yii::$app->formatter->asRelativeTime($subsidiary->created_at) ?></small>
                                                    </div>
                                                    <p class="mb-1"><?= Html::encode($subsidiary->industry) ?></p>
                                                    <small class="text-muted"><?= Html::encode($subsidiary->registration_number) ?></small>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-muted">No subsidiaries found.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Upcoming Meetings</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">Meeting integration would go here.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>