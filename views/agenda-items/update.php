<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaItems */
/* @var $meetings app\models\Meetings[] */
/* @var $users app\models\Users[] */

$this->title = 'Update Agenda Item: ' . Html::encode($model->title);
?>

<div class="agenda-items-wrapper">
    <div class="agenda-items-form-container">
        <!-- Form Header -->
        <div class="form-header">
            <div class="header-icon">
                <i class="fas fa-list-alt"></i>
            </div>
            <div class="header-title">
                <h2>Update Agenda Item</h2>
                <p class="text-muted">Edit existing agenda item details</p>
            </div>
        </div>

        <?php $form = ActiveForm::begin([
            'options' => ['class' => 'agenda-items-form'],
            'fieldConfig' => [
                'template' => "{label}\n<div class=\"input-group\">{input}\n{hint}</div>\n{error}",
                'labelOptions' => ['class' => 'control-label'],
                'inputOptions' => ['class' => 'form-control'],
                'errorOptions' => ['class' => 'invalid-feedback']
            ]
        ]); ?>

        <div class="form-body">
            <!-- Meeting Information -->
            <div class="form-section">
                <div class="section-label">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Meeting Information</span>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <?= $form->field($model, 'meeting_id', [
                            'template' => "{label}\n<div class=\"input-group input-group-blue\">
                                <div class=\"input-group-prepend\">
                                    <span class=\"input-group-text\"><i class=\"fas fa-calendar-alt\"></i></span>
                                </div>
                                {input}
                            </div>\n{hint}\n{error}"
                        ])->dropDownList(
                            ArrayHelper::map($meetings, 'id', 'title'),
                            [
                                'prompt' => 'Select Meeting',
                                'class' => 'form-control select2-blue',
                                'disabled' => true // Usually meetings shouldn't be changed
                            ]
                        )->label('<i class="fas fa-calendar-alt mr-1"></i> Meeting') ?>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">
                                <i class="fas fa-clock mr-1"></i> Current Meeting Info
                            </label>
                            <div class="input-group input-group-blue">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                </div>
                                <input type="text" class="form-control" 
                                    value="<?= $model->meeting ? Html::encode($model->meeting->title) : 'Meeting not found' ?>" 
                                    readonly>
                            </div>
                            <small class="form-text text-muted">
                                Meeting date: 
                                <?= $model->meeting && $model->meeting->start_time ? 
                                    Yii::$app->formatter->asDate($model->meeting->start_time) : 'Date not set' ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <!-- Title -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fas fa-heading"></i>
                            <span>Basic Information</span>
                        </div>
                        
                        <?= $form->field($model, 'title', [
                            'template' => "{label}\n<div class=\"input-group input-group-blue\">
                                <div class=\"input-group-prepend\">
                                    <span class=\"input-group-text\"><i class=\"fas fa-heading\"></i></span>
                                </div>
                                {input}
                            </div>\n{hint}\n{error}"
                        ])->textInput([
                            'maxlength' => true,
                            'placeholder' => 'Enter agenda item title...'
                        ])->label('<i class="fas fa-heading mr-1"></i> Title') ?>
                    </div>

                    <!-- Priority -->
                    <div class="form-section">
                        <?= $form->field($model, 'priority', [
                            'template' => "{label}\n<div class=\"input-group input-group-blue\">
                                <div class=\"input-group-prepend\">
                                    <span class=\"input-group-text\"><i class=\"fas fa-flag\"></i></span>
                                </div>
                                {input}
                            </div>\n{hint}\n{error}"
                        ])->dropDownList([
                            1 => 'Low Priority',
                            2 => 'Medium Priority',
                            3 => 'High Priority',
                        ], [
                            'class' => 'form-control select2-blue'
                        ])->label('<i class="fas fa-flag mr-1"></i> Priority') ?>
                    </div>
                    
                    <!-- Assigned Users -->
                    <div class="form-section">
                        <div class="form-group">
                            <label class="control-label">
                                <i class="fas fa-users mr-1"></i> Presenter / Owner (Optional)
                            </label>
                            <div class="input-group input-group-blue">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <select class="form-control select2-blue" name="presenter_id" id="presenter_id">
                                    <option value="">Select Presenter</option>
                                    <?php foreach ($users as $user): ?>
                                        <option value="<?= $user->id ?>" <?= isset($model->presenter_id) && $model->presenter_id == $user->id ? 'selected' : '' ?>>
                                            <?= Html::encode($user->username) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <small class="form-text text-muted">Optional: Person responsible for presenting this agenda item</small>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <!-- Status -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fas fa-chart-line"></i>
                            <span>Status & Tracking</span>
                        </div>
                        
                        <?= $form->field($model, 'status', [
                            'template' => "{label}\n<div class=\"input-group input-group-blue\">
                                <div class=\"input-group-prepend\">
                                    <span class=\"input-group-text\"><i class=\"fas fa-chart-line\"></i></span>
                                </div>
                                {input}
                            </div>\n{hint}\n{error}"
                        ])->dropDownList([
                            'pending' => 'Pending',
                            'in_progress' => 'In Progress',
                            'completed' => 'Completed',
                            'deferred' => 'Deferred',
                            'cancelled' => 'Cancelled'
                        ], ['class' => 'form-control select2-blue'])->label('<i class="fas fa-chart-line mr-1"></i> Status') ?>
                    </div>

                    <!-- Time Allocation -->
                    <div class="form-section">
                        <div class="form-group">
                            <label class="control-label">
                                <i class="fas fa-hourglass-half mr-1"></i> Estimated Duration (Optional)
                            </label>
                            <div class="input-group input-group-blue">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                </div>
                                <input type="number" class="form-control" 
                                    name="estimated_duration" 
                                    id="estimated_duration"
                                    value="<?= isset($model->estimated_duration) ? $model->estimated_duration : '' ?>"
                                    placeholder="Minutes" 
                                    min="1" 
                                    max="240">
                                <div class="input-group-append">
                                    <span class="input-group-text">minutes</span>
                                </div>
                            </div>
                            <small class="form-text text-muted">Optional: Estimated time needed for this agenda item</small>
                        </div>
                    </div>
                    
                    <!-- Updated By -->
                    <div class="form-section">
                        <?= $form->field($model, 'updated_by')->hiddenInput(['value' => Yii::$app->user->id])->label(false) ?>
                        
                        <div class="form-group">
                            <label class="control-label">
                                <i class="fas fa-user-edit mr-1"></i> Updated By (Auto)
                            </label>
                            <div class="input-group input-group-blue">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                </div>
                                <input type="text" class="form-control" 
                                    value="<?= Yii::$app->user->identity->username ?>" 
                                    readonly>
                            </div>
                            <small class="form-text text-muted">This will be automatically set to your user account</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Full Width Description -->
            <div class="row">
                <div class="col-12">
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fas fa-align-left"></i>
                            <span>Detailed Description</span>
                        </div>
                        
                        <?= $form->field($model, 'description', [
                            'template' => "{label}\n{input}\n{hint}\n{error}"
                        ])->textarea([
                            'rows' => 6,
                            'placeholder' => 'Enter detailed description of the agenda item. Include any background information, objectives, and expected outcomes...',
                            'class' => 'form-control description-textarea'
                        ])->label('<i class="fas fa-align-left mr-1"></i> Description') ?>
                        
                        <div class="description-tips">
                            <small class="text-muted">
                                <i class="fas fa-lightbulb"></i> 
                                <strong>Tips:</strong> Be specific about what needs to be discussed, any decisions required, and expected outcomes.
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Discussion Points (Optional) -->
            <div class="row">
                <div class="col-12">
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fas fa-comments"></i>
                            <span>Discussion Points (Optional)</span>
                        </div>
                        
                        <div class="card border-light">
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="control-label">
                                        <i class="fas fa-list-ol mr-1"></i> Key Points to Discuss
                                    </label>
                                    <textarea class="form-control" 
                                        name="discussion_points" 
                                        id="discussion_points"
                                        rows="3" 
                                        placeholder="List key points or questions to be discussed during this agenda item..."><?= isset($model->discussion_points) ? $model->discussion_points : '' ?></textarea>
                                    <small class="form-text text-muted">One point per line or separated by bullets</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Footer -->
        <div class="form-footer">
            <div class="action-buttons">
                <?= Html::a(
                    '<i class="fas fa-times"></i> Cancel',
                    ['view', 'id' => $model->id],
                    ['class' => 'btn btn-outline-secondary btn-cancel']
                ) ?>
                
                <?= Html::submitButton(
                    '<i class="fas fa-save"></i> Update Agenda Item',
                    ['class' => 'btn btn-primary btn-submit']
                ) ?>
            </div>
            
            <div class="form-info">
                <p class="mb-0">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i>
                        Created: <?= $model->created_at ? date('F j, Y, g:i a', strtotime($model->created_at)) : 'N/A' ?>
                        <?php if ($model->updated_at && $model->updated_at != $model->created_at): ?>
                            | Last updated: <?= date('F j, Y, g:i a', strtotime($model->updated_at)) ?>
                        <?php endif; ?>
                    </small>
                </p>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php
