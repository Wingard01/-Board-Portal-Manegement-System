<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var $meeting \app\models\Meetings */

// Load action items from the meeting relationship
$actions = $meeting->actionItems ?: [];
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

/* Button colors */
.action-items-card .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.action-items-card .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

.action-items-card .btn-light {
    background-color: #fff;
    border-color: #fff;
    color: #1a73e8;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.action-items-card .btn-light:hover {
    background-color: #f8f9fa;
    color: #155ab6;
    transform: translateY(-1px);
}

/* Action icons container */
.action-items-card .action-icons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    white-space: nowrap;
    flex-wrap: nowrap;
    min-height: 32px;
}

/* Action icons */
.action-items-card .action-icon {
    color: #1a73e8;
    font-size: 14px;
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.2s ease;
    border-radius: 4px;
    background-color: transparent;
    line-height: 1;
    vertical-align: middle;
}

.action-items-card .action-icon:hover {
    color: #0c47a1;
    background-color: rgba(26, 115, 232, 0.1);
    transform: translateY(-1px);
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

.status-pending {
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-in-progress {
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

/* Table styling */
.action-items-card .table {
    margin-bottom: 0;
    width: 100%;
    table-layout: fixed;
}

.action-items-card .table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
    vertical-align: middle !important;
    border-bottom: 2px solid #dee2e6;
}

.action-items-card .table td {
    vertical-align: middle !important;
    border-top: 1px solid #dee2e6;
    padding: 12px 8px;
}

/* Action column styling */
.action-items-card .table .action-column {
    width: 140px;
    min-width: 140px;
    text-align: center;
}

/* Status column styling */
.action-items-card .table .status-column {
    width: 100px;
    min-width: 100px;
    text-align: center;
}

.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
    justify-content: center;
}

th .th-flex i {
    margin: 0;
    padding: 0;
}

/* Card styling */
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
    padding: 0.75rem 1rem;
}

/* Stats badges */
.stats-container {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 15px;
    align-items: center;
}

.stats-container .badge {
    font-weight: 500;
    padding: 0.35em 0.65em;
    font-size: 0.8em;
}

/* Checklist item styling */
.checklist-item-row {
    transition: all 0.2s ease;
    border-bottom: 1px solid #dee2e6;
}

.checklist-item-row:hover {
    background-color: #f8fafc;
}

.checklist-item-row.completed {
    background-color: #f8fff8;
    opacity: 0.9;
}

.checklist-item-row.overdue {
    border-left: 4px solid #dc3545;
    background-color: #fff5f5;
}

/* Checkbox styling */
.form-check-input {
    width: 1.2em;
    height: 1.2em;
    border: 2px solid #ced4da;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-top: 0;
}

.form-check-input:checked {
    background-color: #1a73e8;
    border-color: #1a73e8;
}

.form-check-input:disabled {
    background-color: #e9ecef;
    border-color: #ced4da;
    cursor: not-allowed;
    opacity: 0.6;
}

.form-check-input:checked:disabled {
    background-color: #1a73e8;
    border-color: #1a73e8;
}

.form-check-input:focus {
    box-shadow: 0 0 0 0.2rem rgba(26, 115, 232, 0.25);
}

/* Empty state */
.empty-state {
    padding: 3rem 0;
    text-align: center;
}

.empty-state i {
    color: #dee2e6;
    font-size: 3rem;
    margin-bottom: 1rem;
}

/* Priority badges */
.priority-badge {
    font-size: 0.75rem;
    padding: 0.25em 0.6em;
}

/* Overdue styling */
.text-overdue {
    color: #dc3545 !important;
    font-weight: 600;
}

