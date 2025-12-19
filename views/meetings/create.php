<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Meetings */
/* @var $committees array */
/* @var $departments array */
/* @var $users array */ // Add this line

$this->title = 'Create Meeting';
$this->params['breadcrumbs'][] = ['label' => 'Meetings', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Inline CSS for double line and compact inputs -->
<style>
.double-line {
    border: 0;
    border-top: 2px solid #1a73e8;
    height: 2px;
    margin: 8px 0 20px;
    position: relative;
}
.double-line::after {
    content: '';
    display: block;
    width: 100%;
    border-top: 2px solid #1a73e8;
    position: absolute;
    top: 3px;
    left: 0;
}

/* Make all form labels bold */
label {
    font-weight: 700;
    color: #4b4a4aff;
}

.form-header {
    font-size: 0.9rem;
    font-weight: 600;
    color: rgb(10,12,14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.form-header i { 
    font-size: 1.1rem; 
    color: rgb(10,12,14); 
}

.icon-circle {
    background-color: #fff;
    border: 2px solid #000;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 15px;
    height: 15px;
}

.icon-circle i { 
    font-size: 10px; 
    color: #000; 
}

.form-control:not(textarea),
.form-select { 
    height: 32px !important; 
    padding: 4px 8px !important; 
    font-size: 0.9rem; 
}

textarea.form-control { 
    min-height: 100px !important; 
    padding: 8px !important;
}

.form-group.d-flex { 
    gap: 8px; 
    justify-content: flex-start; 
}

.form-group.d-flex .btn { 
    width: 140px; 
    text-align: center; 
}

::placeholder { 
    color: #6c757d !important; 
    opacity: 1 !important; 
}

::-webkit-input-placeholder { 
    color: #6c757d !important; 
}

:-ms-input-placeholder { 
    color: #6c757d !important; 
}

::-ms-input-placeholder { 
    color: #6c757d !important; 
}

/* Required field asterisk */
.text-danger {
    color: #dc3545 !important;
}

/* Info alert styling */
.alert-info {
    background-color: #e8f4f8;
    border-color: #b8dce8;
    color: #2c3e50;
    font-size: 0.85rem;
    padding: 8px 12px;
}

.alert-info i {
    color: #3498db;
}

/* Section headers */
.section-header {
    font-size: 0.9rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 15px 0 10px;
    padding-bottom: 5px;
    border-bottom: 1px solid #dee2e6;
}

.section-header i {
    color: #3498db;
    margin-right: 6px;
}

/* Conditional field containers */
.committee-field,
.department-field,
.virtual-meeting-fields {
    transition: all 0.3s ease;
}

.virtual-link-field {
    transition: all 0.3s ease;
}

/* Button styling */
.btn-primary {
    background-color: #1a73e8;
    border-color: #1a73e8;
    height: 32px;
    padding: 4px 16px;
    font-size: 0.9rem;
}

.btn-primary:hover {
    background-color: #1557b0;
    border-color: #1557b0;
}

.btn-outline-secondary {
    border-color: #6c757d;
    color: #6c757d;
    height: 32px;
    padding: 4px 16px;
    font-size: 0.9rem;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    border-color: #6c757d;
    color: #fff;
}
</style>

<div class="meeting-create">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with plus icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-plus"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>
                
                <!-- Decorative double line -->
                <hr class="double-line">
                
                <!-- Render the form -->
                <?= $this->render('_form', [
                    'model' => $model,
                    'committees' => $committees,
                    'departments' => $departments,
                    'users' => $users, // Add this line
                ]) ?>
            </div>
        </div>
    </div>
</div>