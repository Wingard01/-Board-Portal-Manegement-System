<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var $meeting \app\models\Meetings */

// Load action items from the meeting relationship
$actions = $meeting->actionItems ?: [];
?>

<!-- Card-based container for the action items with checklist format -->
<div class="card shadow-sm border-0 action-checklist-card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-tasks me-2"></i>Action Items Checklist
        </h5>
        <?= Html::a('<i class="fas fa-plus"></i> Add Action', 
            ['action-items/create', 'meeting_id' => $meeting->id], 
            [
                'class' => 'btn btn-light btn-sm',
                'data-toggle' => 'tooltip',
                'title' => 'Add a new action item to this meeting',
            ]
        ) ?>
    </div>
    <div class="card-body p-4">
        <?php if (empty($actions)): ?>
            <div class="alert alert-info text-center" role="alert">
                <i class="fas fa-clipboard-list fa-2x mb-3"></i>
                <h6 class="alert-heading">No Action Items Yet</h6>
                <p class="mb-0">Click "Add Action" to create your first action item</p>
            </div>
        <?php else: ?>
            <div class="action-checklist">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="badge bg-secondary me-2">
                            Total: <?= count($actions) ?>
                        </span>
                        <span class="badge bg-success me-2">
                            Completed: <?= count(array_filter($actions, fn($a) => $a->status === 'completed')) ?>
                        </span>
                        <span class="badge bg-primary me-2"> <!-- Changed from bg-info to bg-primary -->
                            In Progress: <?= count(array_filter($actions, fn($a) => $a->status === 'in_progress')) ?>
                        </span>
                        <span class="badge bg-warning">
                            Pending: <?= count(array_filter($actions, fn($a) => $a->status === 'pending')) ?>
                        </span>
                    </div>
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> Completed items are auto-checked and locked
                        </small>
                    </div>
                </div>
                
                <?php $form = ActiveForm::begin([
                    'id' => 'action-checklist-form',
                    'action' => ['action-items/bulk-update'],
                ]); ?>
                
                <?= Html::hiddenInput('meeting_id', $meeting->id) ?>
                <?= Html::hiddenInput('bulk_status', '', ['id' => 'bulk-status-input']) ?>
                <?= Html::hiddenInput('bulk_action', '', ['id' => 'bulk-action-input']) ?>
                
                <div class="list-group">
                    <?php foreach ($actions as $index => $action): ?>
                    <?php 
                    $isCompleted = $action->status === 'completed';
                    $isChecked = $isCompleted;
                    $isDisabled = $isCompleted; // Disable checkbox if completed
                    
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
                    <div class="list-group-item list-group-item-action checklist-item <?= $isCompleted ? 'completed' : '' ?> <?= $isOverdue ? 'overdue' : '' ?>">
                        <div class="d-flex w-100 align-items-start">
                            <!-- Checkbox -->
                            <div class="form-check me-3 mt-1">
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
                            
                            <!-- Action Details -->
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1 <?= $isCompleted ? 'text-muted text-decoration-line-through' : 'text-dark' ?>">
                                            <?= Html::encode($action->description) ?>
                                        </h6>
                                        
                                        <div class="action-details">
                                            <?php if ($action->agendaItem && $action->agendaItem->title): ?>
                                            <span class="badge bg-info me-2">
                                                <i class="fas fa-list"></i> <?= Html::encode($action->agendaItem->title) ?>
                                            </span>
                                            <?php endif; ?>
                                            
                                            <?php if ($action->assignedTo && $action->assignedTo->username): ?>
                                            <span class="badge bg-light text-dark me-2">
                                                <i class="fas fa-user"></i> <?= Html::encode($action->assignedTo->username) ?>
                                            </span>
                                            <?php endif; ?>
                                            
                                            <?php 
                                            $statusClass = '';
                                            switch($action->status) {
                                                case 'completed': $statusClass = 'bg-success'; break;
                                                case 'in_progress': $statusClass = 'bg-primary'; break; // Changed from bg-info to bg-primary
                                                case 'pending': $statusClass = 'bg-warning'; break;
                                                case 'cancelled': $statusClass = 'bg-danger'; break;
                                                default: $statusClass = 'bg-secondary';
                                            }
                                            ?>
                                            <span class="badge <?= $statusClass ?> me-2">
                                                <?= Html::encode(ucfirst(str_replace('_', ' ', $action->status))) ?>
                                            </span>
                                            
                                            <?php if ($action->due_date): ?>
                                            <small class="<?= $isOverdue ? 'text-danger fw-bold' : 'text-muted' ?>">
                                                <i class="fas fa-calendar <?= $isOverdue ? 'text-danger' : '' ?>"></i> 
                                                Due: <?= Yii::$app->formatter->asDate($action->due_date, 'short') ?>
                                                <?php if ($isOverdue): ?>
                                                <span class="badge bg-danger ms-1">Overdue</span>
                                                <?php endif; ?>
                                            </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="action-buttons ms-3">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <?= Html::a('<i class="fas fa-eye"></i>', 
                                                ['action-items/view', 'id' => $action->id], 
                                                [
                                                    'class' => 'btn btn-outline-info',
                                                    'data-toggle' => 'tooltip',
                                                    'title' => 'View details',
                                                ]
                                            ) ?>
                                            <?= Html::a('<i class="fas fa-edit"></i>', 
                                                ['action-items/update', 'id' => $action->id], 
                                                [
                                                    'class' => 'btn btn-outline-warning',
                                                    'data-toggle' => 'tooltip',
                                                    'title' => 'Edit',
                                                ]
                                            ) ?>
                                            <?= Html::a('<i class="fas fa-trash"></i>', 
                                                ['action-items/delete', 'id' => $action->id], 
                                                [
                                                    'class' => 'btn btn-outline-danger',
                                                    'data' => [
                                                        'confirm' => 'Are you sure you want to delete this action item?',
                                                        'method' => 'post',
                                                    ],
                                                    'data-toggle' => 'tooltip',
                                                    'title' => 'Delete',
                                                ]
                                            ) ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Show priority if your model has it -->
                                <?php if (property_exists($action, 'priority') && $action->priority): ?>
                                <div class="priority-indicator mt-2">
                                    <span class="badge 
                                        <?= $action->priority === 'high' ? 'bg-danger' : 
                                           ($action->priority === 'medium' ? 'bg-warning' : 'bg-info') ?>">
                                        <i class="fas fa-flag"></i> 
                                        <?= ucfirst($action->priority) ?> Priority
                                    </span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Removed Bulk Actions Section -->
                
                <?php ActiveForm::end(); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Register custom CSS for the checklist styling
