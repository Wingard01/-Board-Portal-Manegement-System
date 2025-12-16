<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Minutes */

$this->title = 'Minute Details: ' . ($model->meeting->title ?? 'Meeting Minutes');
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['meetings/index']];
$this->params['breadcrumbs'][] = ['label' => $model->meeting->title ?? 'Meeting', 'url' => ['meetings/view', 'id' => $model->meeting_id]];
$this->params['breadcrumbs'][] = 'Minutes Details';
?>

<style>
    .minutes-view {
        background: #f8f9fa;
        min-height: calc(100vh - 120px);
        padding: 20px;
    }

    .double-line {
        border: 0;
        border-top: 2px solid #1a73e8;
        height: 2px;
        margin: 8px 0 20px;
        position: relative;
    }
    .double-line::after {
        content: '';
        display: block;
        width: 100%;
        border-top: 2px solid #1a73e8;
        position: absolute;
        top: 3px;
        left: 0;
    }

    /* Form header style */
    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10,12,14);
        margin: 0;
        padding-top: 5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .form-header i { font-size: 1.1rem; color: rgb(10,12,14); }
    .icon-circle {
        background-color: #fff;
        border: 2px solid #000;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 15px;
        height: 15px;
    }
    .icon-circle i { font-size: 10px; color: #000; }

    /* Compact form styling */
    label {
        font-weight: 700;
        color: #4b4a4aff;
        font-size: 0.9rem;
        margin-bottom: 4px;
    }
    
    .info-card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid #dee2e6;
    }
    
    .info-section {
        margin-bottom: 25px;
    }
    
    .info-section:last-child {
        margin-bottom: 0;
    }
    
    .info-row {
        display: flex;
        margin-bottom: 15px;
        align-items: flex-start;
    }
    
    .info-label {
        flex: 0 0 150px;
        font-weight: 600;
        color: #4b4a4aff;
        font-size: 0.9rem;
        padding-right: 15px;
    }
    
    .info-value {
        flex: 1;
        color: #212529;
        font-size: 0.9rem;
        line-height: 1.4;
    }
    
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .status-draft { background: #6c757d; color: white; }
    .status-pending_review { background: #ffc107; color: #000; }
    .status-approved { background: #28a745; color: white; }
    .status-rejected { background: #dc3545; color: white; }
    
    .content-box {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 15px;
        min-height: 150px;
        font-size: 0.9rem;
        line-height: 1.6;
        white-space: pre-wrap;
    }
    
    /* File attachment styles */
    .file-attachment {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .file-icon {
        font-size: 2rem;
    }
    
    .file-icon.pdf { color: #dc3545; }
    .file-icon.word { color: #1a73e8; }
    .file-icon.excel { color: #28a745; }
    .file-icon.ppt { color: #ff6b35; }
    .file-icon.txt { color: #6c757d; }
    .file-icon.default { color: #6c757d; }
    
    .file-details {
        flex: 1;
    }
    
    .file-name {
        font-weight: 600;
        color: #212529;
        font-size: 0.9rem;
        margin-bottom: 2px;
    }
    
    .file-info {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    .file-actions {
        display: flex;
        gap: 8px;
    }
    
    .btn-action {
        padding: 4px 12px;
        font-size: 0.8rem;
        border-radius: 4px;
        border: 1px solid #dee2e6;
        background: white;
        color: #495057;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s ease;
    }
    
    .btn-action:hover {
        background: #f8f9fa;
        color: #212529;
        text-decoration: none;
    }
    
    .btn-view { border-color: #1a73e8; color: #1a73e8; }
    .btn-view:hover { background: #1a73e8; color: white; }
    
    .btn-download { border-color: #28a745; color: #28a745; }
    .btn-download:hover { background: #28a745; color: white; }
    
    /* User info */
    .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .user-avatar {
        width: 32px;
        height: 32px;
        background: #e9ecef;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: #6c757d;
    }
    
    .user-details {
        flex: 1;
    }
    
    .user-name {
        font-weight: 600;
        color: #212529;
        font-size: 0.9rem;
    }
    
    .user-email {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    /* Action buttons */
    .action-buttons {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        margin-top: 20px;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }
    
    .btn-primary {
        background-color: #1a73e8;
        border-color: #1a73e8;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        border-radius: 4px;
    }
    
    .btn-primary:hover {
        background-color: #0d62d9;
        border-color: #0d62d9;
        color: white;
        text-decoration: none;
    }
    
    .btn-secondary {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #495057;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        border-radius: 4px;
    }
    
    .btn-secondary:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #495057;
        text-decoration: none;
    }
    
    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        border-radius: 4px;
    }
    
    .btn-danger:hover {
        background-color: #bd2130;
        border-color: #bd2130;
        color: white;
        text-decoration: none;
    }
    
    /* Meeting info grid */
    .meeting-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }
    
    .meeting-item {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 10px;
    }
    
    .meeting-label {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .meeting-value {
        font-weight: 600;
        color: #212529;
        font-size: 0.9rem;
    }
    
    /* Footer info */
    .footer-info {
        display: flex;
        justify-content: space-between;
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #dee2e6;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .info-row {
            flex-direction: column;
            gap: 5px;
        }
        
        .info-label {
            flex: none;
            width: 100%;
            padding-right: 0;
        }
        
        .meeting-grid {
            grid-template-columns: 1fr;
        }
        
        .action-buttons {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .file-attachment {
            flex-direction: column;
            text-align: center;
        }
        
        .file-actions {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="minutes-view">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- Header with title -->
                <h4 class="form-header mb-3">
                    <span class="icon-circle">
                        <i class="fa fa-file-alt"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Main content card -->
                <div class="info-card">
                    <!-- Status and Basic Info -->
                    <div class="info-section">
                        <div class="info-row">
                            <div class="info-label">Status:</div>
                            <div class="info-value">
                                <?php
                                $statusClass = 'status-draft';
                                switch($model->status) {
                                    case 'draft': $statusClass = 'status-draft'; break;
                                    case 'pending_review': $statusClass = 'status-pending_review'; break;
                                    case 'approved': $statusClass = 'status-approved'; break;
                                    case 'rejected': $statusClass = 'status-rejected'; break;
                                }
                                ?>
                                <span class="status-badge <?= $statusClass ?>">
                                    <?= strtoupper(str_replace('_', ' ', $model->status)) ?>
                                </span>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-label">Created At:</div>
                            <div class="info-value">
                                <?= Yii::$app->formatter->asDatetime($model->created_at) ?>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-label">Last Updated:</div>
                            <div class="info-value">
                                <?= Yii::$app->formatter->asDatetime($model->updated_at) ?>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-label">Minute ID:</div>
                            <div class="info-value">
                                <code>MIN-<?= str_pad($model->id, 4, '0', STR_PAD_LEFT) ?></code>
                            </div>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="info-section">
                        <div class="info-row">
                            <div class="info-label">Content:</div>
                            <div class="info-value">
                                <div class="content-box">
                                    <?= nl2br(Html::encode($model->content ?? 'No content available')) ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Users Information -->
                    <div class="info-section">
                        <div class="info-row">
                            <div class="info-label">Created By:</div>
                            <div class="info-value">
                                <?php if (isset($model->createdBy) && $model->createdBy): ?>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            <i class="fa fa-user"></i>
                                        </div>
                                        <div class="user-details">
                                            <div class="user-name">
                                                <?= Html::encode($model->createdBy->username) ?>
                                            </div>
                                            <?php if (isset($model->createdBy->email) && $model->createdBy->email): ?>
                                                <div class="user-email">
                                                    <?= $model->createdBy->email ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">Not specified</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if ($model->status == 'approved'): ?>
                        <div class="info-row">
                            <div class="info-label">Approved By:</div>
                            <div class="info-value">
                                <?php if (isset($model->approvedBy) && $model->approvedBy): ?>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            <i class="fa fa-user-check"></i>
                                        </div>
                                        <div class="user-details">
                                            <div class="user-name">
                                                <?= Html::encode($model->approvedBy->username) ?>
                                            </div>
                                            <?php if (isset($model->approvedBy->email) && $model->approvedBy->email): ?>
                                                <div class="user-email">
                                                    <?= $model->approvedBy->email ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted">Not specified</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- File Attachment -->
                    <?php if ($model->file_path): ?>
                    <div class="info-section">
                        <div class="info-row">
                            <div class="info-label">Attached Document:</div>
                            <div class="info-value">
                                <div class="file-attachment">
                                    <?php 
                                    $fileExt = pathinfo($model->file_path, PATHINFO_EXTENSION);
                                    $iconClass = 'fa fa-file default';
                                    if (in_array(strtolower($fileExt), ['pdf'])) {
                                        $iconClass = 'fa fa-file-pdf pdf';
                                    } elseif (in_array(strtolower($fileExt), ['doc', 'docx'])) {
                                        $iconClass = 'fa fa-file-word word';
                                    } elseif (in_array(strtolower($fileExt), ['xls', 'xlsx'])) {
                                        $iconClass = 'fa fa-file-excel excel';
                                    } elseif (in_array(strtolower($fileExt), ['ppt', 'pptx'])) {
                                        $iconClass = 'fa fa-file-powerpoint ppt';
                                    } elseif (in_array(strtolower($fileExt), ['txt'])) {
                                        $iconClass = 'fa fa-file-alt txt';
                                    }
                                    ?>
                                    
                                    <div class="file-icon <?= str_replace('fa fa-file-', '', $iconClass) ?>">
                                        <i class="<?= $iconClass ?>"></i>
                                    </div>
                                    
                                    <div class="file-details">
                                        <div class="file-name">
                                            <?= basename($model->file_path) ?>
                                        </div>
                                        <div class="file-info">
                                            <?= $fileExt ?> • 
                                            <?php 
                                            $fullPath = Yii::getAlias('@webroot/' . $model->file_path);
                                            if (file_exists($fullPath)) {
                                                $fileSize = filesize($fullPath);
                                                echo Yii::$app->formatter->asShortSize($fileSize);
                                            } else {
                                                echo 'File not found';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    
                                    <div class="file-actions">
                                        <?php if (file_exists($fullPath)): ?>
                                            <?php $fileUrl = Url::to('@web/' . $model->file_path, true); ?>
                                            <a href="<?= $fileUrl ?>" target="_blank" class="btn-action btn-view">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                            <a href="<?= $fileUrl ?>" download class="btn-action btn-download">
                                                <i class="fa fa-download"></i> Download
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Meeting Information -->
                    <div class="info-section">
                        <div class="info-row">
                            <div class="info-label">Meeting Details:</div>
                            <div class="info-value">
                                <div class="meeting-grid">
                                    <div class="meeting-item">
                                        <div class="meeting-label">
                                            <i class="fa fa-heading"></i>
                                            Meeting Title
                                        </div>
                                        <div class="meeting-value">
                                            <?= Html::encode($model->meeting->title ?? 'Unknown Meeting') ?>
                                        </div>
                                    </div>
                                    
                                    <div class="meeting-item">
                                        <div class="meeting-label">
                                            <i class="fa fa-calendar-alt"></i>
                                            Meeting Date
                                        </div>
                                        <div class="meeting-value">
                                            <?= $model->meeting->start_time ? Yii::$app->formatter->asDatetime($model->meeting->start_time) : 'Not scheduled' ?>
                                        </div>
                                    </div>
                                    
                                    <div class="meeting-item">
                                        <div class="meeting-label">
                                            <i class="fa fa-map-marker-alt"></i>
                                            Location
                                        </div>
                                        <div class="meeting-value">
                                            <?= Html::encode($model->meeting->location ?? 'Not specified') ?>
                                        </div>
                                    </div>
                                    
                                    <div class="meeting-item">
                                        <div class="meeting-label">
                                            <i class="fa fa-hashtag"></i>
                                            Meeting ID
                                        </div>
                                        <div class="meeting-value">
                                            <code>MTG-<?= $model->meeting->id ?? 'N/A' ?></code>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <?= Html::a(
                        '<i class="fa fa-arrow-left"></i> Back to Meeting',
                        ['meetings/view', 'id' => $model->meeting_id],
                        ['class' => 'btn-muted']
                    ) ?>
                    
                    <?= Html::a(
                        '<i class="fa fa-edit"></i> Edit',
                        ['update', 'id' => $model->id],
                        ['class' => 'btn-primary']
                    ) ?>
                    
                    <?= Html::a(
                        '<i class="fa fa-print"></i> Print',
                        ['print', 'id' => $model->id],
                        ['class' => 'btn-muted', 'target' => '_blank']
                    ) ?>
                    
                    <?= Html::a(
                        '<i class="fa fa-trash"></i> Delete',
                        ['delete', 'id' => $model->id],
                        [
                            'class' => 'btn-danger',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this minute?',
                                'method' => 'post',
                            ],
                        ]
                    ) ?>
                </div>

                <!-- Footer Info -->
                <div class="footer-info">
                    <div>
                        <i class="fa fa-history"></i>
                        Created: <?= Yii::$app->formatter->asRelativeTime($model->created_at) ?>
                    </div>
                    <div>
                        <i class="fa fa-sync-alt"></i>
                        Updated: <?= Yii::$app->formatter->asRelativeTime($model->updated_at) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
$(document).ready(function() {
    // Copy minute ID on click
    $('.info-value code').on('click', function() {
        var textToCopy = $(this).text();
        var originalText = $(this).html();
        
        // Create temporary textarea
        var tempTextArea = $('<textarea>');
        $('body').append(tempTextArea);
        tempTextArea.val(textToCopy).select();
        
        try {
            var successful = document.execCommand('copy');
            if (successful) {
                // Show success feedback
                $(this).html('<i class="fa fa-check"></i> Copied!');
                setTimeout(function() {
                    $(this).html(originalText);
                }.bind($(this)), 1500);
            }
        } catch (err) {
            console.log('Failed to copy text: ', err);
        }
        
        tempTextArea.remove();
    });
    
    // Add hover effect to file attachment
    $('.file-attachment').hover(
        function() {
            $(this).css('border-color', '#adb5bd');
        },
        function() {
            $(this).css('border-color', '#dee2e6');
        }
    );
    
    // Add hover effect to meeting items
    $('.meeting-item').hover(
        function() {
            $(this).css('border-color', '#adb5bd');
        },
        function() {
            $(this).css('border-color', '#dee2e6');
        }
    );
});
JS
);
?>