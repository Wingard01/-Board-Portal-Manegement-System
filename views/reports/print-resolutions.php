<?php
use yii\helpers\Html;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Resolutions Tracking Report</title>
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
        .badge-info { background-color: #17a2b8; color: white; }
        .badge-warning { background-color: #ffc107; color: black; }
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

    <h1>Resolutions Tracking Report</h1>
    <div class="report-date">Generated on: <?= date('Y-m-d H:i:s') ?></div>
    
    <table>
        <thead>
            <tr>
                <th>Resolution Text</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Meeting</th>
                <th>Meeting Date</th>
                <th>Created By</th>
                <th>Approved By</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resolutions as $resolution): ?>
            <tr>
                <td><?= Html::encode(\yii\helpers\StringHelper::truncate($resolution->resolution_text, 100)) ?></td>
                <td>
                    <span class="badge badge-<?= 
                        $resolution->status === 'proposed' ? 'primary' : 
                        ($resolution->status === 'approved' ? 'success' : 
                        ($resolution->status === 'rejected' ? 'danger' : 'info'))
                    ?>">
                        <?= ucfirst($resolution->status) ?>
                    </span>
                </td>
                <td>
                    <?php if ($resolution->priority): ?>
                        <?php
                        $priorityColors = [1 => 'danger', 2 => 'warning', 3 => 'info', 4 => 'secondary'];
                        $priorityLabels = [1 => 'High', 2 => 'Medium', 3 => 'Low', 4 => 'Lowest'];
                        $color = $priorityColors[$resolution->priority] ?? 'secondary';
                        $label = $priorityLabels[$resolution->priority] ?? $resolution->priority;
                        ?>
                        <span class="badge badge-<?= $color ?>"><?= $label ?></span>
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td><?= Html::encode($resolution->meeting->title ?? 'N/A') ?></td>
                <td><?= $resolution->meeting ? Yii::$app->formatter->asDatetime($resolution->meeting->start_time) : 'N/A' ?></td>
                <td><?= Html::encode($resolution->createdBy->username ?? 'N/A') ?></td>
                <td><?= Html::encode($resolution->approvedBy->username ?? 'N/A') ?></td>
                <td><?= Yii::$app->formatter->asDate($resolution->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>