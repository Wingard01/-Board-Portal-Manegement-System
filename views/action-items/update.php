<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\ActionItems */
/* @var $agendaItems app\models\AgendaItems[] */
/* @var $meetings app\models\Meetings[] */
/* @var $users app\models\Users[] */
/* @var $companies app\models\Company[] */
?>

<div class="action-items-wrapper">
    <div class="action-items-form-container">
        <!-- Form Header -->
        <div class="form-header">
            <div class="header-icon">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="header-title">
                <h2>Update Action Item</h2>
                <p class="text-muted">Edit existing action item details</p>
            </div>
        </div>

        <?php $form = ActiveForm::begin([
            'options' => ['class' => 'action-items-form'],
            'fieldConfig' => [
                'template' => "{label}\n<div class=\"input-group\">{input}\n{hint}</div>\n{error}",
                'labelOptions' => ['class' => 'control-label'],
                'inputOptions' => ['class' => 'form-control'],
                'errorOptions' => ['class' => 'invalid-feedback']
            ]
        ]); ?>

        <div class="form-body">
            <!-- Two Column Layout -->
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                    <!-- Company -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fas fa-building"></i>
                            <span>Organization Details</span>
                        </div>
                        
                        <?= $form->field($model, 'company_id', [
                            'template' => "{label}\n<div class=\"input-group input-group-blue\">
                                <div class=\"input-group-prepend\">
                                    <span class=\"input-group-text\"><i class=\"fas fa-building\"></i></span>
                                </div>
                                {input}
                            </div>\n{hint}\n{error}"
                        ])->dropDownList(
                            ArrayHelper::map($companies, 'id', 'name'),
                            [
                                'prompt' => 'Select Company',
                                'class' => 'form-control select2-blue',
                                'disabled' => true // Company should not be changed on update
                            ]
                        )->label('<i class="fas fa-building mr-1"></i> Company') ?>
                    </div>

                    <!-- Meeting -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Meeting Information</span>
                        </div>
                        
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
                                'disabled' => true // Meeting should not be changed on update
                            ]
                        )->label('<i class="fas fa-calendar-alt mr-1"></i> Meeting') ?>
                    </div>

                    <!-- Assigned User -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fas fa-user-check"></i>
                            <span>Assignment</span>
                        </div>
                        
                        <?= $form->field($model, 'assigned_to', [
                            'template' => "{label}\n<div class=\"input-group input-group-blue\">
                                <div class=\"input-group-prepend\">
                                    <span class=\"input-group-text\"><i class=\"fas fa-user\"></i></span>
                                </div>
                                {input}
                            </div>\n{hint}\n{error}"
                        ])->dropDownList(
                            ArrayHelper::map($users, 'id', 'username'),
                            [
                                'prompt' => 'Assign to User (optional)',
                                'class' => 'form-control select2-blue'
                            ]
                        )->label('<i class="fas fa-user mr-1"></i> Assigned To') ?>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <!-- Agenda Item -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fas fa-list-alt"></i>
                            <span>Agenda Details</span>
                        </div>
                        
                        <?= $form->field($model, 'agenda_item_id', [
                            'template' => "{label}\n<div class=\"input-group input-group-blue\">
                                <div class=\"input-group-prepend\">
                                    <span class=\"input-group-text\"><i class=\"fas fa-list-alt\"></i></span>
                                </div>
                                {input}
                            </div>\n{hint}\n{error}"
                        ])->dropDownList(
                            ArrayHelper::map($agendaItems, 'id', 'title'),
                            [
                                'prompt' => 'Select Agenda Item (optional)',
                                'class' => 'form-control select2-blue'
                            ]
                        )->label('<i class="fas fa-list-alt mr-1"></i> Agenda Item') ?>
                    </div>

                    <!-- Status -->
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fas fa-chart-line"></i>
                            <span>Status & Timeline</span>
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
                            'completed' => 'Completed'
                        ], ['class' => 'form-control select2-blue'])->label('<i class="fas fa-chart-line mr-1"></i> Status') ?>
                    </div>

                    <!-- Due Date -->
                    <div class="form-section">
                        <?= $form->field($model, 'due_date', [
                            'template' => "{label}\n<div class=\"input-group input-group-blue\">
                                <div class=\"input-group-prepend\">
                                    <span class=\"input-group-text\"><i class=\"fas fa-calendar-day\"></i></span>
                                </div>
                                {input}
                            </div>\n{hint}\n{error}"
                        ])->input('date', ['class' => 'form-control'])->label('<i class="fas fa-calendar-day mr-1"></i> Due Date') ?>
                    </div>
                </div>
            </div>

            <!-- Full Width Description -->
            <div class="row">
                <div class="col-12">
                    <div class="form-section">
                        <div class="section-label">
                            <i class="fas fa-align-left"></i>
                            <span>Description</span>
                        </div>
                        
                        <?= $form->field($model, 'description', [
                            'template' => "{label}\n{input}\n{hint}\n{error}"
                        ])->textarea([
                            'rows' => 4,
                            'placeholder' => 'Enter detailed description of the action item...',
                            'class' => 'form-control description-textarea'
                        ])->label('<i class="fas fa-align-left mr-1"></i> Description') ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Footer -->
        <div class="form-footer">
            <div class="action-buttons">
                <?= Html::a(
                    '<i class="fas fa-times"></i> Cancel',
                    ['index', 'meeting_id' => $model->meeting_id],
                    ['class' => 'btn btn-outline-secondary btn-cancel']
                ) ?>
                
                <?= Html::submitButton(
                    '<i class="fas fa-save"></i> Update Action Item',
                    ['class' => 'btn btn-primary btn-submit']
                ) ?>
            </div>
            
            <div class="form-info">
                <p class="mb-0">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i>
                        Last updated: <?= date('F j, Y, g:i a', strtotime($model->updated_at ?? 'now')) ?>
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
.action-items-wrapper {
    background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
    min-height: 100vh;
    padding: 20px;
}

.action-items-form-container {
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
}

.description-textarea:focus {
    border-color: #1e88e5;
    box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.1);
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

/* Disabled fields styling */
.form-control:disabled {
    background-color: #f8f9fa;
    opacity: 0.7;
}

/* Responsive Design */
@media (max-width: 768px) {
    .action-items-form-container {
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
}
CSS;

$this->registerCss($css);
?>

<!-- Add Font Awesome if not already added -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">