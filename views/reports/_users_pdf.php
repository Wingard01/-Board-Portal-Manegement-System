<?php
use yii\helpers\Html;
?>
<h1>User Report</h1>
<table border="1" cellspacing="0" cellpadding="5" width="100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Company</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($allModels as $i => $user): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= Html::encode($user['username']) ?></td>
            <td><?= Html::encode($user['email']) ?></td>
            <td><?= Html::encode($user['role_name']) ?></td>
            <td><?= isset($user['company']['name']) ? Html::encode($user['company']['name']) : '-' ?></td>
            <td><?= Html::encode($user['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
