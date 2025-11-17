<?php
use yii\helpers\Html;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Meetings Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #2c3e50; text-align: center; }
        .report-date { text-align: center; color: #7f8c8d; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #34495e; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-primary { background-color: #007bff; color: white; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-danger { background-color: #dc3545; color: white; }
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

    <h1>Meetings Report</h1>
    <div class="report-date">Generated on: <?= date('Y-m-d H:i:s') ?></div>
    
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Location</th>
                <th>Status</th>
                <th>Participants</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($meetings as $meeting): ?>
            <tr>
                <td><?= Html::encode($meeting->title) ?></td>
                <td><?= Html::encode($meeting->description) ?></td>
                <td><?= Yii::$app->formatter->asDatetime($meeting->start_time) ?></td>
                <td><?= Yii::$app->formatter->asDatetime($meeting->end_time) ?></td>
                <td><?= Html::encode($meeting->location) ?></td>
                <td>
                    <span class="badge badge-<?= 
                        $meeting->status === 'scheduled' ? 'primary' : 
                        ($meeting->status === 'completed' ? 'success' : 'danger')
                    ?>">
                        <?= ucfirst($meeting->status) ?>
                    </span>
                </td>
                <td><?= count($meeting->participants) ?></td>
                <td><?= Yii::$app->formatter->asDate($meeting->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>