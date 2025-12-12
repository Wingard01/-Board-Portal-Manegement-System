<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var $meeting \app\models\Meetings */

// Load action items from the meeting relationship
$actions = $meeting->actionItems ?: [];

$this->title = 'Action Items Checklist';
?>

<?php
$css = <<<CSS
.action-items-card h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.action-items-card .fa-tasks {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}

.action-items-card .float-right .btn {
    margin-top: -2px;
}

/* Add button color */
.action-items-card .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.action-items-card .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.action-items-card .action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
}
.action-items-card .action-icon:hover {
    color: #155ab6 !important;
}

/* Status badges */
.badge.bg-warning {
    background-color: #ffc107 !important;
}
.badge.bg-primary {
    background-color: #1a73e8 !important;
}
.badge.bg-success {
    background-color: #28a745 !important;
}
.badge.bg-danger {
    background-color: #dc3545 !important;
}
.badge.bg-secondary {
    background-color: #6c757d !important;
}

.action-items-card .card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    margin-bottom: 1rem;
}

.action-items-card .card-header {
    background-color: #1a73e8 !important;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.action-items-card .table {
    margin-bottom: 0;
}

.action-items-card .table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
}

/* Ensure proper alignment */
.action-items-card .table td {
    vertical-align: middle !important;
}

/* Checkbox styling */
.checkbox-container {
    position: relative;
    display: inline-block;
    width: 24px;
    height: 24px;
    margin: 0 10px 0 0;
}

.checkbox-container input[type="checkbox"] {
    opacity: 0;
    position: absolute;
    width: 100%;
    height: 100%;
    cursor: pointer;
    z-index: 2;
}

.checkmark {
    position: absolute;
    top: 0;
    left: 0;
    width: 24px;
    height: 24px;
    background-color: #f8f9fa;
    border: 2px solid #ddd;
    border-radius: 4px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.checkbox-container input[type="checkbox"]:checked ~ .checkmark {
    background-color: #28a745;
    border-color: #28a745;
}

.checkmark:after {
    content: "";
    position: absolute;
    display: none;
    left: 8px;
    top: 4px;
    width: 6px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.checkbox-container input[type="checkbox"]:checked ~ .checkmark:after {
    display: block;
}

/* Strikethrough for completed items */
.completed-item {
    text-decoration: line-through;
    color: #6c757d !important;
}

/* Hover effects for checkboxes */
.checkbox-container:hover .checkmark {
    border-color: #28a745;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .checkbox-container {
        width: 20px;
        height: 20px;
        margin: 0 8px 0 0;
    }
    
    .checkmark {
        width: 20px;
        height: 20px;
    }
    
    .checkmark:after {
        left: 6px;
        top: 3px;
        width: 5px;
        height: 8px;
    }
}
CSS;

$this->registerCss($css);
?>

<div class="action-items-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fas fa-tasks"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fas fa-plus"></i>&nbsp;&nbsp;Add Action Item', 
                    ['action-items/create', 'meeting_id' => $meeting->id], 
                    ['class' => 'btn btn-primary']
                ) ?>
            </div>
        </div>
    </div>

    <?php if (empty($actions)): ?>
        <div class="alert alert-info">
            No action items yet. Click "Add Action Item" to add one.
        </div>
    <?php else: ?>
        <div class="table-responsive card">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th style="width: 40px;">#</th>
                        <th style="width: 50px;"><i class="fas fa-check"></i></th>
                        <th><i class="fas fa-align-left"></i> Description</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                        <th><i class="fas fa-user"></i> Assigned To</th>
                        <th><i class="fas fa-calendar"></i> Due Date</th>
                        <th><i class="fas fa-cog"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($actions as $index => $action): ?>
                    <?php 
                    $isCompleted = $action->status === 'completed';
                    $itemClass = $isCompleted ? 'completed-item' : '';
                    
                    // Check if due date is past and item is not completed
                    $isOverdue = false;
                    if ($action->due_date && !$isCompleted) {
                        $dueDate = new DateTime($action->due_date);
                        $today = new DateTime();
                        if ($dueDate < $today) {
                            $isOverdue = true;
                        }
                    }
                    ?>
                    <tr data-id="<?= $action->id ?>" class="<?= $itemClass ?>">
                        <td><?= $index + 1 ?></td>
                        <td>
                            <label class="checkbox-container">
                                <input type="checkbox" 
                                       class="action-item-checkbox" 
                                       data-id="<?= $action->id ?>"
                                       data-url="<?= Url::to(['action-items/toggle-status']) ?>"
                                       <?= $isCompleted ? 'checked' : '' ?>
                                       <?= Yii::$app->user->can('updateActionItem', ['actionItem' => $action]) ? '' : 'disabled' ?>>
                                <span class="checkmark"></span>
                            </label>
                        </td>
                        <td>
                            <span class="action-description <?= $itemClass ?>">
                                <?= Html::encode($action->description ?: '-') ?>
                            </span>
                            <?php if ($action->agendaItem && $action->agendaItem->title): ?>
                            <div class="text-muted" style="font-size: 0.8rem;">
                                <i class="fas fa-list"></i> <?= Html::encode($action->agendaItem->title) ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                            $statusClass = '';
                            switch($action->status) {
                                case 'pending': $statusClass = 'bg-warning'; break;
                                case 'in_progress': $statusClass = 'bg-primary'; break;
                                case 'completed': $statusClass = 'bg-success'; break;
                                case 'cancelled': $statusClass = 'bg-danger'; break;
                                default: $statusClass = 'bg-warning';
                            }
                            ?>
                            <span class="badge <?= $statusClass ?>">
                                <?= ucfirst(str_replace('_', ' ', $action->status ?: 'Pending')) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($action->assignedTo && $action->assignedTo->username): ?>
                                <?= Html::encode($action->assignedTo->username) ?>
                            <?php else: ?>
                                <span class="text-muted">Not assigned</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($action->due_date): ?>
                                <span class="<?= $itemClass ?>">
                                    <?= Yii::$app->formatter->asDate($action->due_date, 'short') ?>
                                </span>
                                <?php if ($isOverdue): ?>
                                <div class="badge bg-danger">Overdue</div>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">Not set</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= Html::a('<i class="fas fa-eye"></i>', 
                                ['action-items/view', 'id' => $action->id], 
                                [
                                    'class' => 'action-icon',
                                    'title' => 'View'
                                ]
                            ) ?>
                            <?= Html::a('<i class="fas fa-edit"></i>', 
                                ['action-items/update', 'id' => $action->id], 
                                [
                                    'class' => 'action-icon',
                                    'title' => 'Edit'
                                ]
                            ) ?>
                            <?= Html::a('<i class="fas fa-trash"></i>', 
                                ['action-items/delete', 'id' => $action->id], 
                                [
                                    'class' => 'action-icon',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this action item?',
                                        'method' => 'post'
                                    ]
                                ]
                            ) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Summary footer -->
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="alert alert-light">
                    <?php
                    $totalCount = count($actions);
                    $completedCount = count(array_filter($actions, fn($a) => $a->status === 'completed'));
                    $pendingCount = count(array_filter($actions, fn($a) => $a->status === 'pending'));
                    $inProgressCount = count(array_filter($actions, fn($a) => $a->status === 'in_progress'));
                    $percentage = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;
                    ?>
                    <strong>Progress: <?= $completedCount ?> of <?= $totalCount ?> completed (<?= $percentage ?>%)</strong>
                    <div class="progress mt-2" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: <?= $percentage ?>%"></div>
                    </div>
                    <div class="mt-2">
                        <span class="badge bg-success"><?= $completedCount ?> Completed</span>
                        <span class="badge bg-primary"><?= $inProgressCount ?> In Progress</span>
                        <span class="badge bg-warning"><?= $pendingCount ?> Pending</span>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php
