<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Documents;

/* @var $this yii\web\View */
/* @var $meeting app\models\Meetings */

// Get documents for this meeting
$documents = Documents::find()
    ->where(['meeting_id' => $meeting->id])
    ->orderBy(['created_at' => SORT_DESC])
    ->all();

$css = <<<CSS
.tab-content {
    padding: 20px;
    border: 1px solid #dee2e6;
    border-top: none;
    border-radius: 0 0 0.375rem 0.375rem;
}
.nav-tabs .nav-link {
    color: #6b7280;
    font-weight: 500;
    padding: 12px 20px;
    border: none;
}
.nav-tabs .nav-link.active {
    color: #1a73e8;
    background-color: transparent;
    border-bottom: 3px solid #1a73e8;
}
.nav-tabs {
    border-bottom: 1px solid #dee2e6;
}
.documents-list {
    margin-top: 15px;
}
.document-item {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 12px;
    background-color: #fff;
    transition: all 0.3s;
}
.document-item:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-color: #1a73e8;
}
.document-icon {
    width: 40px;
    height: 40px;
    background-color: #e3f2fd;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1a73e8;
    font-size: 1.2rem;
}
.document-title {
    font-weight: 600;
    color: #0a0c0e;
    margin-bottom: 4px;
}
.document-meta {
    font-size: 0.85rem;
    color: #6b7280;
}
.status-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}
.status-published {
    background-color: #d1fae5;
    color: #065f46;
}
.status-draft {
    background-color: #fef3c7;
    color: #92400e;
}
.btn-sm-custom {
    font-size: 0.8rem;
    padding: 4px 10px;
    border-radius: 4px;
}
CSS;

$this->registerCss($css);
?>

<!-- Tab Navigation -->
<ul class="nav nav-tabs mb-0" id="meetingTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" 
                data-bs-target="#overview" type="button" role="tab">
            <i class="bi bi-info-circle me-1"></i> Meeting Overview
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="documents-tab" data-bs-toggle="tab" 
                data-bs-target="#documents" type="button" role="tab">
            <i class="bi bi-file-earmark-text me-1"></i> Documents 
            <span class="badge bg-primary ms-1"><?= count($documents) ?></span>
        </button>
    </li>
    <!-- Add more tabs as needed -->
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="actions-tab" data-bs-toggle="tab" 
                data-bs-target="#actions" type="button" role="tab">
            <i class="bi bi-check-circle me-1"></i> Action Items
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="meetingTabsContent">
    <!-- Overview Tab -->
    <div class="tab-pane fade show active" id="overview" role="tabpanel">
        <!-- Your existing meeting overview content goes here -->
        <h4>Meeting Details</h4>
        <p>This is where your meeting overview content would go.</p>
        <!-- Example content -->
        <div class="row">
            <div class="col-md-6">
                <p><strong>Date:</strong> <?= Yii::$app->formatter->asDate($meeting->date) ?></p>
                <p><strong>Time:</strong> <?= $meeting->time ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Location:</strong> <?= Html::encode($meeting->location) ?></p>
                <p><strong>Status:</strong> <?= Html::encode($meeting->status) ?></p>
            </div>
        </div>
    </div>

    <!-- Documents Tab -->
    <div class="tab-pane fade" id="documents" role="tabpanel">
        <div class="documents-tab">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Meeting Documents (<?= count($documents) ?>)
                </h5>
                <?= Html::a(
                    '<i class="bi bi-plus-circle me-1"></i> Upload Document',
                    ['documents/create', 'meeting_id' => $meeting->id],
                    ['class' => 'btn btn-primary btn-sm']
                ) ?>
            </div>

            <?php if (empty($documents)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    No documents uploaded for this meeting yet.
                    <?= Html::a('Upload the first document', ['documents/create', 'meeting_id' => $meeting->id]) ?>
                </div>
            <?php else: ?>
                <div class="documents-list">
                    <?php foreach ($documents as $doc): ?>
                        <div class="document-item">
                            <div class="d-flex gap-3">
                                <div class="document-icon">
                                    <i class="bi bi-file-earmark-pdf-fill"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="document-title"><?= Html::encode($doc->title) ?></div>
                                    <div class="document-meta">
                                        <span><i class="bi bi-calendar3 me-1"></i><?= Yii::$app->formatter->asDate($doc->created_at) ?></span>
                                        <span class="ms-3"><i class="bi bi-person me-1"></i><?= Html::encode($doc->uploadedBy->username ?? 'Unknown') ?></span>
                                        <span class="ms-3"><i class="bi bi-file-earmark me-1"></i><?= Yii::$app->formatter->asShortSize($doc->file_size) ?></span>
                                        <?php if ($doc->status): ?>
                                            <span class="status-badge status-<?= strtolower($doc->status) ?> ms-2">
                                                <?= Html::encode(ucfirst($doc->status)) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($doc->description): ?>
                                        <div class="text-muted small mt-1">
                                            <?= Html::encode(mb_substr($doc->description, 0, 100)) ?>
                                            <?= mb_strlen($doc->description) > 100 ? '...' : '' ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex flex-column gap-2">
                                    <?= Html::a(
                                        '<i class="bi bi-eye"></i> View',
                                        ['documents/view', 'id' => $doc->id],
                                        ['class' => 'btn btn-outline-primary btn-sm-custom']
                                    ) ?>
                                    <?= Html::a(
                                        '<i class="bi bi-download"></i> Download',
                                        ['documents/download', 'id' => $doc->id],
                                        ['class' => 'btn btn-outline-success btn-sm-custom']
                                    ) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="mt-3">
                <?= Html::a(
                    '<i class="bi bi-arrow-right-circle me-1"></i> View All Documents',
                    ['documents/index', 'meeting_id' => $meeting->id],
                    ['class' => 'btn btn-outline-secondary btn-sm']
                ) ?>
            </div>
        </div>
    </div>

    <!-- Actions Tab -->
    <div class="tab-pane fade" id="actions" role="tabpanel">
        <h5>Action Items</h5>
        <p>This is where action items from the meeting would be listed.</p>
        <!-- Add your action items content here -->
        <div class="alert alert-secondary">
            <i class="bi bi-info-circle me-2"></i>
            Action items functionality can be implemented here.
        </div>
    </div>
</div>

<!-- JavaScript for tab functionality -->
<?php
$js = <<<JS
// Optional: Preserve tab state on page refresh
document.addEventListener('DOMContentLoaded', function() {
    // Check for saved tab in localStorage
    const savedTab = localStorage.getItem('meetingActiveTab');
    if (savedTab) {
        const tabTrigger = document.querySelector(savedTab);
        if (tabTrigger) {
            const tab = new bootstrap.Tab(tabTrigger);
            tab.show();
        }
    }

    // Save tab state when clicked
    const tabButtons = document.querySelectorAll('#meetingTabs button[data-bs-toggle="tab"]');
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            localStorage.setItem('meetingActiveTab', '#' + this.id);
        });
    });

    // Optional: Trigger document tab if URL has hash
    if (window.location.hash === '#documents') {
        const documentsTab = document.querySelector('#documents-tab');
        if (documentsTab) {
            const tab = new bootstrap.Tab(documentsTab);
            tab.show();
        }
    }

});
JS;

$this->registerJs($js);
?>