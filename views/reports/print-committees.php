<?php
use yii\helpers\Html;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Committee Performance Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #2c3e50; text-align: center; }
        .report-date { text-align: center; color: #7f8c8d; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #34495e; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-secondary { background-color: #6c757d; color: white; }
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

    <h1>Committee Performance Report</h1>
    <div class="report-date">Generated on: <?= date('Y-m-d H:i:s') ?></div>
    
    <table>
        <thead>
            <tr>
                <th>Committee Name</th>
                <th>Description</th>
                <th>Company</th>
                <th>Department</th>
                <th>Members</th>
                <th>Status</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($committees as $committee): ?>
            <tr>
                <td><?= Html::encode($committee->name) ?></td>
                <td><?= Html::encode($committee->description) ?></td>
                <td><?= Html::encode($committee->company->name ?? 'N/A') ?></td>
                <td><?= Html::encode($committee->department->name ?? 'N/A') ?></td>
                <td><?= count($committee->members) ?></td>
                <td>
                    <span class="badge badge-<?= $committee->status === 'active' ? 'success' : 'secondary' ?>">
                        <?= ucfirst($committee->status) ?>
                    </span>
                </td>
                <td><?= Yii::$app->formatter->asDate($committee->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>