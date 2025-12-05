<?php
use yii\helpers\Html;

$this->title = $model->isNewRecord ? 'Add Resolution' : 'Update Resolution';
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];

// Handle case where $meeting might not be set
if (isset($meeting) && $meeting) {
    $this->params['breadcrumbs'][] = ['label' => 'Meeting ' . $meeting->id, 'url' => ['meetings/view', 'id' => $meeting->id]];
} else {
    $this->params['breadcrumbs'][] = ['label' => 'Resolutions', 'url' => ['resolutions/index']];
}
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="resolution-create">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa <?= $model->isNewRecord ? 'fa-plus' : 'fa-edit' ?>"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <?= $this->render('_form', [
                    'model' => $model,
                    'agendaItems' => $agendaItems,
                    'users' => $users ?? [],
                ]) ?>

                <!-- Form Actions -->
                <div class="form-actions">
                    <?php if (isset($meeting) && $meeting): ?>
                        <?= Html::a(
                            '<i class="fa fa-times"></i> Cancel', 
                            ['meetings/view', 'id' => $meeting->id], 
                            ['class' => 'btn btn-cancel']
                        ) ?>
                    <?php else: ?>
                        <?= Html::a(
                            '<i class="fa fa-times"></i> Cancel', 
                            ['resolutions/index'], 
                            ['class' => 'btn btn-cancel']
                        ) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// JavaScript to show/hide approved_by field based on status
$this->registerJs(<<<JS
$(document).ready(function() {
    function toggleApprovedByField() {
        var status = $('#resolution-status').val();
        var approvedByContainer = $('#approved-by-container');
        var approvedByField = $('#resolution-approved_by');
        
        if (status === 'approved') {
            approvedByContainer.slideDown();
            if (approvedByField.length) {
                approvedByField.prop('required', true);
            }
        } else {
            approvedByContainer.slideUp();
            if (approvedByField.length) {
                approvedByField.prop('required', false);
            }
        }
    }
    
    // Initial toggle
    toggleApprovedByField();
    
    // Toggle on status change
    $('#resolution-status').on('change', function() {
        toggleApprovedByField();
    });
    
    // Show message if no users available for approval
    if ($('#approved-by-container').length && $('#resolution-approved_by option').length <= 1) {
        $('#approved-by-container').append(
            '<div class="alert alert-warning mt-2" style="font-size: 12px;">' +
            '<i class="fa fa-exclamation-triangle"></i> ' +
            'No company members available for approval. Please add users to this company first.' +
            '</div>'
        );
    }
});
JS);
?>