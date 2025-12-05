<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\CompanyReport;

$this->title = 'Reports Dashboard';
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
    .page-header {
        font-size: 1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0a0c0e;
        margin-bottom: 0;
    }
    .icon-circle {
        background: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .icon-circle i {
        font-size: 12px;
        color: #000;
    }
    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin-top: 6px;
        position: relative;
    }
    .double-line::after {
        content: "";
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }
    .card-modern {
        border: 1px solid #e5e5e5;
        border-radius: 8px;
        padding: 20px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    .stat-box {
        border-radius: 8px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        display: flex;
        gap: 12px;
        align-items: center;
        margin-bottom: 15px;
    }
    .stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: #1a73e8;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .stat-icon i {
        color: #fff;
        font-size: 20px;
    }
    table.table-modern th {
        background: #f1f3f5;
        font-weight: 600;
    }
    table.table-modern td, table.table-modern th {
        padding: 10px 12px !important;
        vertical-align: middle !important;
    }
    .btn-modern {
        border-radius: 6px;
        padding: 6px 12px;
    }
    .quick-actions .list-group-item {
        display: flex;
        align-items: center;
        gap: 8px;
        border-radius: 6px;
    }
</style>

<div class="card-modern">
    <h4 class="page-header">
        <span class="icon-circle"><i class="fa fa-chart-bar"></i></span>
        Reports Dashboard
    </h4>
    <hr class="double-line">

    <?= Html::a('<i class="fa fa-plus"></i> Submit New Report', ['submit', 'company_id' => $companyId], ['class' => 'btn btn-primary btn-modern mb-3']) ?>

    <!-- Stats -->
    <div class="row">
        <?php foreach ($reportCounts as $count): ?>
            <div class="col-md-3">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fa fa-file"></i></div>
                    <div>
                        <div><strong><?= CompanyReport::getReportTypeOptions()[$count['report_type']] ?? $count['report_type'] ?></strong></div>
                        <div><?= $count['count'] ?> reports</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Quick Actions -->
<div class="card-modern">
    <h5 class="mb-3">Quick Actions</h5>
    <div class="row">
        <div class="col-md-4">
            <div class="list-group quick-actions">
                <?= Html::a('<i class="fa fa-upload"></i> Submit Report', ['submit', 'company_id' => $companyId], ['class' => 'list-group-item list-group-item-action']) ?>
                <?= Html::a('<i class="fa fa-list"></i> View All Submissions', ['submissions', 'company_id' => $companyId], ['class' => 'list-group-item list-group-item-action']) ?>
                <?= Html::a('<i class="fa fa-calendar-check"></i> Attendance Reports', ['attendance', 'company_id' => $companyId], ['class' => 'list-group-item list-group-item-action']) ?>
                <?= Html::a('<i class="fa fa-chart-line"></i> Performance Reports', ['performance', 'company_id' => $companyId], ['class' => 'list-group-item list-group-item-action']) ?>
                <?= Html::a('<i class="fa fa-gavel"></i> Resolutions Reports', ['resolutions', 'company_id' => $companyId], ['class' => 'list-group-item list-group-item-action']) ?>
                
            </div>
        </div>
    </div>
</div>

<!-- Recent Submissions -->
<div class="card-modern">
    <h5 class="mb-3">Recent Submissions</h5>

    <div class="table-responsive">
        <table class="table table-modern table-hover">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Source</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentReports)): ?>
                    <tr><td colspan="6" class="text-center">No reports submitted yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentReports as $report): ?>
                        <tr>
                            <td><?= Html::encode($report->title) ?></td>
                            <td><span class="badge badge-primary"><?= CompanyReport::getReportTypeOptions()[$report->report_type] ?></span></td>
                            <td><?= $report->getSourceName() ?></td>
                            <td><?= Yii::$app->formatter->asDate($report->upload_date, 'php:d M Y') ?></td>
                            <td>
                                <?php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'reviewed' => 'info',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    'archived' => 'secondary'
                                ];
                                ?>
                                <span class="badge badge-<?= $statusColors[$report->status] ?? 'secondary' ?>">
                                    <?= CompanyReport::getStatusOptions()[$report->status] ?>
                                </span>
                            </td>
                          <td>
    <?= Html::a('<i class="fa fa-eye"></i>', ['view', 'id' => $report->id], ['class' => 'btn btn-primary btn-sm btn-modern']) ?>
    <?php if ($report->file_path): ?>
        <?= Html::a('<i class="fa fa-download"></i>', ['download', 'id' => $report->id], ['class' => 'btn btn-primary btn-sm btn-modern']) ?>
    <?php endif; ?>
    <?= Html::a('<i class="fa fa-edit"></i>', ['update-status', 'id' => $report->id], ['class' => 'btn btn-primary btn-sm btn-modern']) ?>
</td>

                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
