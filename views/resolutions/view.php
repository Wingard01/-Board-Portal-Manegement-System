<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Resolution Details';
?>

<!-- Inline CSS for double line and compact inputs -->
<style>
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
    
    .btn-submit {
        background-color: #1a73e8;
        border-color: #1a73e8;
        color: white;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-submit:hover {
        background-color: #0d62d9;
        border-color: #0d62d9;
        color: white;
    }
    
    .btn-cancel {
        background-color: #f8f9fa;
        border-color: #dee2e6;
        color: #495057;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .btn-cancel:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #495057;
        text-decoration: none;
    }
    
    .resolution-details-container {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        min-height: 100vh;
        padding: 20px;
    }
    
    .resolution-details-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 82, 204, 0.1);
        overflow: hidden;
        border: 1px solid #e1e8f0;
    }
    
    .details-body {
        padding: 30px;
    }
    
    .detail-item {
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eef6fb;
    }
    
    .detail-item:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 5px;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .detail-value {
        color: #333;
        font-size: 1rem;
        line-height: 1.5;
    }
    
    .resolution-text {
        background-color: #f8fafc;
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        padding: 20px;
        margin-top: 10px;
        line-height: 1.6;
        white-space: pre-wrap;
        word-wrap: break-word;
    }
    
    .badge {
        padding: 6px 12px;
        font-size: 0.85rem;
        font-weight: 500;
        border-radius: 6px;
    }
    
    .badge-draft { background-color: #6c757d; color: white; }
    .badge-proposed { background-color: #ffc107; color: #212529; }
    .badge-approved { background-color: #28a745; color: white; }
    .badge-rejected { background-color: #dc3545; color: white; }
    .badge-pending { background-color: #17a2b8; color: white; }
    
    .badge-normal { background-color: #6c757d; color: white; }
    .badge-urgent { background-color: #fd7e14; color: white; }
    
    .meta-info {
        background-color: #f8f9fa;
        border-radius: 6px;
        padding: 15px;
        margin-top: 20px;
        font-size: 0.9rem;
        color: #6c757d;
    }
    
    .action-buttons {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #dee2e6;
        display: flex;
        gap: 10px;
    }
    
    @media (max-width: 768px) {
        .details-body {
            padding: 20px;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .action-buttons .btn {
            width: 100%;
        }
    }
</style>

<div class="resolution-details-container">
    <div class="resolution-details-card">
        <div class="details-body">
            <!-- Title with icon -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-file-alt"></i>
                </span>
                Resolution Details
            </h4>

            <!-- Decorative double line -->
            <hr class="double-line">

            <!-- Meeting Information -->
            <div class="detail-item">
                <div class="detail-label">Meeting</div>
                <div class="detail-value">
                    <?= Html::a($model->meeting->title, ['meetings/view', 'id' => $model->meeting_id], [
                        'class' => 'text-primary'
                    ]) ?>
                </div>
            </div>

            <!-- Agenda Item -->
            <div class="detail-item">
                <div class="detail-label">Agenda Item</div>
                <div class="detail-value">
                    <?= $model->agendaItem ? 
                        Html::a($model->agendaItem->title, ['agenda-items/view', 'id' => $model->agenda_item_id], [
                            'class' => 'text-primary'
                        ]) : 
                        '<span class="text-muted">Not linked to any agenda item</span>' 
                    ?>
                </div>
            </div>

            <!-- Status and Priority -->
            <div class="detail-item">
                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">
                            <span class="badge badge-<?= $model->status ?>">
                                <?= ucfirst($model->status) ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-label">Priority</div>
                        <div class="detail-value">
                            <span class="badge badge-<?= $model->priority ?>">
                                <?= ucfirst($model->priority) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resolution Date -->
            <?php if ($model->resolution_date): ?>
            <div class="detail-item">
                <div class="detail-label">Resolution Date</div>
                <div class="detail-value">
                    <?= Yii::$app->formatter->asDate($model->resolution_date, 'long') ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Voting Outcome -->
            <?php if ($model->voting_outcome): ?>
            <div class="detail-item">
                <div class="detail-label">Voting Outcome</div>
                <div class="detail-value">
                    <?= Html::encode($model->voting_outcome) ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Resolution Text -->
            <div class="detail-item">
                <div class="detail-label">Resolution Text</div>
                <div class="resolution-text">
                    <?= nl2br(Html::encode($model->resolution_text)) ?>
                </div>
            </div>

            <!-- Meta Information -->
            <div class="meta-info">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-2">
                            <small class="text-muted d-block">Created</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-plus-circle text-primary mr-2"></i>
                                <?= $model->created_at ? Yii::$app->formatter->asDatetime($model->created_at, 'short') : 'Not recorded' ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-2">
                            <small class="text-muted d-block">Last Updated</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-edit text-primary mr-2"></i>
                                <?php if ($model->updated_at && $model->updated_at != $model->created_at): ?>
                                    <?= Yii::$app->formatter->asDatetime($model->updated_at, 'short') ?>
                                <?php else: ?>
                                    Not updated yet
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-2">
                            <small class="text-muted d-block">Created By</small>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user text-primary mr-2"></i>
                                <?php if ($model->createdBy): ?>
                                    <?= Html::encode($model->createdBy->username) ?>
                                <?php else: ?>
                                    <span class="text-muted">Not recorded</span>
                                <?php endif; ?>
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
                    ['class' => 'btn btn-cancel']
                ) ?>
                
                <?= Html::a(
                    '<i class="fa fa-edit"></i> Edit Resolution',
                    ['update', 'id' => $model->id],
                    ['class' => 'btn btn-submit']
                ) ?>
                
                <?= Html::a(
                    '<i class="fa fa-trash"></i> Delete',
                    ['delete', 'id' => $model->id],
                    [
                        'class' => 'btn btn-danger',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this resolution?',
                            'method' => 'post'
                        ]
                    ]
                ) ?>
            </div>
        </div>
    </div>
</div>

<?php
// JavaScript for status badge colors
$js = <<<JS
$(document).ready(function() {
    // Add CSS for badge colors
    $('<style>').text('\
        .badge-draft { background-color: #6c757d !important; color: white !important; }\
        .badge-proposed { background-color: #ffc107 !important; color: #212529 !important; }\
        .badge-approved { background-color: #28a745 !important; color: white !important; }\
        .badge-rejected { background-color: #dc3545 !important; color: white !important; }\
        .badge-pending { background-color: #17a2b8 !important; color: white !important; }\
        .badge-normal { background-color: #6c757d !important; color: white !important; }\
        .badge-urgent { background-color: #fd7e14 !important; color: white !important; }\
    ').appendTo('head');
});
JS;

$this->registerJs($js);
?>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">