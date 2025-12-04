<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Minutes */

$this->title = 'Minute #' . $model->id;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Html::encode($this->title) ?> - Print</title>
    <style>
        /* Hide all page elements except print content */
        @media print {
            body * {
                visibility: hidden;
            }
            
            .print-container, .print-container * {
                visibility: visible;
            }
            
            .print-container {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            
            /* Hide header, footer, sidebar in print */
            .header, .footer, .sidebar, .navbar, .breadcrumb, .no-print {
                display: none !important;
            }
        }
        
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background: white;
            margin: 0;
            padding: 0;
        }
        
        .print-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .print-header {
            text-align: center;
            border-bottom: 3px solid #1a73e8;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .print-title {
            color: #1a73e8;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .print-subtitle {
            color: #666;
            font-size: 16px;
        }
        
        .meta-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .meta-item {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
        }
        
        .meta-label {
            font-weight: bold;
            color: #1a73e8;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .meta-value {
            font-size: 14px;
        }
        
        .content-section {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        
        .section-title {
            color: #1a73e8;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e3e8f0;
        }
        
        .content-box {
            background: #f8fafc;
            border: 1px solid #e3e8f0;
            border-radius: 8px;
            padding: 20px;
            min-height: 200px;
            white-space: pre-wrap;
            line-height: 1.8;
            font-size: 14px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-approved { background: #28a745; color: white; }
        .status-draft { background: #6c757d; color: white; }
        .status-pending { background: #ffc107; color: #000; }
        .status-rejected { background: #dc3545; color: white; }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #e3e8f0;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        
        .signature-section {
            margin-top: 50px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            page-break-inside: avoid;
        }
        
        .signature-box {
            text-align: center;
            padding: 20px;
        }
        
        .signature-line {
            width: 80%;
            height: 1px;
            background: #333;
            margin: 40px auto 10px;
        }
        
        .signature-name {
            font-weight: bold;
            margin-top: 5px;
        }
        
        .signature-title {
            font-size: 12px;
            color: #666;
        }
        
            @media print {
    /* Hide everything first */
    body * {
        visibility: hidden;
    }

    /* Show only the main content container */
    .main-content, .main-content * {
        visibility: visible;
    }

    /* Position it at the top-left of the printed page */
    .main-content {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    /* Hide sidebar, headers, footers, buttons, etc. */
    .sidebar, header, footer, .print-button, .navigation {
        display: none !important;
    }
}
            
            body {
                padding: 0;
                margin: 0;
            }
            
            .print-container {
                padding: 0;
                max-width: 100%;
            }
            
            .content-box {
                border: 1px solid #ccc;
                page-break-inside: avoid;
            }
            
            .meta-item {
                border: 1px solid #ccc;
                page-break-inside: avoid;
            }
            
            .print-header {
                border-bottom: 2px solid #1a73e8;
                padding-bottom: 15px;
                margin-bottom: 20px;
            }
            
            /* Prevent content from breaking across pages */
            .no-break {
                page-break-inside: avoid;
                page-break-before: auto;
            }
        }
        
        /* Print controls container */
        .print-controls {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #f8f9fa;
            padding: 15px;
            text-align: center;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- Print controls (hidden when printing) -->
    <div class="print-controls no-print">
        <button onclick="window.print()" style="padding: 10px 20px; background: #1a73e8; color: white; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px;">
            <i class="fas fa-print"></i> Print
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer;">
            <i class="fas fa-times"></i> Close
        </button>
        <button onclick="printCurrentPageOnly()" style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            <i class="fas fa-file-pdf"></i> Print Current Page
        </button>
    </div>

    <!-- Document content -->
    <div class="print-container">
        <div class="print-header">
            <div class="print-title">MINUTE DETAILS</div>
            <div class="print-subtitle">Official Record - Minute #<?= $model->id ?></div>
            <div style="margin-top: 10px; font-size: 12px; color: #666;">
                <?= Yii::$app->name ?> | <?= date('F j, Y') ?>
            </div>
        </div>
        
        <div class="meta-info">
            <div class="meta-item">
                <div class="meta-label">Minute ID</div>
                <div class="meta-value">MIN-<?= str_pad($model->id, 4, '0', STR_PAD_LEFT) ?></div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Status</div>
                <div class="meta-value">
                    <?php
                    $statusClass = '';
                    switch($model->status) {
                        case 'approved': $statusClass = 'status-approved'; break;
                        case 'draft': $statusClass = 'status-draft'; break;
                        case 'pending_review': $statusClass = 'status-pending'; break;
                        case 'rejected': $statusClass = 'status-rejected'; break;
                        default: $statusClass = 'status-draft';
                    }
                    ?>
                    <span class="status-badge <?= $statusClass ?>"><?= strtoupper($model->status) ?></span>
                </div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Created</div>
                <div class="meta-value"><?= Yii::$app->formatter->asDatetime($model->created_at) ?></div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Updated</div>
                <div class="meta-value"><?= Yii::$app->formatter->asDatetime($model->updated_at) ?></div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Created By</div>
                <div class="meta-value"><?= $model->createdBy ? Html::encode($model->createdBy->username) : 'System' ?></div>
            </div>
            <div class="meta-item">
                <div class="meta-label">Approved By</div>
                <div class="meta-value"><?= $model->approvedBy ? Html::encode($model->approvedBy->username) : 'Not approved' ?></div>
            </div>
        </div>
        
        <div class="content-section no-break">
            <div class="section-title">CONTENT</div>
            <div class="content-box">
                <?= nl2br(Html::encode($model->content)) ?>
            </div>
        </div>
        
        <?php if ($model->file_path): ?>
        <div class="content-section no-break">
            <div class="section-title">ATTACHMENT</div>
            <div class="meta-item">
                <div class="meta-label">File</div>
                <div class="meta-value"><?= basename($model->file_path) ?></div>
            </div>
            <div style="margin-top: 10px; font-size: 12px; color: #666;">
                <i>Note: Attached file must be viewed/downloaded separately from the application.</i>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="content-section no-break">
            <div class="section-title">MEETING INFORMATION</div>
            <div class="meta-info">
                <div class="meta-item">
                    <div class="meta-label">Meeting Title</div>
                    <div class="meta-value"><?= Html::encode($model->meeting->title) ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Meeting Date</div>
                    <div class="meta-value"><?= Yii::$app->formatter->asDatetime($model->meeting->start_time) ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Location</div>
                    <div class="meta-value"><?= Html::encode($model->meeting->location) ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Meeting ID</div>
                    <div class="meta-value">MTG-<?= $model->meeting->id ?></div>
                </div>
            </div>
        </div>
        
        <div class="signature-section no-break">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">__________________________</div>
                <div class="signature-title">Approving Authority</div>
                <div style="margin-top: 10px; font-size: 11px; color: #888;">
                    <?= $model->approvedBy ? 'Approved by: ' . Html::encode($model->approvedBy->username) : 'Awaiting approval' ?>
                </div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div class="signature-name">__________________________</div>
                <div class="signature-title">Minute Taker</div>
                <div style="margin-top: 10px; font-size: 11px; color: #888;">
                    Created by: <?= $model->createdBy ? Html::encode($model->createdBy->username) : 'System' ?>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>Confidential Document</strong> - For authorized personnel only.</p>
            <p>Generated on <?= date('F j, Y \a\t g:i A') ?> | <?= Yii::$app->name ?> | Page 1 of 1</p>
            <p style="font-size: 11px; color: #888; margin-top: 5px;">
                This is an official record. Unauthorized reproduction or distribution is prohibited.
            </p>
        </div>
    </div>

    <script>
        // Auto-focus print button for accessibility
        document.addEventListener('DOMContentLoaded', function() {
            // Optional: auto-print on page load
            // setTimeout(function() {
            //     window.print();
            // }, 1000);
        });
        
        // Function to print only current page
        function printCurrentPageOnly() {
            window.print();
        }
        
        // Close window after printing (optional)
        window.onafterprint = function() {
            // Uncomment to auto-close after printing
            // setTimeout(function() {
            //     window.close();
            // }, 500);
        };
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + P for print
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
            // Escape to close
            if (e.key === 'Escape') {
                window.close();
            }
        });
    </script>
</body>
</html>