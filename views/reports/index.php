<?php
use yii\helpers\Html;

$this->title = 'Reports Dashboard';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="reports-index">
    <div class="row">
        <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
            <p class="lead">Generate and view various organizational reports</p>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-user-clock fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Attendance Report</h5>
                    <p class="card-text">Track employee attendance, absences, and late arrivals</p>
                    <?= Html::a('Generate Report', ['attendance'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-file-contract fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Resolutions Report</h5>
                    <p class="card-text">Monitor board and shareholder resolutions status</p>
                    <?= Html::a('Generate Report', ['resolutions'], ['class' => 'btn btn-success']) ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Performance Report</h5>
                    <p class="card-text">Analyze employee performance metrics and ratings</p>
                    <?= Html::a('Generate Report', ['performance'], ['class' => 'btn btn-warning']) ?>
                </div>
            </div>
        </div>
    </div>
</div>