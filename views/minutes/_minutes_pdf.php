<?php
use yii\helpers\Html;
use yii\helpers\Url;

$css = <<<CSS
.meeting-details-view {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.header-section {
    background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
    color: white;
    padding: 25px 30px;
    border-radius: 12px;
    margin-bottom: 30px;
    box-shadow: 0 4px 15px rgba(26, 115, 232, 0.15);
}

.header-section h1 {
    margin: 0 0 15px 0;
    font-size: 28px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
}

.header-section h1 i {
    font-size: 24px;
}

.meeting-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.info-card {
    background: rgba(255, 255, 255, 0.15);
    border-radius: 8px;
    padding: 15px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.info-card:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
}

.info-label {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    opacity: 0.9;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.info-value {
    font-size: 16px;
    font-weight: 500;
}

.minutes-section {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    border: 1px solid #e3e8f0;
}

.section-header {
    background: linear-gradient(135deg, #f0f7ff 0%, #e8f4ff 100%);
    padding: 20px 25px;
    border-bottom: 2px solid #c2dcff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-header h3 {
    margin: 0;
    color: #1a73e8;
    font-size: 20px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-actions {
    display: flex;
    gap: 10px;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(26, 115, 232, 0.25);
}

.action-btn.secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
}

.minutes-table-container {
    overflow-x: auto;
    padding: 20px;
}

.minutes-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
}

.minutes-table thead {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
}

.minutes-table th {
    color: #1a73e8;
    font-weight: 600;
    padding: 16px 15px;
    text-align: left;
    border-bottom: 2px solid #c2dcff;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.minutes-table td {
    padding: 18px 15px;
    border-bottom: 1px solid #e3e8f0;
    vertical-align: top;
}

.minutes-table tbody tr:nth-child(even) {
    background-color: #f8fafc;
}

.minutes-table tbody tr:hover {
    background-color: #e3f2fd;
}

.minute-number {
    text-align: center;
    font-weight: 600;
    color: #1a73e8;
    width: 50px;
}

.content-cell {
    min-width: 400px;
    max-width: 500px;
}

.minute-content {
    background: #f8fafc;
    border: 1px solid #e3e8f0;
    border-radius: 6px;
    padding: 12px;
    margin: 8px 0;
    max-height: 150px;
    overflow-y: auto;
    font-size: 14px;
    line-height: 1.5;
}

.minute-content::-webkit-scrollbar {
    width: 6px;
}

.minute-content::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.minute-content::-webkit-scrollbar-thumb {
    background: #c2dcff;
    border-radius: 3px;
}

.minute-content::-webkit-scrollbar-thumb:hover {
    background: #1a73e8;
}

.attachment-info {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 8px;
    padding: 4px 8px;
    background: #e8f4ff;
    border-radius: 4px;
    font-size: 12px;
    color: #1a73e8;
}

.attachment-info i {
    font-size: 11px;
}

.status-cell {
    width: 120px;
}

.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: center;
    min-width: 80px;
}

.status-draft {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    color: white;
}

.status-pending_review {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
    color: #000;
}

.status-approved {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    color: white;
}

.status-rejected {
    background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
    color: white;
}

.user-cell {
    min-width: 150px;
}

.user-info {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-weight: 600;
    color: #2c3e50;
}

.user-email {
    font-size: 12px;
    color: #6c757d;
    margin-top: 2px;
}

.actions-cell {
    width: 100px;
    text-align: center;
}

.action-icons {
    display: flex;
    gap: 8px;
    justify-content: center;
}

.action-icon {
    color: #1a73e8;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.2s ease;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    background: #e8f4ff;
}

.action-icon:hover {
    color: #0d47a1;
    background: #c2dcff;
    transform: translateY(-2px);
}

.no-minutes {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.no-minutes i {
    font-size: 48px;
    color: #c2dcff;
    margin-bottom: 15px;
    display: block;
}

.no-minutes h4 {
    font-size: 18px;
    margin: 0 0 10px 0;
    color: #495057;
}

.no-minutes p {
    margin: 0;
    font-size: 14px;
}

.quick-actions {
    background: #f8fafc;
    border-radius: 8px;
    padding: 20px;
    margin-top: 20px;
    border: 1px solid #e3e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.quick-actions-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.quick-actions-info i {
    color: #1a73e8;
    font-size: 18px;
}

.quick-actions-buttons {
    display: flex;
    gap: 10px;
}

@media (max-width: 768px) {
    .meeting-details-view {
        padding: 15px;
    }
    
    .header-section {
        padding: 20px;
    }
    
    .meeting-info-grid {
        grid-template-columns: 1fr;
    }
    
    .section-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .section-actions {
        width: 100%;
    }
    
    .action-btn {
        flex: 1;
        justify-content: center;
    }
    
    .quick-actions {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .quick-actions-buttons {
        flex-direction: column;
    }
}
CSS;

$this->registerCss($css);
?>

<div class="meeting-details-view">
    <!-- Header Section -->
    <div class="header-section">
        <h1>
            <i class="fas fa-calendar-alt"></i> <?= Html::encode($meeting->title) ?>
        </h1>
        
        <div class="meeting-info-grid">
            <div class="info-card">
                <div class="info-label">
                    <i class="fas fa-clock"></i> Date & Time
                </div>
                <div class="info-value">
                    <?= Yii::$app->formatter->asDatetime($meeting->start_time, 'long') ?>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-label">
                    <i class="fas fa-map-marker-alt"></i> Location
                </div>
                <div class="info-value">
                    <?= Html::encode($meeting->location) ?>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-label">
                    <i class="fas fa-user-tie"></i> Chairperson
                </div>
                <div class="info-value">
                    <?= $meeting->chairperson ?? 'Not specified' ?>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-label">
                    <i class="fas fa-user-edit"></i> Secretary
                </div>
                <div class="info-value">
                    <?= $meeting->secretary ?? 'Not specified' ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Minutes Section -->
    <div class="minutes-section">
        <div class="section-header">
            <h3>
                <i class="fas fa-file-alt"></i> Meeting Minutes
            </h3>
            <div class="section-actions">
                <?= Html::a('<i class="fas fa-plus"></i> Add Minutes', 
                    ['minutes/create', 'meeting_id' => $meeting->id], 
                    ['class' => 'action-btn']) ?>
                <?= Html::a('<i class="fas fa-print"></i> Generate PDF', 
                    ['minutes/generate-pdf', 'meeting_id' => $meeting->id], 
                    ['class' => 'action-btn secondary', 'target' => '_blank']) ?>
            </div>
        </div>

        <div class="minutes-table-container">
            <?php if (empty($minutes)): ?>
                <div class="no-minutes">
                    <i class="fas fa-inbox"></i>
                    <h4>No minutes recorded yet</h4>
                    <p>Click "Add Minutes" to start recording meeting proceedings</p>
                </div>
            <?php else: ?>
                <table class="minutes-table">
                    <thead>
                        <tr>
                            <th class="minute-number">#</th>
                            <th>Content</th>
                            <th class="status-cell">Status</th>
                            <th class="user-cell">Created By</th>
                            <th class="user-cell">Approved By</th>
                            <th class="actions-cell">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $counter = 1; ?>
                        <?php foreach ($minutes as $minute): ?>
                        <tr>
                            <td class="minute-number"><?= $counter++ ?></td>
                            <td class="content-cell">
                                <div class="minute-content">
                                    <?= nl2br(Html::encode($minute->content)) ?>
                                </div>
                                <?php if ($minute->file_path): ?>
                                <div class="attachment-info">
                                    <i class="fas fa-paperclip"></i>
                                    <?= basename($minute->file_path) ?>
                                </div>
                                <?php endif; ?>
                                <div style="font-size: 12px; color: #6c757d; margin-top: 8px;">
                                    <i class="fas fa-calendar"></i> 
                                    <?= Yii::$app->formatter->asDate($minute->created_at, 'medium') ?>
                                </div>
                            </td>
                            <td class="status-cell">
                                <?php
                                $statusClass = '';
                                switch ($minute->status) {
                                    case 'draft': $statusClass = 'status-draft'; break;
                                    case 'pending_review': $statusClass = 'status-pending_review'; break;
                                    case 'approved': $statusClass = 'status-approved'; break;
                                    case 'rejected': $statusClass = 'status-rejected'; break;
                                    default: $statusClass = 'status-draft';
                                }
                                ?>
                                <span class="status-badge <?= $statusClass ?>">
                                    <?= ucfirst($minute->status) ?>
                                </span>
                            </td>
                            <td class="user-cell">
                                <?php if ($minute->createdBy): ?>
                                    <div class="user-info">
                                        <div class="user-name"><?= Html::encode($minute->createdBy->username) ?></div>
                                        <?php if ($minute->createdBy->email): ?>
                                            <div class="user-email"><?= $minute->createdBy->email ?></div>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #6c757d;">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="user-cell">
                                <?php if ($minute->approvedBy): ?>
                                    <div class="user-info">
                                        <div class="user-name"><?= Html::encode($minute->approvedBy->username) ?></div>
                                        <?php if ($minute->approvedBy->email): ?>
                                            <div class="user-email"><?= $minute->approvedBy->email ?></div>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #6c757d;">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions-cell">
                                <div class="action-icons">
                                    <?= Html::a('<i class="fas fa-edit"></i>', 
                                        ['minutes/update', 'id' => $minute->id], 
                                        ['class' => 'action-icon', 'title' => 'Edit']) ?>
                                    <?= Html::a('<i class="fas fa-trash"></i>', 
                                        ['minutes/delete', 'id' => $minute->id], 
                                        ['class' => 'action-icon', 
                                         'title' => 'Delete',
                                         'data' => [
                                            'confirm' => 'Are you sure you want to delete this minute?',
                                            'method' => 'post',
                                         ]]) ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Quick Actions -->
    <?php if (!empty($minutes)): ?>
    <div class="quick-actions">
        <div class="quick-actions-info">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong>Total Minutes:</strong> <?= count($minutes) ?> 
                • <strong>Last Updated:</strong> <?= Yii::$app->formatter->asRelativeTime($minutes[0]->updated_at) ?>
            </div>
        </div>
        <div class="quick-actions-buttons">
            <?= Html::a('<i class="fas fa-file-export"></i> Export', 
                ['minutes/export', 'meeting_id' => $meeting->id], 
                ['class' => 'action-btn secondary']) ?>
            <?= Html::a('<i class="fas fa-envelope"></i> Email Report', 
                ['minutes/email-report', 'meeting_id' => $meeting->id], 
                ['class' => 'action-btn secondary']) ?>
        </div>
    </div>
    <?php endif; ?>
</div>