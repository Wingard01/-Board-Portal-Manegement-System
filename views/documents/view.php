<?php
use yii\helpers\Html;
use app\models\Documents;

/* @var $this yii\web\View */
/* @var $model app\models\Documents */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Custom CSS styling
$css = <<<CSS
.document-view h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.document-view .fa-file-alt {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Double line under header */
.double-line {
    border: 0;
    border-top: 2px solid #1a73e8;
    height: 2px;
    margin: 8px 0 12px;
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

/* Button styles */
.btn-custom {
    font-size: 0.90rem;
    font-weight: 600;
    padding: 6px 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-secondary-custom {
    background-color: #fff;
    border: 2px solid #1a73e8;
    color: #1a73e8;
    font-weight: 600;
}
.btn-secondary-custom:hover {
    background-color: #1a73e8;
    color: #fff;
}

.btn-warning-outline {
    background-color: #fff;
    color: #f59e0b;
    border: 2px solid #f59e0b;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-warning-outline:hover {
    background-color: #f59e0b;
    color: #fff;
}

.btn-danger-outline {
    background-color: #fff;
    color: #dc2626;
    border: 2px solid #dc2626;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-danger-outline:hover {
    background-color: #dc2626;
    color: #fff;
}

.btn-success-outline {
    background-color: #fff;
    color: #16a34a;
    border: 2px solid #16a34a;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-success-outline:hover {
    background-color: #16a34a;
    color: #fff;
}

.btn-info-outline {
    background-color: #fff;
    color: #0891b2;
    border: 2px solid #0891b2;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-info-outline:hover {
    background-color: #0891b2;
    color: #fff;
}

/* Table styling */
.detail-table {
    width: 100%;
    border-collapse: collapse;
}

.detail-table tr:nth-child(even) {
    background-color: #f7f9fc;
}

.detail-table td.label {
    width: 250px;
    font-weight: 600;
    color: #000;
    padding: 12px 20px 12px 15px;
    vertical-align: top;
}

.detail-table td.value {
    padding: 12px 15px;
    color: #0a0c0e;
}

.badge {
    padding: 4px 8px;
    font-size: 0.85rem;
    font-weight: 600;
}
CSS;

$this->registerCss($css);

// Get status badge color
function getStatusBadgeClass($status) {
    $badges = [
        Documents::STATUS_DRAFT => 'badge-secondary',
        Documents::STATUS_UNDER_REVIEW => 'badge-info',
        Documents::STATUS_APPROVED => 'badge-success',
        Documents::STATUS_PUBLISHED => 'badge-primary',
        Documents::STATUS_ARCHIVED => 'badge-dark',
    ];
    return $badges[$status] ?? 'badge-secondary';
}

function getConfidentialityBadgeClass($level) {
    $badges = [
        Documents::CONFIDENTIALITY_PUBLIC => 'badge-success',
        Documents::CONFIDENTIALITY_CONFIDENTIAL => 'badge-warning',
        Documents::CONFIDENTIALITY_RESTRICTED => 'badge-danger',
        Documents::CONFIDENTIALITY_TOP_SECRET => 'badge-dark',
    ];
    return $badges[$level] ?? 'badge-secondary';
}
?>

<div class="document-view">

    <h4><i class="fa fa-file-alt"></i> <?= Html::encode($this->title) ?></h4>
    <hr class="double-line">

    <div class="mb-4 d-flex gap-2 flex-wrap">
        <?= Html::a('<i class="bi bi-arrow-left-circle"></i> Back to List', ['index'], [
            'class' => 'btn btn-secondary-custom btn-custom',
            'encode' => false
        ]) ?>

        <?= Html::a('<i class="bi bi-pencil-square"></i> Update', ['update', 'id' => $model->id], [
            'class' => 'btn btn-warning-outline btn-custom',
            'encode' => false
        ]) ?>

        <?= Html::a('<i class="bi bi-file-earmark-plus"></i> New Version', ['create-version', 'id' => $model->id], [
            'class' => 'btn btn-info-outline btn-custom',
            'encode' => false
        ]) ?>

        <?php if ($model->file_path): ?>
            <?= Html::a('<i class="bi bi-download"></i> Download', ['download', 'id' => $model->id], [
                'class' => 'btn btn-success-outline btn-custom',
                'encode' => false,
                'data-pjax' => '0'
            ]) ?>

            <?= Html::a('<i class="bi bi-eye"></i> View File', ['view-file', 'id' => $model->id], [
                'class' => 'btn btn-info-outline btn-custom',
                'encode' => false,
                'target' => '_blank',
                'data-pjax' => '0'
            ]) ?>
        <?php endif; ?>

        <?= Html::a('<i class="bi bi-trash-fill"></i> Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger-outline btn-custom',
            'encode' => false,
            'data' => [
                'confirm' => 'Are you sure you want to delete this document?',
                'method' => 'post',
            ],
        ]) ?>
    </div>

    <table class="detail-table">
        <tr>
            <td class="label">Document Number:</td>
            <td class="value"><strong><?= Html::encode($model->document_number) ?></strong></td>
        </tr>
        <tr>
            <td class="label">Title:</td>
            <td class="value"><?= Html::encode($model->title) ?></td>
        </tr>
        <?php if ($model->description): ?>
        <tr>
            <td class="label">Description:</td>
            <td class="value"><?= Html::encode($model->description) ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <td class="label">Category:</td>
            <td class="value"><?= Html::encode($model->category) ?></td>
        </tr>
        <?php if ($model->sub_category): ?>
        <tr>
            <td class="label">Sub Category:</td>
            <td class="value"><?= Html::encode($model->sub_category) ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <td class="label">Document Type:</td>
            <td class="value"><?= Html::encode($model->document_type) ?></td>
        </tr>
        <tr>
            <td class="label">Company/Branch:</td>
            <td class="value"><?= $model->company ? Html::encode($model->company->name) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">Meeting:</td>
            <td class="value"><?= $model->meeting ? Html::a(Html::encode($model->meeting->title), ['/meetings/view', 'id' => $model->meeting_id]) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">Agenda Item:</td>
            <td class="value"><?= $model->agendaItem ? Html::encode($model->agendaItem->title) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">Status:</td>
            <td class="value">
                <span class="badge <?= getStatusBadgeClass($model->status) ?>">
                    <?= Html::encode($model->getStatusLabel()) ?>
                </span>
            </td>
        </tr>
        <tr>
            <td class="label">Confidentiality Level:</td>
            <td class="value">
                <span class="badge <?= getConfidentialityBadgeClass($model->confidentiality_level) ?>">
                    <?= Html::encode($model->getConfidentialityLevelLabel()) ?>
                </span>
            </td>
        </tr>
        <tr>
            <td class="label">Approval Status:</td>
            <td class="value">
                <span class="badge badge-<?= $model->approval_status === Documents::APPROVAL_APPROVED ? 'success' : ($model->approval_status === Documents::APPROVAL_REJECTED ? 'danger' : 'warning') ?>">
                    <?= Html::encode($model->getApprovalStatusLabel()) ?>
                </span>
            </td>
        </tr>
        <tr>
            <td class="label">Version:</td>
            <td class="value">
                <?= Html::encode($model->version) ?>
                <?= $model->is_latest_version ? '<span class="badge badge-primary ml-2">Latest</span>' : '' ?>
            </td>
        </tr>
        <?php if ($model->version_notes): ?>
        <tr>
            <td class="label">Version Notes:</td>
            <td class="value"><?= Html::encode($model->version_notes) ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <td class="label">File Name:</td>
            <td class="value"><?= Html::encode($model->file_name) ?></td>
        </tr>
        <tr>
            <td class="label">File Type:</td>
            <td class="value"><?= Html::encode(strtoupper($model->file_type)) ?></td>
        </tr>
        <tr>
            <td class="label">File Size:</td>
            <td class="value"><?= Yii::$app->formatter->asShortSize($model->file_size) ?></td>
        </tr>
        <tr>
            <td class="label">Uploaded By:</td>
            <td class="value"><?= $model->uploader ? Html::encode($model->uploader->username) : '-' ?></td>
        </tr>
        <?php if ($model->responsible_person): ?>
        <tr>
            <td class="label">Responsible Person:</td>
            <td class="value"><?= $model->responsiblePerson ? Html::encode($model->responsiblePerson->username) : '-' ?></td>
        </tr>
        <?php endif; ?>
        <?php if ($model->expiry_date): ?>
        <tr>
            <td class="label">Expiry Date:</td>
            <td class="value">
                <?= Yii::$app->formatter->asDate($model->expiry_date, 'php:Y-m-d') ?>
                <?php if ($model->isExpired()): ?>
                    <span class="badge badge-danger ml-2">Expired</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endif; ?>
        <tr>
            <td class="label">Views / Downloads:</td>
            <td class="value"><?= $model->view_count ?> views / <?= $model->download_count ?> downloads</td>
        </tr>
        <?php if ($model->last_accessed_at): ?>
        <tr>
            <td class="label">Last Accessed:</td>
            <td class="value"><?= Yii::$app->formatter->asDatetime($model->last_accessed_at, 'php:Y-m-d H:i') ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <td class="label">Created At:</td>
            <td class="value"><?= Yii::$app->formatter->asDatetime($model->created_at, 'php:Y-m-d H:i') ?></td>
        </tr>
        <?php if ($model->updated_at): ?>
        <tr>
            <td class="label">Updated At:</td>
            <td class="value"><?= Yii::$app->formatter->asDatetime($model->updated_at, 'php:Y-m-d H:i') ?></td>
        </tr>
        <?php endif; ?>
        <?php if ($model->is_published && $model->published_at): ?>
        <tr>
            <td class="label">Published:</td>
            <td class="value">
                <?= Yii::$app->formatter->asDatetime($model->published_at, 'php:Y-m-d H:i') ?>
                <?php if ($model->publisher): ?>
                    by <?= Html::encode($model->publisher->username) ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endif; ?>
        <?php if ($model->approved_at): ?>
        <tr>
            <td class="label">Approved/Rejected:</td>
            <td class="value">
                <?= Yii::$app->formatter->asDatetime($model->approved_at, 'php:Y-m-d H:i') ?>
                <?php if ($model->approver): ?>
                    by <?= Html::encode($model->approver->username) ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endif; ?>
        <?php if ($model->rejection_reason): ?>
        <tr>
            <td class="label">Rejection Reason:</td>
            <td class="value"><?= Html::encode($model->rejection_reason) ?></td>
        </tr>
        <?php endif; ?>
    </table>
</div>