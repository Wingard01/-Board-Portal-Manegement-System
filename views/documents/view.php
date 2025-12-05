<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Documents */

$this->title = $model->file_name;
$this->params['breadcrumbs'][] = ['label' => 'Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Custom CSS styling (mirroring company view)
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

/* Table styling */
.detail-table {
    width: 100%;
    border-collapse: collapse;
}

.detail-table tr:nth-child(even) {
    background-color: #f7f9fc;
}

.detail-table td.label {
    width: 350px;
    font-weight: 600;
    color: #000;
    padding: 12px 20px 12px 15px;
    vertical-align: top;
}

.detail-table td.value {
    padding: 12px 15px;
    color: #0a0c0e;
}
CSS;

$this->registerCss($css);
?>

<div class="document-view">

    <h4><i class="fa fa-file-alt"></i> <?= Html::encode($this->title) ?></h4>
    <hr class="double-line">

    <div class="mb-4 d-flex gap-2">
        <?= Html::a('<i class="bi bi-arrow-left-circle me-1"></i> Back to List', ['index'], [
            'class' => 'btn btn-secondary-custom btn-custom',
            'encode' => false
        ]) ?>

        <?= Html::a('<i class="bi bi-pencil-square me-1"></i> Update', ['update', 'id' => $model->id], [
            'class' => 'btn btn-warning-outline btn-custom',
            'encode' => false
        ]) ?>

        <?= Html::a('<i class="bi bi-trash-fill me-1"></i> Delete', ['delete', 'id' => $model->id], [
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
            <td class="label">File Name:</td>
            <td class="value"><?= Html::encode($model->file_name) ?></td>
        </tr>
        <tr>
            <td class="label">Document Type:</td>
            <td class="value"><?= Html::encode($model->document_type) ?></td>
        </tr>
        <tr>
            <td class="label">Meeting:</td>
            <td class="value"><?= $model->meeting ? Html::encode($model->meeting->title) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">Agenda Item:</td>
            <td class="value"><?= $model->agendaItem ? Html::encode($model->agendaItem->title) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">Uploaded By:</td>
            <td class="value"><?= $model->uploader ? Html::encode($model->uploader->username) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">Status:</td>
            <td class="value"><?= Html::encode($model->status) ?></td>
        </tr>
        <tr>
            <td class="label">File Type:</td>
            <td class="value"><?= Html::encode($model->file_type) ?></td>
        </tr>
        <tr>
            <td class="label">File Size:</td>
            <td class="value"><?= Html::encode($model->file_size) ?> bytes</td>
        </tr>
        <tr>
            <td class="label">Created At:</td>
            <td class="value"><?= Yii::$app->formatter->asDatetime($model->created_at, 'php:Y-m-d H:i') ?></td>
        </tr>
        <tr>
            <td class="label">Updated At:</td>
            <td class="value"><?= $model->updated_at ? Yii::$app->formatter->asDatetime($model->updated_at, 'php:Y-m-d H:i') : '-' ?></td>
        </tr>
        <tr>
            <td class="label">File:</td>
            <td class="value">
                <?php if ($model->file_path): ?>
    <?= Html::a(
        '<i class="bi bi-download me-1"></i> Download File',
        Yii::getAlias('@web') . '/uploads/documents/' . $model->file_path,
        [
            'class' => 'btn btn-success-outline btn-custom',
            'target' => '_blank',
            'download' => $model->file_path, // optional: forces download
            'encode' => false
        ]
    ) ?>
<?php else: ?>
    <span class="text-muted">No File Available</span>
<?php endif; ?>

            </td>
        </tr>
    </table>
</div>