$this->registerCss(<<<CSS
/* Card styling */
.action-checklist-card {
    border-radius: 12px;
    overflow: hidden;
}

/* Card header styling - Changed purple to blue */
.card-header.bg-primary {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%) !important;
    border-bottom: none;
    padding: 1rem 1.5rem;
}

.card-header h5 {
    font-weight: 600;
    display: flex;
    align-items: center;
}

/* Checklist items */
.checklist-item {
    border-left: none;
    border-right: none;
    padding: 1.25rem 1.5rem;
    border-color: #e3e8f0;
    transition: all 0.2s ease;
}

.checklist-item:first-child {
    border-top: none;
}

.checklist-item:hover {
    background-color: #f8fafc;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.checklist-item.completed {
    background-color: #f8fff8;
    opacity: 0.9;
}

.checklist-item.completed:hover {
    background-color: #f0fff0;
    opacity: 1;
}

/* Overdue items styling */
.checklist-item.overdue {
    border-left: 4px solid #dc3545;
    background-color: #fff5f5;
}

.checklist-item.overdue:hover {
    background-color: #ffeaea;
}

/* Checkbox styling */
.form-check-input {
    width: 1.2em;
    height: 1.2em;
    border: 2px solid #ced4da;
    cursor: pointer;
    transition: all 0.2s ease;
}

.form-check-input:checked {
    background-color: #3498db;
    border-color: #3498db;
}

.form-check-input:disabled {
    background-color: #e9ecef;
    border-color: #ced4da;
    cursor: not-allowed;
}

.form-check-input:checked:disabled {
    background-color: #3498db;
    border-color: #3498db;
    opacity: 0.6;
}

