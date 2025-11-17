<?php
use yii\helpers\Html;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Department Performance Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #2c3e50; text-align: center; }
        .report-date { text-align: center; color: #7f8c8d; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #34495e; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .progress { background-color: #e9ecef; border-radius: 4px; height: 20px; margin: 5px 0; }
        .progress-bar { border-radius: 4px; text-align: center; color: white; font-size: 12px; line-height: 20px; }
        .bg-success { background-color: #28a745; }
        .bg-warning { background-color: #ffc107; color: black; }
        .bg-danger { background-color: #dc3545; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" class="btn btn-primary">Print Report</button>
        <button onclick="window.close()" class="btn btn-secondary">Close</button>
    </div>

    <h1>Department Performance Report</h1>
    <div class="report-date">Generated on: <?= date('Y-m-d H:i:s') ?></div>
    
    <table>
        <thead>
            <tr>
                <th>Department Name</th>
                <th>Description</th>
                <th>Company</th>
                <th>Department Head</th>
                <th>Members</th>
                <th>Performance Score</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($departments as $department): ?>
            <tr>
                <td><?= Html::encode($department->name) ?></td>
                <td><?= Html::encode($department->description) ?></td>
                <td><?= Html::encode($department->company->name ?? 'N/A') ?></td>
                <td><?= Html::encode($department->departmentHead->username ?? 'N/A') ?></td>
                <td><?= count($department->members) ?></td>
                <td>
                    <?php
                    $score = $department->getPerformanceScore();
                    $color = $department->getPerformanceColor();
                    ?>
                    <div class="progress">
                        <div class="progress-bar bg-<?= $color ?>" style="width: <?= $score ?>%;">
                            <?= $score ?>%
                        </div>
                    </div>
                </td>
                <td><?= Yii::$app->formatter->asDate($department->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>