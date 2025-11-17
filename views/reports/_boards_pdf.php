<?php
use yii\helpers\Html;
?>
<div style="font-family: Arial, sans-serif;">
    <h1 style="text-align: center; color: #2c3e50;"><?= $title ?></h1>
    <p style="text-align: center; color: #7f8c8d;">Generated on: <?= date('Y-m-d H:i:s') ?></p>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <thead>
            <tr style="background-color: #34495e; color: white;">
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Board Name</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Description</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Company</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Members</th>
                <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Created Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $index => $board): ?>
            <tr style="<?= $index % 2 === 0 ? 'background-color: #f9f9f9;' : '' ?>">
                <td style="border: 1px solid #ddd; padding: 8px;"><?= Html::encode($board->name) ?></td>
                <td style="border: 1px solid #ddd; padding: 8px;"><?= Html::encode($board->description) ?></td>
                <td style="border: 1px solid #ddd; padding: 8px;"><?= Html::encode($board->company->name ?? 'N/A') ?></td>
                <td style="border: 1px solid #ddd; padding: 8px;"><?= count($board->boardMembers) ?></td>
                <td style="border: 1px solid #ddd; padding: 8px;"><?= Yii::$app->formatter->asDate($board->created_at) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>