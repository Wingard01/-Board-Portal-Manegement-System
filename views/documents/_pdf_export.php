<?php
// FILE: views/documents/print.php
// This is a print-friendly view

use yii\helpers\Html;
use app\models\Documents;

$this->title = 'Print: ' . $model->title;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= Html::encode($this->title) ?></title>
    <style>
        @media print {
            .no-print { display: none; }
            @page { margin: 2cm; }
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 210mm;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            border-bottom: 3px solid #2563eb;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            margin: 0;
            color: #2563eb;
            font-size: 24px;
        }
        
        .header .doc-number {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .info-section {
            margin-bottom: 30px;
        }
        
        .info-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: bold;
            width: 200px;
            color: #1f2937;
        }
        
        .info-value {
            flex: 1;
            color: #374151;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success { background-color: #16a34a; color: white; }
        .badge-warning { background-color: #f59e0b; color: white; }
        .badge-danger { background-color: #dc2626; color: white; }
        .badge-info { background-color: #0891b2; color: white; }
        .badge-primary { background-color: #2563eb; color: white; }
        .badge-secondary { background-color: #6b7280; color: white; }
        
        .print-button {
            background-color: #2563eb;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 20px;
        }
        
        .print-button:hover {
            background-color: #1e40af;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="print-button" onclick="window.print()">
            🖨️ Print Document
        </button>
    </div>

    <div class="header">
        <h1><?= Html::encode($model->title) ?></h1>
        <div class="doc-number">Document #<?= Html::encode($model->document_number) ?></div>
    </div>

    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Category:</div>
            <div class="info-value"><?= Html::encode($model->category) ?></div>
        </div>
        
        <?php if ($model->sub_category): ?>
        <div class="info-row">
            <div class="info-label">Sub Category:</div>
            <div class="info-value"><?= Html::encode($model->sub_category) ?></div>
        </div>
        <?php endif; ?>
        
        <div class="info-row">
            <div class="info-label">Document Type:</div>
            <div class="info-value"><?= Html::encode($model->document_type) ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Status:</div>
            <div class="info-value">
                <span class="badge badge-<?= $model->status === Documents::STATUS_APPROVED ? 'success' : 'secondary' ?>">
                    <?= Html::encode($model->getStatusLabel()) ?>
                </span>
            </div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Version:</div>
            <div class="info-value">
                <?= Html::encode($model->version) ?>
                <?= $model->is_latest_version ? '<span class="badge badge-primary">Latest</span>' : '' ?>
            </div>
        </div>
        
        <?php if ($model->description): ?>
        <div class="info-row">
            <div class="info-label">Description:</div>
            <div class="info-value"><?= Html::encode($model->description) ?></div>
        </div>
        <?php endif; ?>
        
        <div class="info-row">
            <div class="info-label">Company/Branch:</div>
            <div class="info-value"><?= $model->company ? Html::encode($model->company->name) : '-' ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">File Name:</div>
            <div class="info-value"><?= Html::encode($model->file_name) ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">File Type:</div>
            <div class="info-value"><?= Html::encode(strtoupper($model->file_type)) ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">File Size:</div>
            <div class="info-value"><?= Yii::$app->formatter->asShortSize($model->file_size) ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Uploaded By:</div>
            <div class="info-value"><?= $model->uploader ? Html::encode($model->uploader->username) : '-' ?></div>
        </div>
        
        <div class="info-row">
            <div class="info-label">Created:</div>
            <div class="info-value"><?= Yii::$app->formatter->asDatetime($model->created_at, 'php:Y-m-d H:i') ?></div>
        </div>
        
        <?php if ($model->updated_at): ?>
        <div class="info-row">
            <div class="info-label">Last Updated:</div>
            <div class="info-value"><?= Yii::$app->formatter->asDatetime($model->updated_at, 'php:Y-m-d H:i') ?></div>
        </div>
        <?php endif; ?>
    </div>

    <div class="footer">
        Printed on <?= date('Y-m-d H:i') ?> | <?= Html::encode(Yii::$app->name) ?>
    </div>
</body>
</html>

<?php
// FILE: views/documents/_pdf_export.php
// This is the template for PDF export
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        
        .header {
            border-bottom: 3px solid #2563eb;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            margin: 0;
            color: #2563eb;
            font-size: 22px;
        }
        
        .doc-number {
            color: #666;
            font-size: 12px;
            margin-top: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        td.label {
            font-weight: bold;
            width: 35%;
            background-color: #f9fafb;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
            color: white;
        }
        
        .badge-success { background-color: #16a34a; }
        .badge-warning { background-color: #f59e0b; }
        .badge-danger { background-color: #dc2626; }
        .badge-info { background-color: #0891b2; }
        .badge-primary { background-color: #2563eb; }
        .badge-secondary { background-color: #6b7280; }
        
        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            color: #6b7280;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><?= Html::encode($model->title) ?></h1>
        <div class="doc-number">Document #<?= Html::encode($model->document_number) ?></div>
    </div>

    <table>
        <tr>
            <td class="label">Category</td>
            <td><?= Html::encode($model->category) ?></td>
        </tr>
        <tr>
            <td class="label">Document Type</td>
            <td><?= Html::encode($model->document_type) ?></td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td>
                <span class="badge badge-success">
                    <?= Html::encode($model->getStatusLabel()) ?>
                </span>
            </td>
        </tr>
        <tr>
            <td class="label">Version</td>
            <td><?= Html::encode($model->version) ?></td>
        </tr>
        <?php if ($model->description): ?>
        <tr>
            <td class="label">Description</td>
            <td><?= Html::encode($model->description) ?></td>
        </tr>
        <?php endif; ?>
        <tr>
            <td class="label">Company/Branch</td>
            <td><?= $model->company ? Html::encode($model->company->name) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">File Name</td>
            <td><?= Html::encode($model->file_name) ?></td>
        </tr>
        <tr>
            <td class="label">Uploaded By</td>
            <td><?= $model->uploader ? Html::encode($model->uploader->username) : '-' ?></td>
        </tr>
        <tr>
            <td class="label">Created</td>
            <td><?= Yii::$app->formatter->asDatetime($model->created_at, 'php:Y-m-d H:i') ?></td>
        </tr>
    </table>

    <div class="footer">
        Generated on <?= date('Y-m-d H:i') ?> | <?= Html::encode(Yii::$app->name) ?>
    </div>
</body>
</html>