/* Text truncation */
.text-truncate-cell {
    max-width: 300px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Agenda item reference */
.agenda-item-ref {
    color: #6c757d;
    font-size: 0.8rem;
    display: block;
    margin-top: 2px;
}

.agenda-item-ref i {
    color: #1a73e8;
    margin-right: 4px;
}

/* Overdue badge */
.overdue-badge {
    background-color: #dc3545;
    color: white;
    font-size: 0.7rem;
    padding: 2px 6px;
    border-radius: 10px;
    margin-top: 2px;
    display: inline-block;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .action-items-card .action-icons {
        gap: 6px;
    }
    
    .action-items-card .action-icon {
        width: 24px;
        height: 24px;
        font-size: 12px;
    }
    
    .action-items-card .table td {
        padding: 8px 4px;
    }
    
    .action-items-card .action-column {
        width: 120px;
        min-width: 120px;
    }
    
    .action-items-card .status-column {
        width: 80px;
        min-width: 80px;
    }
    
    .status-badge {
        padding: 3px 8px;
        font-size: 0.7rem;
    }
    
    .stats-container {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .text-truncate-cell {
        max-width: 200px;
    }
}

@media (max-width: 576px) {
    .text-truncate-cell {
        max-width: 150px;
    }
    
    .agenda-item-ref {
        display: none;
    }
}
CSS;

$this->registerCss($css);
?>

<div class="action-items-card">
    <!-- Header Row -->
    <div class="row mb-2">
        <div class="col">
            <h4><i class="fas fa-tasks"></i>&nbsp;Action Items Checklist</h4>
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

    <!-- Card Container -->
    <div class="card">
        
        
        <div class="card-body p-3">
            <?php if (empty($actions)): ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                    <h6 class="alert-heading">No Action Items Yet</h6>
                    <p class="mb-0">Click "Add Action Item" to create your first action item</p>
                </div>
            <?php else: ?>
                <!-- Statistics -->
                <div class="stats-container mb-3">
                    <span class="badge bg-secondary">
                        Total: <?= count($actions) ?>
                    </span>
                    <span class="badge bg-success">
                        Completed: <?= count(array_filter($actions, fn($a) => $a->status === 'completed')) ?>
                    </span>
                    <span class="badge bg-primary">
                        In Progress: <?= count(array_filter($actions, fn($a) => $a->status === 'in_progress')) ?>
                    </span>
                    <span class="badge bg-warning">
                        Pending: <?= count(array_filter($actions, fn($a) => $a->status === 'pending')) ?>
                    </span>
                    <small class="text-dark ms-auto">
                        <i class="fas fa-info-circle"></i> Check items to mark as completed
                    </small>
                </div>

                <?php $form = ActiveForm::begin([
                    'id' => 'action-checklist-form',
                    'action' => ['action-items/bulk-update'],
                ]); ?>
                
                <?= Html::hiddenInput('meeting_id', $meeting->id) ?>
                <?= Html::hiddenInput('bulk_status', '', ['id' => 'bulk-status-input']) ?>
                <?= Html::hiddenInput('bulk_action', '', ['id' => 'bulk-action-input']) ?>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="40" class="text-center">
                                    <div class="th-flex">
                                        <i class="fas fa-check"></i>
                                    </div>
                                </th>
                                <th>
                                    <div class="th-flex">
                                        <i class="fas fa-align-left"></i> Description
                                    </div>
                                </th>
                                <th width="120" class="text-center">
                                    <div class="th-flex">
                                        <i class="fas fa-info-circle"></i> Status
                                    </div>
                                </th>
                                <th width="150" class="text-center">
                                    <div class="th-flex">
                                        <i class="fas fa-user"></i> Assigned
                                    </div>
                                </th>
                                <th width="120" class="text-center">
                                    <div class="th-flex">
                                        <i class="fas fa-calendar"></i> Due Date
                                    </div>
                                </th>
                                <th width="140" class="text-center">
                                    <div class="th-flex">
                                        <i class="fas fa-cog"></i> Actions
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($actions as $index => $action): ?>
                            <?php 
                            $isCompleted = $action->status === 'completed';
                            $isChecked = $isCompleted;
                            $isDisabled = $isCompleted;
                            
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
                            <tr class="checklist-item-row <?= $isCompleted ? 'completed' : '' ?> <?= $isOverdue ? 'overdue' : '' ?>">
                                <!-- Checkbox -->
                                <td class="text-center">
                                    <div class="form-check d-inline-block">
                                        <input class="form-check-input action-checkbox" 
                                               type="checkbox" 
                                               name="action_ids[]" 
                                               value="<?= $action->id ?>" 
                                               id="action_<?= $action->id ?>"
                                               data-id="<?= $action->id ?>"
                                               data-status="<?= $action->status ?>"
                                               <?= $isChecked ? 'checked' : '' ?>
                                               <?= $isDisabled ? 'disabled' : '' ?>>
                                        <label class="form-check-label" for="action_<?= $action->id ?>"></label>
                                    </div>
                                </td>
                                
                                <!-- Description -->
<td class="text-center">
    <div class="text-truncate-cell d-inline-block" title="<?= Html::encode($action->description . ($action->agendaItem && $action->agendaItem->title ? ' (' . $action->agendaItem->title . ')' : '')) ?>">
        <div class="<?= $isCompleted ? 'text-muted text-decoration-line-through' : 'text-dark' ?>">
            <?= Html::encode($action->description) ?>
        </div>
        <?php if ($action->agendaItem && $action->agendaItem->title): ?>
        <small class="agenda-item-ref">
            <i class="fas fa-list"></i> 
            <?= Html::encode($action->agendaItem->title) ?>
        </small>
        <?php endif; ?>
    </div>
</td>
                                
                                <!-- Status -->
                                <td class="text-center">
                                    <?php 
                                    $statusClass = '';
                                    switch($action->status) {
                                        case 'pending': $statusClass = 'status-pending'; break;
                                        case 'in_progress': $statusClass = 'status-in-progress'; break;
                                        case 'completed': $statusClass = 'status-completed'; break;
                                        case 'cancelled': $statusClass = 'status-cancelled'; break;
                                        default: $statusClass = 'status-pending';
                                    }
                                    ?>
                                    <span class="status-badge <?= $statusClass ?>">
                                        <?= ucfirst(str_replace('_', ' ', $action->status)) ?>
                                    </span>
                                </td>
                                
                                <!-- Assigned To -->
                                <td class="text-center">
                                    <?php if ($action->assignedTo && $action->assignedTo->username): ?>
                                        <?= Html::encode($action->assignedTo->username) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not assigned</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Due Date -->
                                <td class="text-center">
                                    <?php if ($action->due_date): ?>
                                        <div class="<?= $isOverdue ? 'text-overdue' : 'text-muted' ?>">
                                            <?= Yii::$app->formatter->asDate($action->due_date, 'short') ?>
                                            <?php if ($isOverdue): ?>
                                            <br>
                                            <span class="overdue-badge">Overdue</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">Not set</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Actions -->
                                <td class="text-center">
                                    <div class="action-icons">
                                        <?= Html::a('<i class="fas fa-eye"></i>', 
                                            ['action-items/view', 'id' => $action->id], 
                                            [
                                                'class' => 'action-icon',
                                                'title' => 'View details',
                                                'data-toggle' => 'tooltip'
                                            ]
                                        ) ?>
                                        <?= Html::a('<i class="fas fa-edit"></i>', 
                                            ['action-items/update', 'id' => $action->id], 
                                            [
                                                'class' => 'action-icon',
                                                'title' => 'Edit',
                                                'data-toggle' => 'tooltip'
                                            ]
                                        ) ?>
                                        <?= Html::a('<i class="fas fa-trash"></i>', 
                                            ['action-items/delete', 'id' => $action->id], 
                                            [
                                                'class' => 'action-icon',
                                                'title' => 'Delete',
                                                'data-toggle' => 'tooltip',
                                                'data' => [
                                                    'confirm' => 'Are you sure you want to delete this action item?',
                                                    'method' => 'post',
                                                ]
                                            ]
                                        ) ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php ActiveForm::end(); ?>
                
                <!-- Info Note -->
                <div class="mt-3 pt-3 border-top">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> 
                        Check items to mark as completed. Completed items are auto-checked and cannot be unchecked.
                        <?php if ($isOverdue): ?>
                        <span class="text-danger ms-2">
                            <i class="fas fa-exclamation-triangle"></i> Items highlighted in red are overdue.
                        </span>
                        <?php endif; ?>
                    </small>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$this->registerJs(<<<JS
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip({
        trigger: 'hover'
    });
    
    // Initialize checkboxes based on status
    function initializeCheckboxes() {
        $('.action-checkbox').each(function() {
            var checkbox = $(this);
            var status = checkbox.data('status');
            
            // Auto-check completed items and disable them
            if (status === 'completed') {
                checkbox.prop('checked', true).prop('disabled', true);
                checkbox.closest('tr').addClass('completed');
            } else {
                checkbox.prop('checked', false).prop('disabled', false);
                checkbox.closest('tr').removeClass('completed');
            }
        });
    }
    
    // Initialize checkboxes on page load
    initializeCheckboxes();
    
    // Handle checkbox changes
    $('.action-checkbox').change(function() {
        if ($(this).is(':checked')) {
            // When checking a box, set it to be marked as completed
            $(this).data('status', 'completed');
            $('#bulk-status-input').val('completed');
            $('#bulk-action-input').val('check_completed');
            
            // Submit the form when checkbox is checked
            $(this).closest('form').submit();
        }
    });
    
    // Handle form submission via AJAX
    $('#action-checklist-form').on('submit', function(e) {
        e.preventDefault();
        
        var selectedItems = $('.action-checkbox:checked');
        if (selectedItems.length === 0) {
            return;
        }
        
        var form = $(this);
        var bulkStatus = $('#bulk-status-input').val();
        var bulkAction = $('#bulk-action-input').val();
        
        if (!bulkStatus && selectedItems.length > 0) {
            bulkStatus = 'completed';
        }
        
        if (bulkAction === 'check_completed') {
            bulkStatus = 'completed';
        }
        
        var formData = form.serialize();
        
        if (bulkStatus) {
            formData += '&bulk_status=' + bulkStatus;
        }
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    // Show success message
                    showToast('Action item marked as completed!', 'success');
                    
                    // Reload page after delay
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    showToast(response.message || 'Failed to update action item.', 'error');
                }
            },
            error: function(xhr, status, error) {
                showToast('An error occurred. Please try again.', 'error');
            }
        });
    });
    
    // Helper function to show toast notifications
    function showToast(message, type) {
        // Remove existing toasts
        $('.toast-container').remove();
        
        var icon = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
        var bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
        
        var toast = '<div class="toast-container position-fixed bottom-0 end-0 p-3">' +
                    '<div class="toast align-items-center text-white ' + bgClass + ' border-0" role="alert">' +
                    '<div class="d-flex">' +
                    '<div class="toast-body">' +
                    '<i class="' + icon + ' me-2"></i> ' + message +
                    '</div>' +
                    '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
                    '</div>' +
                    '</div>' +
                    '</div>';
        
        $('body').append(toast);
        $('.toast').toast({ delay: 3000 }).toast('show');
    }
});
JS
);
?>