<?php
use yii\helpers\Html;

// Debug to check passed variables (remove after testing)
if (!isset($meeting)) {
    throw new \yii\base\InvalidArgumentException('The $meeting variable is not set in _details.php');
}

$this->title = 'Meeting Details';
?>

<?php
$css = <<<CSS
.meeting-details-card h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.meeting-details-card .fa-info-circle {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}

.meeting-details-card .float-right .btn {
    margin-top: -2px;
}

/* Button colors */
.meeting-details-card .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.meeting-details-card .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

.meeting-details-card .btn-light {
    background-color: #fff;
    border-color: #fff;
    color: #1a73e8;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.meeting-details-card .btn-light:hover {
    background-color: #f8f9fa;
    color: #155ab6;
    transform: translateY(-1px);
}

/* Card styling */
.meeting-details-card .card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    margin-bottom: 1rem;
}

.meeting-details-card .card-header {
    background-color: #1a73e8 !important;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 1rem;
}

.meeting-details-card .card-body {
    padding: 1.5rem;
}

/* Table styling */
.meeting-details-card .table {
    margin-bottom: 0;
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.meeting-details-card .table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #333;
    width: 30%;
    vertical-align: middle !important;
    border-bottom: 2px solid #dee2e6;
    padding: 12px 15px;
}

.meeting-details-card .table td {
    vertical-align: middle !important;
    border-top: 1px solid #dee2e6;
    padding: 12px 15px;
}

.meeting-details-card .table tbody tr:hover {
    background-color: #f5f9ff;
    transition: background-color 0.3s ease;
}

/* Status badge styling */
.status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

.status-scheduled {
    background-color: #cce5ff;
    color: #004085;
    border: 1px solid #b8daff;
}

.status-completed {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-cancelled {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.status-unknown {
    background-color: #f8f9fa;
    color: #6c757d;
    border: 1px solid #dee2e6;
}

/* Truncate long text */
.meeting-details-card .text-truncate {
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    display: block;
}

/* Hover effect for description */
.description-cell {
    position: relative;
}

.description-cell:hover .text-truncate {
    white-space: normal;
    overflow: visible;
    background-color: #fff;
    position: absolute;
    z-index: 10;
    padding: 10px;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    max-width: 400px;
    min-width: 200px;
}

/* Ensure proper table layout */
.meeting-details-card .table > tbody > tr > td,
.meeting-details-card .table > tbody > tr > th {
    vertical-align: middle;
}

/* Border radius for table */
.meeting-details-card .table {
    border-radius: 6px;
    overflow: hidden;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .meeting-details-card .card-body {
        padding: 1rem;
    }
    
    .meeting-details-card .table th,
    .meeting-details-card .table td {
        padding: 10px 8px;
        font-size: 0.9rem;
    }
    
    .meeting-details-card .table th {
        width: 35%;
    }
    
    .status-badge {
        padding: 3px 8px;
        font-size: 0.7rem;
    }
}

@media (max-width: 576px) {
    .meeting-details-card .table {
        font-size: 0.85rem;
    }
    
    .meeting-details-card .table th {
        width: 40%;
    }
    
    .meeting-details-card .table th,
    .meeting-details-card .table td {
        padding: 8px 6px;
    }
    
    .description-cell:hover .text-truncate {
        max-width: 250px;
        min-width: 150px;
    }
}
CSS;

$this->registerCss($css);
?>

<div class="meeting-details-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-info-circle"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fas fa-edit"></i>&nbsp;&nbsp;Edit Details', ['meetings/update', 'id' => $meeting->id], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <!-- Card Container -->
    <div class="card">
        
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <tbody>
                        <tr>
                            <th scope="row" width="30%">Title</th>
                            <td width="70%"><?= Html::encode($meeting->title) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Start Time</th>
                            <td><?= Html::encode(Yii::$app->formatter->asDatetime($meeting->start_time, 'php:Y-m-d H:i')) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">End Time</th>
                            <td><?= Html::encode(Yii::$app->formatter->asDatetime($meeting->end_time, 'php:Y-m-d H:i')) ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Location</th>
                            <td><?= Html::encode($meeting->location ?: '-') ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Description</th>
                            <td class="description-cell">
                                <span class="text-truncate" title="<?= Html::encode($meeting->description) ?>">
                                    <?= Html::encode($meeting->description ?: '-') ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Status</th>
                            <td>
                                <?php 
                                $status = $meeting->status ?? 'unknown';
                                $statusMap = [
                                    'scheduled' => ['label' => 'Scheduled', 'class' => 'status-scheduled'],
                                    'completed' => ['label' => 'Completed', 'class' => 'status-completed'],
                                    'cancelled' => ['label' => 'Cancelled', 'class' => 'status-cancelled'],
                                    'unknown' => ['label' => 'Unknown', 'class' => 'status-unknown'],
                                ];
                                
                                $statusInfo = $statusMap[$status] ?? $statusMap['unknown'];
                                ?>
                                <span class="status-badge <?= $statusInfo['class'] ?>">
                                    <?= $statusInfo['label'] ?>
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
// Add JavaScript for description hover effect
$this->registerJs(<<<JS
$(document).ready(function() {
    // Add hover effect for description cell
    $('.description-cell').hover(
        function() {
            var \$truncate = $(this).find('.text-truncate');
            if (\$truncate[0].offsetWidth < \$truncate[0].scrollWidth) {
                $(this).addClass('show-full-description');
            }
        },
        function() {
            $(this).removeClass('show-full-description');
        }
    );
});
JS
);
?>