// CSS Styles
$css = <<<CSS
.agenda-items-wrapper {
    background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
    min-height: 100vh;
    padding: 20px;
}

.agenda-items-form-container {
    max-width: 1200px;
    margin: 0 auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 82, 204, 0.1);
    overflow: hidden;
    border: 1px solid #e1e8f0;
}

.form-header {
    background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
    color: white;
    padding: 25px 30px;
    display: flex;
    align-items: center;
    gap: 20px;
}

.header-icon {
    background: rgba(255, 255, 255, 0.15);
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    backdrop-filter: blur(10px);
}

.header-title h2 {
    margin: 0;
    font-weight: 600;
    font-size: 1.8rem;
}

.header-title p {
    margin: 5px 0 0 0;
    opacity: 0.9;
    font-size: 0.95rem;
}

.form-body {
    padding: 30px;
}

.form-section {
    margin-bottom: 25px;
}

.section-label {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
    padding-bottom: 8px;
    border-bottom: 2px solid #e3f2fd;
    color: #1565c0;
    font-weight: 600;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.section-label i {
    font-size: 1rem;
}

.input-group-blue {
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid #e1e8f0;
    transition: all 0.3s ease;
}

.input-group-blue:focus-within {
    border-color: #1e88e5;
    box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.1);
}

