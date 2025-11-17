<?php
use yii\helpers\Html;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Documents Report</title>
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
        .badge-warning { background-color: #ffc107; color: black; }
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

    <h1>Documents Report</h1>
    <div class="report-date">Generated on: <?= date('Y-m-d H:i:s') ?></div>
    
    <table>
        <thead>
            <tr>
                <th>File Name</th>
                <th>Document Type</th>
                <th>File Type</th>
                <th>File Size</th>
                <th>Uploaded By</th>
                <th>Meeting</th>
                <th>Agenda Item</th>
                <th>Status</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($documents as $document): ?>
            <tr>
                <td><?= Html::encode($document->file_name) ?></td>
                <td><?= Html::encode($document->document_type) ?></td>
                <td><?= Html::encode($document->file_type) ?></td>
                <td><?= Yii::$app->formatter->asShortSize($document->file_size ?? 0) ?></td>
                <td><?= Html::encode($document->uploader->username ?? 'N/A') ?></td>
                <td><?= Html::encode($document->meeting->title ?? 'N/A') ?></td>
                <td><?= Html::encode($document->agendaItem->title ?? 'N/A') ?></td>
                <td>
                    <span class="badge badge-<?= 
                        $document->status === 'active' ? 'success' : 
                        ($document->status === 'archived' ? 'warning' : 'danger')
                    ?>">
                        <?= ucfirst($document->status) ?>
                    </span>
                </td>
                <td><?= Yii::$app->formatter->asDate($document->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>