.form-check-input:focus {
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

/* Action details */
.action-details {
    margin-top: 0.5rem;
}

.badge {
    font-weight: 500;
    padding: 0.35em 0.65em;
    font-size: 0.8em;
}

.badge.bg-primary {
    background-color: #3498db !important;
}

/* Action buttons */
.action-buttons .btn-group {
    opacity: 0.7;
    transition: opacity 0.2s ease;
}

.checklist-item:hover .action-buttons .btn-group {
    opacity: 1;
}

.btn-outline-info, .btn-outline-warning, .btn-outline-danger {
    border-width: 1px;
}

.btn-outline-info:hover {
    background-color: #17a2b8;
    border-color: #17a2b8;
}

.btn-outline-warning:hover {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #000;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    border-color: #dc3545;
}

/* Empty state */
.alert-info {
    background-color: #e8f4ff;
    border: 2px dashed #c2dcff;
    border-radius: 8px;
    color: #3498db;
}

.alert-info .fa-clipboard-list {
    color: #3498db;
}

/* Priority badges */
.priority-indicator {
    margin-top: 0.5rem;
}

/* Status indicator for completed items */
.status-indicator {
    font-size: 0.8em;
    color: #27ae60;
}

/* Overdue text styling */
.text-danger {
    color: #dc3545 !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1rem !important;
    }
    
    .checklist-item {
        padding: 1rem;
    }
    
    .action-details {
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .action-buttons .btn-group {
        flex-wrap: wrap;
    }
    
    .action-buttons .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .btn-group {
        flex-wrap: wrap;
        gap: 0.25rem;
    }
    
    .btn-group .btn {
        margin: 0.125rem;
    }
}
CSS
);

// Register JavaScript for checklist functionality
$this->registerJs(<<<JS
$(document).ready(function() {
    // Initialize Bootstrap tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Initialize checkboxes based on status
    function initializeCheckboxes() {
        $('.action-checkbox').each(function() {
            var checkbox = $(this);
            var status = checkbox.data('status');
            
            // Auto-check completed items and disable them
            if (status === 'completed') {
                checkbox.prop('checked', true).prop('disabled', true);
                checkbox.closest('.checklist-item').addClass('completed');
            } else {
                checkbox.prop('checked', false).prop('disabled', false);
                checkbox.closest('.checklist-item').removeClass('completed');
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
    
    // Handle form submission via AJAX for better UX
    $('#action-checklist-form').on('submit', function(e) {
        e.preventDefault();
        
        // Check if any items are selected
        var selectedItems = $('.action-checkbox:checked');
        if (selectedItems.length === 0) {
            return;
        }
        
        var form = $(this);
        var bulkStatus = $('#bulk-status-input').val();
        var bulkAction = $('#bulk-action-input').val();
        
        // If no bulk status is set but checkboxes are checked, mark as completed
        if (!bulkStatus && selectedItems.length > 0) {
            bulkStatus = 'completed';
        }
        
        // If bulk action is check_completed, we're checking checkboxes to mark as completed
        if (bulkAction === 'check_completed') {
            bulkStatus = 'completed';
        }
        
        // Prepare form data
        var formData = form.serialize();
        
        // Add bulk status if not already in form data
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
                    showToast('success', response.message || 'Action item marked as completed!');
                    
                    // Reload page after delay to show updated status
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    showToast('error', response.message || 'Failed to update action item.');
                }
            },
            error: function(xhr, status, error) {
                showToast('error', 'An error occurred. Please try again.');
            }
        });
    });
    
    // Helper function to show toast notifications
    function showToast(type, message) {
        // Remove existing toasts
        $('.toast-container').remove();
        
        var icon = type === 'success' ? 'fas fa-check-circle' : 
                   type === 'warning' ? 'fas fa-exclamation-triangle' : 'fas fa-exclamation-circle';
        var bgClass = type === 'success' ? 'bg-success' : 
                      type === 'warning' ? 'bg-warning' : 'bg-danger';
        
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
    
    // Update the info text
    $('.text-muted .fa-info-circle').closest('small').html(
        '<i class="fas fa-info-circle"></i> Check items to mark as completed. Completed items are auto-checked and locked.'
    );
});
JS
);