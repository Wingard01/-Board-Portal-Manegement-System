<?php
use yii\helpers\Html;
?>
<div style="font-family: Arial, sans-serif;">
    <h1 style="text-align: center; color: #2c3e50;"><?= $title ?></h1>
    <p style="text-align: center; color: #7f8c8d;">Generated on: <?= date('Y-m-d H:i:s') ?></p>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #34495e; color: white;">
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Committee Name</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Type</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Board</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Members</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Meetings</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $index => $committee): ?>
            <tr style="<?= $index % 2 === 0 ? 'background-color: #f9f9f9;' : '' ?>">
                <td style="border: 1px solid #ddd; padding: 8px;"><?= Html::encode($committee['name']) ?></td>
                <td style="border: 1px solid #ddd; padding: 8px;"><?= Html::encode($committee['type']) ?></td>
                <td style="border: 1px solid #ddd; padding: 8px;"><?= Html::encode($committee['board_name']) ?></td>
                <td style="border: 1px solid #ddd; padding: 8px;"><?= $committee['members_count'] ?></td>
                <td style="border: 1px solid #ddd; padding: 8px;"><?= $committee['meetings_count'] ?></td>
                <td style="border: 1px solid #ddd; padding: 8px;"><?= ucfirst($committee['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>