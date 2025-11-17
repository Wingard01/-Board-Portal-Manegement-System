<?php
use yii\helpers\Html;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Action Items Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #2c3e50; text-align: center; }
        .report-date { text-align: center; color: #7f8c8d; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #34495e; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-warning { background-color: #ffc107; color: black; }
        .badge-info { background-color: #17a2b8; color: white; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-danger { background-color: #dc3545; color: white; }
        .text-danger { color: #dc3545; }
        .text-warning { color: #ffc107; }
        .font-weight-bold { font-weight: bold; }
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

    <h1>Action Items Report</h1>
    <div class="report-date">Generated on: <?= date('Y-m-d H:i:s') ?></div>
    
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Assigned To</th>
                <th>Meeting</th>
                <th>Agenda Item</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($actionItems as $item): ?>
            <tr>
                <td><?= Html::encode(\yii\helpers\StringHelper::truncate($item->description, 100)) ?></td>
                <td>
                    <span class="badge badge-<?= 
                        $item->status === 'pending' ? 'warning' : 
                        ($item->status === 'in_progress' ? 'info' : 
                        ($item->status === 'completed' ? 'success' : 'danger'))
                    ?>">
                        <?= ucfirst($item->status) ?>
                    </span>
                </td>
                <td class="<?= 
                    $item->due_date && $item->status !== 'completed' ? 
                    ($item->due_date < date('Y-m-d') ? 'text-danger font-weight-bold' : 
                    ($item->due_date == date('Y-m-d') ? 'text-warning font-weight-bold' : '')) : ''
                ?>">
                    <?= $item->due_date ? Yii::$app->formatter->asDate($item->due_date) : 'Not set' ?>
                </td>
                <td><?= Html::encode($item->assignedTo->username ?? 'N/A') ?></td>
                <td><?= Html::encode($item->meeting->title ?? 'N/A') ?></td>
                <td><?= Html::encode($item->agendaItem->title ?? 'N/A') ?></td>
                <td><?= Yii::$app->formatter->asDate($item->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>