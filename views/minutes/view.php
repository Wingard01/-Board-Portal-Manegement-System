<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Minutes */

$this->title = 'Minute Details #' . $model->id;
?>

<style>
    .minutes-view {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        min-height: 100vh;
        padding: 20px;
    }

    .minutes-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 82, 204, 0.1);
        overflow: hidden;
        border: 1px solid #e1e8f0;
        margin-bottom: 30px;
    }

    .minutes-header {
        background: linear-gradient(135deg, #0d47a1 0%, #0d47a1 100%);
        color: white;
        padding: 25px 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .header-title {
        flex: 1;
        min-width: 300px;
    }

    .header-title h1 {
        margin: 0;
        font-weight: 600;
        font-size: 1.8rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .header-title h1 i {
        font-size: 2rem;
    }

    .header-badge {
        background: rgba(255, 255, 255, 0.15);
        padding: 8px 20px;
        border-radius: 20px;
        backdrop-filter: blur(10px);
        font-size: 0.9rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        width: 100%;
        flex-wrap: wrap;
    }

    .btn-view-action {
        padding: 8px 20px;
        border-radius: 8px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        font-size: 0.9rem;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.15);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .btn-back:hover {
        background: rgba(255, 255, 255, 0.25);
        color: white;
        transform: translateY(-2px);
        text-decoration: none;
    }

    .btn-edit {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        color: #000;
    }

    .btn-edit:hover {
        background: linear-gradient(135deg, #e0a800 0%, #c79100 100%);
        color: #000;
        transform: translateY(-2px);
        text-decoration: none;
    }

    .btn-print {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }

    .btn-print:hover {
        background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
        color: white;
        transform: translateY(-2px);
        text-decoration: none;
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
        color: white;
    }

    .btn-delete:hover {
        background: linear-gradient(135deg, #bd2130 0%, #a71e2a 100%);
        color: white;
        transform: translateY(-2px);
        text-decoration: none;
    }

    .minutes-body {
        padding: 30px;
    }

    /* Status Row */
    .status-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .status-card {
        background: #f8f9fa;
        border: 1px solid #e1e8f0;
        border-radius: 8px;
        padding: 15px;
        transition: all 0.3s ease;
    }

    .status-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .card-label {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .card-label i {
        font-size: 0.9rem;
    }

    .card-value {
        font-weight: 600;
        color: #343a40;
        font-size: 1rem;
    }

    .status-badge {
        padding: 6px 15px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-draft { background: #6c757d; color: white; }
    .badge-pending_review { background: #ffc107; color: #000; }
    .badge-approved { background: #28a745; color: white; }
    .badge-rejected { background: #dc3545; color: white; }

    /* Content Section */
    .content-section {
        margin-bottom: 25px;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e3f2fd;
        color: #1565c0;
        font-weight: 600;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .section-header i {
        font-size: 1.2rem;
    }

    .content-box {
        background: #f8fafc;
        border: 1px solid #e1e8f0;
        border-radius: 8px;
        padding: 20px;
        line-height: 1.6;
        white-space: pre-wrap;
        font-size: 0.95rem;
        min-height: 150px;
    }

    /* User Info Section */
    .user-info-section {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .user-card {
        background: #f8f9fa;
        border: 1px solid #e1e8f0;
        border-radius: 8px;
        padding: 20px;
    }

    .user-card-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        color: #495057;
        font-weight: 600;
        font-size: 1rem;
    }

    .user-card-header i {
        font-size: 1.2rem;
    }

    .user-details {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-avatar {
        width: 50px;
        height: 50px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #1a73e8;
        border: 2px solid #e1e8f0;
    }

    .user-info {
        flex: 1;
    }

    .user-name {
        font-weight: 600;
        color: #343a40;
        margin-bottom: 4px;
    }

    .user-meta {
        font-size: 0.85rem;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .user-meta i {
        font-size: 0.8rem;
    }

    /* File Attachment */
    .file-section {
        margin-bottom: 25px;
    }

    .file-card {
        background: #f8f9fa;
        border: 1px solid #e1e8f0;
        border-radius: 8px;
        padding: 20px;
    }

    .file-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        color: #495057;
        font-weight: 600;
        font-size: 1rem;
    }

    .file-header i {
        font-size: 1.2rem;
    }

    .file-details {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .file-info {
        display: flex;
        align-items: center;
        gap: 15px;
        flex: 1;
    }

    .file-icon {
        font-size: 2.5rem;
    }

    .file-icon.pdf { color: #dc3545; }
    .file-icon.word { color: #1a73e8; }
    .file-icon.excel { color: #28a745; }
    .file-icon.ppt { color: #ff6b35; }
    .file-icon.txt { color: #6c757d; }
    .file-icon.default { color: #6c757d; }

    .file-text {
        flex: 1;
    }

    .file-name {
        font-weight: 600;
        color: #343a40;
        margin-bottom: 4px;
        word-break: break-all;
    }

    .file-path {
        font-size: 0.85rem;
        color: #6c757d;
        word-break: break-all;
    }

    .file-actions {
        display: flex;
        gap: 10px;
    }

    .btn-file-action {
        padding: 6px 15px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        border: none;
        color: white;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-view {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    }

    .btn-view:hover {
        background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
        transform: translateY(-2px);
        text-decoration: none;
        color: white;
    }

    .btn-download {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    }

    .btn-download:hover {
        background: linear-gradient(135deg, #1e7e34 0%, #155724 100%);
        transform: translateY(-2px);
        text-decoration: none;
        color: white;
    }

    /* Meeting Info */
    .meeting-section {
        margin-bottom: 20px;
    }

    .meeting-card {
        background: #f8f9fa;
        border: 1px solid #e1e8f0;
        border-radius: 8px;
        padding: 20px;
    }

    .meeting-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }

    .meeting-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .meeting-label {
        font-size: 0.85rem;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .meeting-label i {
        font-size: 0.8rem;
    }

    .meeting-value {
        font-weight: 600;
        color: #343a40;
        font-size: 1rem;
    }

    .meeting-value.meeting-id {
        color: #6f42c1;
    }

    /* Footer */
    .minutes-footer {
        padding: 15px 30px;
        background: #f8f9fa;
        border-top: 1px solid #e1e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .footer-info {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        color: #6c757d;
    }

    .footer-info i {
        font-size: 0.9rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .minutes-view {
            padding: 10px;
        }
        
        .minutes-header {
            padding: 20px;
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        
        .header-title {
            min-width: 100%;
            text-align: center;
        }
        
        .header-title h1 {
            justify-content: center;
        }
        
        .header-badge {
            align-self: center;
        }
        
        .action-buttons {
            justify-content: center;
        }
        
        .btn-view-action {
            flex: 1;
            min-width: 120px;
            justify-content: center;
        }
        
        .minutes-body {
            padding: 20px;
        }
        
        .file-details {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .file-actions {
            width: 100%;
            justify-content: flex-start;
        }
        
        .minutes-footer {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
    }

    @media (max-width: 576px) {
        .status-row {
            grid-template-columns: 1fr;
        }
        
        .user-info-section {
            grid-template-columns: 1fr;
        }
        
        .user-details {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
        
        .file-info {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
        
        .meeting-grid {
            grid-template-columns: 1fr;
        }
        
        .btn-view-action {
            min-width: 100%;
        }
    }
</style>

<div class="minutes-view">
    <div class="minutes-card">
        <!-- Header -->
        <div class="minutes-header">
            <div class="header-title">
                <h1>
                    <i class="fas fa-file-contract"></i>
                    <?= Html::encode($this->title) ?>
                </h1>
                <div class="header-badge">
                    <i class="fas fa-calendar-alt"></i>
                    Meeting: <?= Html::encode($model->meeting->title ?? 'Unknown Meeting') ?>
                </div>
            </div>

            <div class="action-buttons">
                <?= Html::a(
                    '<i class="fas fa-arrow-left"></i> Back to Meeting',
                    ['meetings/view', 'id' => $model->meeting_id],
                    ['class' => 'btn-view-action btn-back']
                ) ?>
                <?= Html::a(
                    '<i class="fas fa-edit"></i> Edit',
                    ['update', 'id' => $model->id],
                    ['class' => 'btn-view-action btn-edit']
                ) ?>
                <?= Html::a(
                    '<i class="fas fa-print"></i> Print',
                    ['print', 'id' => $model->id],
                    [
                        'class' => 'btn-view-action btn-print',
                        'target' => '_blank'
                    ]
                ) ?>
                <?= Html::a(
                    '<i class="fas fa-trash"></i> Delete',
                    ['delete', 'id' => $model->id],
                    [
                        'class' => 'btn-view-action btn-delete',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this minute?',
                            'method' => 'post',
                        ],
                    ]
                ) ?>
            </div>
        </div>

        <!-- Body -->
        <div class="minutes-body">
            <!-- Status & Information -->
            <div class="status-row">
                <div class="status-card">
                    <div class="card-label">
                        <i class="fas fa-info-circle"></i>
                        Status
                    </div>
                    <div class="card-value">
                        <?php
                        $statusClass = 'badge-draft';
                        switch($model->status) {
                            case 'draft': $statusClass = 'badge-draft'; break;
                            case 'pending_review': $statusClass = 'badge-pending_review'; break;
                            case 'approved': $statusClass = 'badge-approved'; break;
                            case 'rejected': $statusClass = 'badge-rejected'; break;
                        }
                        ?>
                        <span class="status-badge <?= $statusClass ?>">
                            <?= strtoupper(str_replace('_', ' ', $model->status)) ?>
                        </span>
                    </div>
                </div>

                <div class="status-card">
                    <div class="card-label">
                        <i class="fas fa-calendar-plus"></i>
                        Created At
                    </div>
                    <div class="card-value">
                        <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
                    </div>
                </div>

                <div class="status-card">
                    <div class="card-label">
                        <i class="fas fa-calendar-check"></i>
                        Updated At
                    </div>
                    <div class="card-value">
                        <?= Yii::$app->formatter->asDatetime($model->updated_at) ?>
                    </div>
                </div>

                <div class="status-card">
                    <div class="card-label">
                        <i class="fas fa-hashtag"></i>
                        Minute ID
                    </div>
                    <div class="card-value minute-id" style="cursor: pointer;" 
                         title="Click to copy" data-id="MIN-<?= str_pad($model->id, 4, '0', STR_PAD_LEFT) ?>">
                        MIN-<?= str_pad($model->id, 4, '0', STR_PAD_LEFT) ?>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="content-section">
                <div class="section-header">
                    <i class="fas fa-align-left"></i>
                    Content
                </div>
                <div class="content-box">
                    <?= nl2br(Html::encode($model->content ?? 'No content available')) ?>
                </div>
            </div>

            <!-- User Information -->
            <div class="user-info-section">
                <!-- Created By -->
                <div class="user-card">
                    <div class="user-card-header">
                        <i class="fas fa-user-edit"></i>
                        Created By
                    </div>
                    <?php if (isset($model->createdBy) && $model->createdBy): ?>
                        <div class="user-details">
                            <div class="user-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <div class="user-info">
                                <div class="user-name">
                                    <?= Html::encode($model->createdBy->username) ?>
                                </div>
                                <div class="user-meta">
                                    <?php if (isset($model->createdBy->email) && $model->createdBy->email): ?>
                                        <span><i class="fas fa-envelope"></i> <?= $model->createdBy->email ?></span>
                                    <?php endif; ?>
                                    <span><i class="fas fa-id-card"></i> ID: <?= $model->createdBy->id ?></span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-muted">System / Unknown</div>
                    <?php endif; ?>
                </div>

                <!-- Approved By -->
                <div class="user-card">
                    <div class="user-card-header">
                        <i class="fas fa-user-check"></i>
                        Approved By
                    </div>
                    <?php if (isset($model->approvedBy) && $model->approvedBy): ?>
                        <div class="user-details">
                            <div class="user-avatar">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="user-info">
                                <div class="user-name">
                                    <?= Html::encode($model->approvedBy->username) ?>
                                </div>
                                <div class="user-meta">
                                    <?php if (isset($model->approvedBy->email) && $model->approvedBy->email): ?>
                                        <span><i class="fas fa-envelope"></i> <?= $model->approvedBy->email ?></span>
                                    <?php endif; ?>
                                    <span><i class="fas fa-id-card"></i> ID: <?= $model->approvedBy->id ?></span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-muted">
                            <?= $model->status == 'approved' ? 'Not specified' : 'Not applicable' ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- File Attachment -->
            <?php if ($model->file_path): ?>
                <div class="file-section">
                    <div class="section-header">
                        <i class="fas fa-paperclip"></i>
                        Attached Document
                    </div>
                    <div class="file-card">
                        <?php 
                        $fileExt = pathinfo($model->file_path, PATHINFO_EXTENSION);
                        $iconClass = 'fas fa-file default';
                        if (in_array(strtolower($fileExt), ['pdf'])) {
                            $iconClass = 'fas fa-file-pdf pdf';
                        } elseif (in_array(strtolower($fileExt), ['doc', 'docx'])) {
                            $iconClass = 'fas fa-file-word word';
                        } elseif (in_array(strtolower($fileExt), ['xls', 'xlsx'])) {
                            $iconClass = 'fas fa-file-excel excel';
                        } elseif (in_array(strtolower($fileExt), ['ppt', 'pptx'])) {
                            $iconClass = 'fas fa-file-powerpoint ppt';
                        } elseif (in_array(strtolower($fileExt), ['txt'])) {
                            $iconClass = 'fas fa-file-alt txt';
                        }
                        ?>
                        
                        <div class="file-details">
                            <div class="file-info">
                                <div class="file-icon <?= str_replace('fas fa-file-', '', $iconClass) ?>">
                                    <i class="<?= $iconClass ?>"></i>
                                </div>
                                <div class="file-text">
                                    <div class="file-name">
                                        <?= basename($model->file_path) ?>
                                    </div>
                                    <div class="file-path">
                                        <?= $model->file_path ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="file-actions">
                                <?php 
                                $fullPath = Yii::getAlias('@webroot/' . $model->file_path);
                                if (file_exists($fullPath)): 
                                    $fileUrl = Url::to('@web/' . $model->file_path, true);
                                ?>
                                    <a href="<?= $fileUrl ?>" 
                                       target="_blank" 
                                       class="btn-file-action btn-view"
                                       title="View Document">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="<?= $fileUrl ?>" 
                                       download 
                                       class="btn-file-action btn-download"
                                       title="Download Document">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                <?php else: ?>
                                    <span class="badge badge-warning p-2">
                                        <i class="fas fa-exclamation-triangle"></i> File not found
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Meeting Information -->
            <div class="meeting-section">
                <div class="section-header">
                    <i class="fas fa-calendar-alt"></i>
                    Meeting Information
                </div>
                <div class="meeting-card">
                    <div class="meeting-grid">
                        <div class="meeting-item">
                            <div class="meeting-label">
                                <i class="fas fa-heading"></i>
                                Meeting Title
                            </div>
                            <div class="meeting-value">
                                <?= Html::encode($model->meeting->title ?? 'Unknown Meeting') ?>
                            </div>
                        </div>

                        <div class="meeting-item">
                            <div class="meeting-label">
                                <i class="fas fa-clock"></i>
                                Meeting Date
                            </div>
                            <div class="meeting-value">
                                <?= $model->meeting->start_time ? Yii::$app->formatter->asDatetime($model->meeting->start_time) : 'Not scheduled' ?>
                            </div>
                        </div>

                        <div class="meeting-item">
                            <div class="meeting-label">
                                <i class="fas fa-map-marker-alt"></i>
                                Location
                            </div>
                            <div class="meeting-value">
                                <?= Html::encode($model->meeting->location ?? 'Not specified') ?>
                            </div>
                        </div>

                        <div class="meeting-item">
                            <div class="meeting-label">
                                <i class="fas fa-hashtag"></i>
                                Meeting ID
                            </div>
                            <div class="meeting-value meeting-id">
                                MTG-<?= $model->meeting->id ?? 'N/A' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="minutes-footer">
            <div class="footer-info">
                <i class="fas fa-info-circle"></i>
                <span>Last updated: <?= Yii::$app->formatter->asRelativeTime($model->updated_at) ?></span>
            </div>
            <div class="footer-info">
                <i class="fas fa-history"></i>
                <span>Record created: <?= Yii::$app->formatter->asDate($model->created_at, 'long') ?></span>
            </div>
        </div>
    </div>
</div>

<?php
$js = <<<JS
$(document).ready(function() {
    // Copy minute ID functionality
    $('.minute-id').on('click', function() {
        var textToCopy = $(this).data('id') || $(this).text();
        var originalText = $(this).html();
        
        // Create temporary textarea
        var tempTextArea = $('<textarea>');
        $('body').append(tempTextArea);
        tempTextArea.val(textToCopy).select();
        
        try {
            var successful = document.execCommand('copy');
            if (successful) {
                // Show success feedback
                $(this).html('<i class="fas fa-check"></i> Copied!');
                setTimeout(function() {
                    $(this).html(originalText);
                }.bind($(this)), 2000);
            }
        } catch (err) {
            console.log('Oops, unable to copy: ', err);
        }
        
        tempTextArea.remove();
    });
    
    // Add hover effects to cards
    $('.status-card, .user-card, .file-card, .meeting-card').on('mouseenter', function() {
        $(this).css({
            'transform': 'translateY(-2px)',
            'box-shadow': '0 4px 12px rgba(0, 0, 0, 0.1)'
        });
    }).on('mouseleave', function() {
        $(this).css({
            'transform': 'translateY(0)',
            'box-shadow': 'none'
        });
    });
    
    // Content box hover effect
    $('.content-box').on('mouseenter', function() {
        $(this).css('box-shadow', '0 4px 15px rgba(0, 0, 0, 0.1)');
    }).on('mouseleave', function() {
        $(this).css('box-shadow', 'none');
    });
    
    // Button hover effects
    $('.btn-view-action, .btn-file-action').on('mouseenter', function() {
        $(this).css('transform', 'translateY(-2px)');
    }).on('mouseleave', function() {
        $(this).css('transform', 'translateY(0)');
    });
    
    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function(event) {
        if (this.hash !== "") {
            event.preventDefault();
            var hash = this.hash;
            $('html, body').animate({
                scrollTop: $(hash).offset().top - 100
            }, 800);
        }
    });
});
JS;

$this->registerJs($js);
?>

<!-- Add Font Awesome if not already added -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">