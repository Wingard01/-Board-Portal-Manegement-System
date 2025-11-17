<?php
use yii\helpers\Html;
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #2c3e50; text-align: center; }
        .report-date { text-align: center; color: #7f8c8d; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #34495e; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; }
        .badge-danger { background-color: #dc3545; color: white; }
        .badge-primary { background-color: #007bff; color: white; }
        .badge-success { background-color: #28a745; color: white; }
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

    <h1>User Management Report</h1>
    <div class="report-date">Generated on: <?= date('Y-m-d H:i:s') ?></div>
    
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Full Name</th>
                <th>Role</th>
                <th>Level</th>
                <th>Company</th>
                <th>Phone</th>
                <th>Created Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= Html::encode($user->username) ?></td>
                <td><?= Html::encode($user->email) ?></td>
                <td><?= Html::encode($user->getFullName()) ?></td>
                <td>
                    <?php
                    $roleColors = [
                        'superadmin' => 'danger',
                        'GroupCEO' => 'primary',
                        'CompanyCEO' => 'success',
                        'GroupBM' => 'info',
                        'CompanyBM' => 'warning',
                        'admin' => 'secondary'
                    ];
                    $color = $roleColors[$user->role_name] ?? 'secondary';
                    ?>
                    <span class="badge badge-<?= $color ?>">
                        <?= Html::encode($user->role_name ?? 'N/A') ?>
                    </span>
                </td>
                <td><?= Html::encode($user->role_level ?? 'N/A') ?></td>
                <td><?= Html::encode($user->company->name ?? 'N/A') ?></td>
                <td><?= Html::encode($user->phone ?? 'N/A') ?></td>
                <td><?= Yii::$app->formatter->asDate($user->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>