$js = <<<JS
$(document).ready(function() {
    // Handle checkbox toggle
    $('.action-item-checkbox').on('change', function() {
        var checkbox = $(this);
        var actionItemId = checkbox.data('id');
        var url = checkbox.data('url');
        var isChecked = checkbox.is(':checked');
        var row = checkbox.closest('tr');
        var description = row.find('.action-description');
        var dueDate = row.find('td:nth-child(6) span:first');
        
        // Show loading state
        checkbox.prop('disabled', true);
        
        // Send AJAX request to update status
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                id: actionItemId,
                status: isChecked ? 'completed' : 'pending',
                _csrf: yii.getCsrfToken()
            },
            success: function(response) {
                if (response.success) {
                    // Update UI
                    if (isChecked) {
                        row.addClass('completed-item');
                        description.addClass('completed-item');
                        dueDate.addClass('completed-item');
                        row.find('.badge').removeClass('bg-warning bg-primary').addClass('bg-success').text('Completed');
                    } else {
                        row.removeClass('completed-item');
                        description.removeClass('completed-item');
                        dueDate.removeClass('completed-item');
                        row.find('.badge').removeClass('bg-success').addClass('bg-warning').text('Pending');
                    }
                    
                    // Update summary
                    updateSummary();
                    
                    // Show success message
                    toastr.success(response.message || 'Status updated successfully');
                } else {
                    // Revert checkbox state
                    checkbox.prop('checked', !isChecked);
                    toastr.error(response.message || 'Failed to update status');
                }
            },
            error: function(xhr, status, error) {
                // Revert checkbox state
                checkbox.prop('checked', !isChecked);
                toastr.error('Error updating status: ' + error);
            },
            complete: function() {
                checkbox.prop('disabled', false);
            }
        });
    });
    
    // Function to update summary statistics
    function updateSummary() {
        var total = $('.action-item-checkbox').length;
        var completed = $('.action-item-checkbox:checked').length;
        var pending = $('.action-item-checkbox').filter(function() {
            return !$(this).is(':checked');
        }).length;
        var percentage = total > 0 ? Math.round((completed / total) * 100) : 0;
        
        // Update progress bar
        $('.progress-bar').css('width', percentage + '%');
        
        // Update counts - you might want to reload the summary section or update specific elements
        // For now, we'll just refresh the page to get updated counts from server
        location.reload();
    }
    
    // Add hover effect to checkboxes
    $('.checkbox-container').hover(
        function() {
            $(this).find('.checkmark').css('border-color', '#28a745');
        },
        function() {
            if (!$(this).find('input').is(':checked')) {
                $(this).find('.checkmark').css('border-color', '#ddd');
            }
        }
    );
    
    // Initialize tooltips
    $('[title]').tooltip({
        trigger: 'hover',
        placement: 'top'
    });
});
JS;

$this->registerJs($js);
?>