.input-group-blue .input-group-text {
    background: #e3f2fd;
    border: none;
    color: #1565c0;
    font-size: 1rem;
    padding: 0 15px;
}

.input-group-blue .form-control {
    border: none;
    border-left: 1px solid #e1e8f0;
    padding: 12px 15px;
    height: auto;
}

.input-group-blue .form-control:focus {
    box-shadow: none;
}

.input-group-blue .form-control[readonly] {
    background-color: #f8f9fa;
    cursor: not-allowed;
}

.select2-blue {
    border: none !important;
}

.select2-blue:focus {
    box-shadow: none !important;
}

.description-textarea {
    border: 1px solid #e1e8f0;
    border-radius: 8px;
    padding: 15px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    resize: vertical;
    min-height: 150px;
}

.description-textarea:focus {
    border-color: #1e88e5;
    box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.1);
}

.description-tips {
    margin-top: 10px;
    padding: 10px 15px;
    background-color: #f8f9fa;
    border-radius: 6px;
    border-left: 3px solid #1e88e5;
}

.card.border-light {
    border: 1px solid #e1e8f0 !important;
    border-radius: 8px;
}

.form-footer {
    background: #f8fafc;
    padding: 20px 30px;
    border-top: 1px solid #e1e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.action-buttons {
    display: flex;
    gap: 15px;
}

.btn-cancel {
    padding: 10px 25px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 1px solid #cbd5e0;
}

.btn-cancel:hover {
    background: #e2e8f0;
    border-color: #a0aec0;
}

.btn-submit {
    background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
    border: none;
    padding: 10px 30px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(30, 136, 229, 0.3);
}

.btn-submit:active {
    transform: translateY(0);
}

.form-info {
    text-align: right;
}

.invalid-feedback {
    color: #e53935;
    font-size: 0.875rem;
    margin-top: 5px;
}

.control-label {
    color: #2d3748;
    font-weight: 500;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
}

.control-label i {
    margin-right: 8px;
    color: #1e88e5;
}

.form-text.text-muted {
    margin-top: 5px;
    font-size: 0.85rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .agenda-items-form-container {
        margin: 10px;
        border-radius: 8px;
    }
    
    .form-header {
        padding: 20px;
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .header-icon {
        width: 50px;
        height: 50px;
        font-size: 24px;
    }
    
    .form-body {
        padding: 20px;
    }
    
    .form-footer {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .action-buttons {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-cancel, .btn-submit {
        width: 100%;
    }
    
    .form-info {
        text-align: center;
    }
}
CSS;

$this->registerCss($css);

// JavaScript for enhanced form functionality
$js = <<<JS
$(document).ready(function() {
    // Initialize Select2 if available
    if ($.fn.select2) {
        $('.select2-blue').select2({
            theme: 'bootstrap4',
            minimumResultsForSearch: 10
        });
    }
    
    // Add character counter for description
    const descriptionTextarea = $('#agendaitems-description');
    if (descriptionTextarea.length) {
        const maxLength = 2000;
        const counter = $('<small class="form-text text-muted float-right"></small>');
        descriptionTextarea.after(counter);
        
        function updateCounter() {
            const length = descriptionTextarea.val().length;
            counter.text(length + '/' + maxLength + ' characters');
            if (length > maxLength * 0.9) {
                counter.addClass('text-warning');
            } else {
                counter.removeClass('text-warning');
            }
        }
        
        descriptionTextarea.on('input', updateCounter);
        updateCounter();
    }
    
    // The updated_by field is already pre-filled with current user ID via PHP
    // No need for JavaScript to set it
});
JS;

$this->registerJs($js);
?>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Add Select2 for better dropdowns -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>