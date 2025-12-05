<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\ActionItems;

/* @var $this yii\web\View */
/* @var $meeting \app\models\Meetings */
/* @var $actionItems \app\models\ActionItems[] */

$this->title = 'Bulk Update Action Items';
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['meetings/index']];
$this->params['breadcrumbs'][] = ['label' => $meeting->title, 'url' => ['meetings/view', 'id' => $meeting->id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="action-items-bulk-update">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">
                <i class="fas fa-edit me-2"></i> <?= Html::encode($this->title) ?>
            </h3>
            <p class="mb-0 text-white-50">Update multiple action items at once</p>
        </div>
        
        <div class="card-body">
            <!-- Summary Section -->
            <div class="alert alert-info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Meeting:</strong> <?= Html::encode($meeting->title) ?>
                    </div>
                    <div>
                        <span class="badge bg-secondary">
                            Total Actions: <?= count($actionItems) ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <?php $form = ActiveForm::begin([
                'id' => 'bulk-update-form',
                'action' => ['bulk-update'],
            ]); ?>
            
            <?= Html::hiddenInput('meeting_id', $meeting->id) ?>
            
            <!-- Action Items Selection -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-list-check me-2"></i> Select Action Items
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="select-all-items">
                            <label class="form-check-label fw-bold" for="select-all-items">
                                Select All Action Items
                            </label>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="50">Select</th>
                                    <th>Description</th>
                                    <th width="120">Current Status</th>
                                    <th width="150">Assigned To</th>
                                    <th width="120">Due Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($actionItems as $index => $item): ?>
                                <tr>
                                    <td>
                                        <div class="form-check">
                                            <input class="form-check-input item-checkbox" 
                                                   type="checkbox" 
                                                   name="action_ids[]" 
                                                   value="<?= $item->id ?>" 
                                                   id="item_<?= $item->id ?>">
                                        </div>
                                    </td>
                                    <td>
                                        <label for="item_<?= $item->id ?>" class="mb-0 cursor-pointer">
                                            <?= Html::encode($item->description) ?>
                                        </label>
                                        <?php if ($item->agendaItem): ?>
                                        <div class="text-muted small">
                                            <i class="fas fa-list"></i> <?= Html::encode($item->agendaItem->title) ?>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = '';
                                        switch($item->status) {
                                            case 'completed': $statusClass = 'badge-success'; break;
                                            case 'in_progress': $statusClass = 'badge-info'; break;
                                            case 'pending': $statusClass = 'badge-warning'; break;
                                            case 'cancelled': $statusClass = 'badge-danger'; break;
                                            default: $statusClass = 'badge-secondary';
                                        }
                                        ?>
                                        <span class="badge <?= $statusClass ?>">
                                            <?= Html::encode(ucfirst(str_replace('_', ' ', $item->status))) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= $item->assignedTo ? Html::encode($item->assignedTo->username) : '-' ?>
                                    </td>
                                    <td>
                                        <?= $item->due_date ? Yii::$app->formatter->asDate($item->due_date, 'short') : '-' ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        <span id="selected-count" class="badge bg-primary">0 items selected</span>
                    </div>
                </div>
            </div>
            
            <!-- Bulk Update Fields -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-sliders me-2"></i> Update Fields
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Status Update -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold">Update Status</label>
                                <div class="btn-group-vertical w-100" role="group">
                                    <button type="button" class="btn btn-outline-success text-start bulk-status-btn" data-status="completed">
                                        <i class="fas fa-check-circle me-2"></i> Mark as Completed
                                    </button>
                                    <button type="button" class="btn btn-outline-info text-start bulk-status-btn" data-status="in_progress">
                                        <i class="fas fa-sync me-2"></i> Mark as In Progress
                                    </button>
                                    <button type="button" class="btn btn-outline-warning text-start bulk-status-btn" data-status="pending">
                                        <i class="fas fa-clock me-2"></i> Mark as Pending
                                    </button>
                                    <button type="button" class="btn btn-outline-danger text-start bulk-status-btn" data-status="cancelled">
                                        <i class="fas fa-times-circle me-2"></i> Mark as Cancelled
                                    </button>
                                </div>
                                <?= Html::hiddenInput('bulk_status', '', ['id' => 'bulk-status-input']) ?>
                            </div>
                        </div>
                        
                        <!-- Assigned To Update -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold">Update Assigned To</label>
                                <?= Html::dropDownList('assigned_to', '', 
                                    ArrayHelper::map($users, 'id', 'username'), 
                                    [
                                        'class' => 'form-control select2',
                                        'prompt' => '-- Keep current --',
                                        'id' => 'assigned-to-select'
                                    ]
                                ) ?>
                            </div>
                            
                            <!-- Due Date Update -->
                            <div class="form-group mt-3">
                                <label class="form-label fw-bold">Update Due Date</label>
                                <div class="input-group">
                                    <?= Html::textInput('due_date', '', [
                                        'class' => 'form-control datepicker',
                                        'placeholder' => 'YYYY-MM-DD',
                                        'id' => 'due-date-input'
                                    ]) ?>
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar"></i>
                                    </span>
                                </div>
                                <small class="text-muted">Leave empty to keep current due dates</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Notes -->
                    <div class="form-group mt-3">
                        <label class="form-label fw-bold">Add Note to All Selected Items</label>
                        <?= Html::textarea('bulk_notes', '', [
                            'class' => 'form-control',
                            'rows' => 3,
                            'placeholder' => 'Add a note that will be appended to all selected action items...'
                        ]) ?>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-flex justify-content-between">
                <?= Html::a('<i class="fas fa-arrow-left"></i> Back to Meeting', 
                    ['meetings/view', 'id' => $meeting->id], 
                    ['class' => 'btn btn-outline-secondary']
                ) ?>
                
                <div class="btn-group">
                    <?= Html::button('<i class="fas fa-eye"></i> Preview', [
                        'class' => 'btn btn-info',
                        'id' => 'preview-btn',
                        'disabled' => true
                    ]) ?>
                    
                    <?= Html::submitButton('<i class="fas fa-save"></i> Apply Updates', [
                        'class' => 'btn btn-primary',
                        'id' => 'apply-updates-btn',
                        'disabled' => true
                    ]) ?>
                </div>
            </div>
            
            <?php ActiveForm::end(); ?>
        </div>
    </div>
    
    <!-- Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="previewModalLabel">
                        <i class="fas fa-eye me-2"></i> Preview Changes
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="preview-content">
                        <!-- Preview content will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="confirm-updates-btn">
                        <i class="fas fa-check"></i> Confirm Updates
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Register CSS
$this->registerCss(<<<CSS
.action-items-bulk-update {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.card {
    border: none;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    overflow: hidden;
}

.card-header {
    padding: 1.25rem 1.5rem;
}

.card-header.bg-primary {
    background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%) !important;
}

.table th {
    font-weight: 600;
    background-color: #f8f9fa;
}

.badge {
    font-weight: 500;
    padding: 0.35em 0.65em;
}

.btn-group-vertical .btn {
    text-align: left;
    margin-bottom: 0.5rem;
    border-radius: 6px !important;
}

.btn-group-vertical .btn:last-child {
    margin-bottom: 0;
}

.btn-outline-success:hover {
    background-color: #28a745;
    color: white;
}

.btn-outline-info:hover {
    background-color: #17a2b8;
    color: white;
}

.btn-outline-warning:hover {
    background-color: #ffc107;
    color: #000;
}

.btn-outline-danger:hover {
    background-color: #dc3545;
    color: white;
}

.cursor-pointer {
    cursor: pointer;
}

.select2-container .select2-selection--single {
    height: 38px;
    border: 1px solid #ced4da;
    border-radius: 6px;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
}

.datepicker {
    cursor: pointer;
}

#preview-content {
    max-height: 400px;
    overflow-y: auto;
}

.preview-item {
    padding: 1rem;
    border-bottom: 1px solid #e3e8f0;
}

.preview-item:last-child {
    border-bottom: none;
}

.preview-change {
    display: flex;
    align-items: center;
    margin-bottom: 0.5rem;
}

.preview-change .badge {
    min-width: 100px;
    text-align: center;
}

@media (max-width: 768px) {
    .btn-group-vertical {
        width: 100%;
    }
    
    .btn-group-vertical .btn {
        width: 100%;
    }
}
CSS
);

// Register JavaScript
$this->registerJs(<<<JS
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Initialize datepicker
    $('.datepicker').datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        todayHighlight: true
    });
    
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });
    
    // Select all functionality
    $('#select-all-items').change(function() {
        var isChecked = $(this).prop('checked');
        $('.item-checkbox').prop('checked', isChecked);
        updateSelectionCount();
        updateButtonStates();
    });
    
    // Update selection count
    function updateSelectionCount() {
        var selectedCount = $('.item-checkbox:checked').length;
        $('#selected-count').text(selectedCount + ' item' + (selectedCount !== 1 ? 's' : '') + ' selected');
        $('#selected-count').toggleClass('bg-primary', selectedCount > 0);
        $('#selected-count').toggleClass('bg-secondary', selectedCount === 0);
    }
    
    // Update button states based on selection
    function updateButtonStates() {
        var hasSelection = $('.item-checkbox:checked').length > 0;
        $('#preview-btn').prop('disabled', !hasSelection);
        $('#apply-updates-btn').prop('disabled', !hasSelection);
    }
    
    // Update on checkbox change
    $('.item-checkbox').change(function() {
        updateSelectionCount();
        updateButtonStates();
    });
    
    // Initialize counts
    updateSelectionCount();
    updateButtonStates();
    
    // Bulk status buttons
    $('.bulk-status-btn').click(function() {
        var status = $(this).data('status');
        $('#bulk-status-input').val(status);
        
        // Remove active class from all buttons
        $('.bulk-status-btn').removeClass('active');
        // Add active class to clicked button
        $(this).addClass('active');
    });
    
    // Preview button click
    $('#preview-btn').click(function() {
        var selectedIds = [];
        $('.item-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });
        
        if (selectedIds.length === 0) {
            showToast('warning', 'Please select at least one action item.');
            return;
        }
        
        var formData = {
            action_ids: selectedIds,
            bulk_status: $('#bulk-status-input').val(),
            assigned_to: $('#assigned-to-select').val(),
            due_date: $('#due-date-input').val(),
            bulk_notes: $('textarea[name="bulk_notes"]').val(),
            meeting_id: $('input[name="meeting_id"]').val()
        };
        
        // Show loading in preview
        $('#preview-content').html('<div class="text-center p-5"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i><p class="mt-3">Loading preview...</p></div>');
        
        // Load preview via AJAX
        $.ajax({
            url: 'preview-bulk-update',
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#preview-content').html(response.html);
                    $('#previewModal').modal('show');
                } else {
                    showToast('error', response.message || 'Failed to load preview.');
                }
            },
            error: function() {
                showToast('error', 'An error occurred while loading preview.');
            }
        });
    });
    
    // Confirm updates button
    $('#confirm-updates-btn').click(function() {
        $('#previewModal').modal('hide');
        $('#bulk-update-form').submit();
    });
    
    // Form submission
    $('#bulk-update-form').on('submit', function(e) {
        e.preventDefault();
        
        var selectedIds = $('.item-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (selectedIds.length === 0) {
            showToast('warning', 'Please select at least one action item.');
            return;
        }
        
        var submitBtn = $('#apply-updates-btn');
        var originalText = submitBtn.html();
        
        // Show loading state
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    showToast('success', response.message);
                    
                    // Redirect to meeting view after delay
                    setTimeout(function() {
                        window.location.href = '/meetings/view?id=' + $('input[name="meeting_id"]').val();
                    }, 2000);
                } else {
                    showToast('error', response.message || 'Failed to update action items.');
                    submitBtn.prop('disabled', false).html(originalText);
                }
            },
            error: function() {
                showToast('error', 'An error occurred. Please try again.');
                submitBtn.prop('disabled', false).html(originalText);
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
});
JS
);

// Register additional CSS for datepicker and select2 if needed
$this->registerCss(<<<CSS
/* Additional styles for datepicker */
.datepicker {
    z-index: 1051 !important;
}

/* Select2 customization */
.select2-container--bootstrap4 .select2-selection--single {
    height: calc(1.5em + .75rem + 2px) !important;
}

.select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
    line-height: calc(1.5em + .75rem) !important;
}
CSS
);
?>