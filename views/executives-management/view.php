<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

$this->title = $model->user->name ?? 'Unknown';
$this->params['breadcrumbs'][] = ['label' => 'Executive Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="executive-management-view">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6">
                <h1><?= Html::encode($this->title) ?></h1>
                <p class="lead text-primary"><?= Html::encode($model->getPositionLabel()) ?></p>
            </div>
            <div class="col-md-6 text-right">
                <?= Html::a('<i class="fa fa-pencil"></i> Edit', ['update', 'id' => $model->id], ['class' => 'btn btn-warning']) ?>
                <?= Html::a('<i class="fa fa-arrow-left"></i> Back', ['index'], ['class' => 'btn btn-default']) ?>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Information -->
        <div class="col-md-8">

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-info-circle"></i> Executive Information</h3>
                </div>
                <div class="panel-body">
                    <?= DetailView::widget([
                        'model' => $model,
                        'attributes' => [
                            [
                                'label' => 'Name',
                                'value' => $model->user->name ?? '—',
                            ],
                            [
                                'label' => 'Email',
                                'value' => $model->user->email ?? '—',
                            ],
                            [
                                'attribute' => 'position',
                                'value' => $model->getPositionLabel(),
                            ],
                            'appointment_date:date',
                            [
                                'attribute' => 'term_end_date',
                                'value' => $model->term_end_date 
                                    ? Yii::$app->formatter->asDate($model->term_end_date) 
                                    : 'Indefinite',
                            ],
                            [
                                'label' => 'Department',
                                'value' => $model->department->name ?? '—',
                            ],
                            [
                                'attribute' => 'is_active',
                                'format' => 'raw',
                                'value' => $model->is_active
                                    ? '<span class="label label-success">Active</span>'
                                    : '<span class="label label-danger">Inactive</span>',
                            ],
                        ],
                    ]) ?>
                </div>
            </div>

            <?php if ($model->responsibilities): ?>
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-tasks"></i> Responsibilities</h3>
                </div>
                <div class="panel-body">
                    <?= nl2br(Html::encode($model->responsibilities)) ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Direct Reports -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="fa fa-users"></i> Direct Reports
                        <span class="badge"><?= $model->getDirectReportsCount() ?></span>
                    </h3>
                </div>
                <div class="panel-body">
                    <?php if (empty($model->directReports)): ?>
                        <p class="text-muted">No direct reports</p>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($model->directReports as $report): ?>
                                <a href="<?= Url::to(['view', 'id' => $report->id]) ?>" class="list-group-item">
                                    <div class="media">
                                        <div class="media-left">
                                            <div class="avatar-circle-sm">
                                                <?= strtoupper(substr($report->user->name ?? 'U', 0, 1)) ?>
                                            </div>
                                        </div>
                                        <div class="media-body">
                                            <h5 class="media-heading"><?= Html::encode($report->user->name ?? 'Unknown') ?></h5>
                                            <p class="text-muted"><?= Html::encode($report->getPositionLabel()) ?></p>
                                        </div>
                                        <div class="media-right">
                                            <i class="fa fa-chevron-right"></i>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Sidebar -->
        <div class="col-md-4">

            <!-- Reporting Structure -->
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-sitemap"></i> Reporting Structure</h3>
                </div>
                <div class="panel-body">
                    <strong>Reports To:</strong>
                    <div class="well well-sm" style="margin-top: 10px;">
                        <?php if ($model->reportsToUser): ?>
                            <?= Html::encode($model->reportsToUser->name) ?><br>
                            <small class="text-muted">
                                <?php 
                                $supervisor = \app\models\ExecutiveManagement::find()
                                    ->where(['user_id' => $model->reports_to_user_id, 'is_active' => true])
                                    ->one();
                                echo Html::encode($supervisor ? $supervisor->position : '');
                                ?>
                            </small>
                        <?php else: ?>
                            <span class="text-muted">Board of Directors</span>
                        <?php endif; ?>
                    </div>

                    <?php if ($model->reportsToBoard): ?>
                        <strong>Board Oversight:</strong>
                        <div class="well well-sm" style="margin-top: 10px;">
                            <?= Html::encode($model->reportsToBoard->name) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Functional Committee -->
            <?php if (!empty($functionalCommittee)): ?>
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-users"></i> Functional Committee</h3>
                </div>
                <div class="panel-body">
                    <strong><?= Html::encode($functionalCommittee->name) ?></strong><br>
                    <small class="text-muted">Oversight & Reporting</small>
                </div>
            </div>
            <?php endif; ?>

            <!-- Statistics -->
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-bar-chart"></i> Statistics</h3>
                </div>
                <div class="panel-body">
                    <div class="row text-center">
                        <div class="col-xs-4">
                            <h3 class="text-primary"><?= $model->getDirectReportsCount() ?></h3>
                            <small>Direct Reports</small>
                        </div>
                        <div class="col-xs-4">
                            <h3 class="text-info"><?= isset($subordinates) ? count($subordinates) : 0 ?></h3>
                            <small>Total Team</small>
                        </div>
                        <div class="col-xs-4">
                            <h3 class="text-success"><?= $model->managedDepartments ? count($model->managedDepartments) : 0 ?></h3>
                            <small>Departments</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.avatar-circle-sm {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background-color: #3498db;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}
</style>
