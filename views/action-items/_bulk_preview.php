<?php
use yii\helpers\Html;
/* @var $previewItems array */
/* @var $totalItems int */
/* @var $bulkNotes string */
?>

<div class="preview-summary mb-4">
    <div class="alert alert-success">
        <h5><i class="fas fa-check-circle me-2"></i> Ready to Update</h5>
        <p class="mb-0">
            You are about to update <strong><?= count($previewItems) ?></strong> out of 
            <strong><?= $totalItems ?></strong> selected action items.
        </p>
    </div>
    
    <?php if ($bulkNotes): ?>
    <div class="alert alert-info">
        <h6><i class="fas fa-sticky-note me-2"></i> Notes to be added:</h6>
        <p class="mb-0"><?= nl2br(Html::encode($bulkNotes)) ?></p>
    </div>
    <?php endif; ?>
</div>

<div class="preview-list">
    <h6 class="mb-3">Changes Preview:</h6>
    
    <?php foreach ($previewItems as $item): ?>
    <div class="preview-item card mb-2">
        <div class="card-body">
            <h6 class="card-title">
                <i class="fas fa-file-alt me-2 text-primary"></i>
                <?= Html::encode($item['description']) ?>
                <small class="text-muted">(ID: <?= $item['id'] ?>)</small>
            </h6>
            
            <div class="changes-list mt-2">
                <?php foreach ($item['changes'] as $change): ?>
                <div class="preview-change">
                    <span class="badge bg-light text-dark me-3" style="min-width: 100px;">
                        <?= Html::encode($change['field']) ?>
                    </span>
                    
                    <span class="text-muted me-2">
                        <i class="fas fa-arrow-right"></i>
                    </span>
                    
                    <?php if (isset($change['from_class']) && isset($change['to_class'])): ?>
                    <span class="badge <?= $change['from_class'] ?> me-2">
                        <?= Html::encode($change['from']) ?>
                    </span>
                    <i class="fas fa-arrow-right text-muted me-2"></i>
                    <span class="badge <?= $change['to_class'] ?>">
                        <?= Html::encode($change['to']) ?>
                    </span>
                    <?php else: ?>
                    <span class="text-muted me-2">
                        <?= Html::encode($change['from']) ?>
                    </span>
                    <i class="fas fa-arrow-right text-muted me-2"></i>
                    <span class="text-dark">
                        <?= Html::encode($change['to']) ?>
                    </span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (count($previewItems) < $totalItems): ?>
<div class="alert alert-warning mt-3">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong>Note:</strong> <?= $totalItems - count($previewItems) ?> item(s) will not be updated 
    because no changes were detected for them.
</div>
<?php endif; ?>