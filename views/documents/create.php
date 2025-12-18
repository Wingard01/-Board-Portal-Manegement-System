<?php
use yii\helpers\Html;
/* @var $this yii\web\View */
/* @var $model app\models\Documents */
/* @var $companyList array */
/* @var $boardList array */
/* @var $committeeList array */
/* @var $usersList array */
/* @var $assignedUsers array */
$this->title = 'Upload Document';
$this->params['breadcrumbs'][] = ['label' => 'Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<style>
/* Professional Color Palette */
:root {
    --primary-color: #2563eb;
    --primary-dark: #1e40af;
    --primary-light: #3b82f6;
    --text-primary: #1f2937;
    --text-secondary: #6b7280;
    --border-color: #e5e7eb;
    --bg-light: #f9fafb;
    --success-color: #10b981;
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

/* Page Container */
.documents-create {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

/* Card Styling */
.card {
    border-radius: 12px;
    border: 1px solid var(--border-color);
    background: #ffffff;
    box-shadow: var(--shadow-md);
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.card-body {
    padding: 2rem !important;
}

/* Header Section */
.form-header {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0 0 1.5rem 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.icon-circle {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
    border: none;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
}

.icon-circle i { 
    font-size: 18px; 
    color: #ffffff;
}

/* Decorative Line */
.double-line {
    border: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--primary-color) 0%, var(--primary-light) 50%, transparent 100%);
    margin: 0 0 2rem 0;
    position: relative;
    border-radius: 2px;
}

.double-line::after {
    display: none;
}

/* Form Labels */
label {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    letter-spacing: 0.01em;
}

/* Form Controls */
.form-control:not(textarea),
.form-select { 
    height: 42px !important; 
    padding: 0.625rem 1rem !important; 
    font-size: 0.9375rem;
    border: 1.5px solid var(--border-color);
    border-radius: 8px;
    transition: all 0.2s ease;
    background-color: #ffffff;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    outline: none;
}

.form-control:hover,
.form-select:hover {
    border-color: var(--primary-light);
}

textarea.form-control { 
    min-height: 120px !important;
    padding: 0.75rem 1rem !important;
    resize: vertical;
}

/* Form Groups */
.form-group {
    margin-bottom: 1.5rem;
}

.form-group.d-flex { 
    gap: 12px; 
    justify-content: flex-start;
    margin-top: 2rem;
}

/* Buttons */
.btn {
    padding: 0.625rem 1.5rem;
    font-weight: 600;
    font-size: 0.9375rem;
    border-radius: 8px;
    transition: all 0.2s ease;
    border: none;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
    color: #ffffff;
    box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2);
}

.btn-primary:hover {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
    box-shadow: 0 6px 12px rgba(37, 99, 235, 0.3);
    transform: translateY(-1px);
}

.btn-secondary {
    background-color: var(--bg-light);
    color: var(--text-secondary);
    border: 1.5px solid var(--border-color);
}

.btn-secondary:hover {
    background-color: #f3f4f6;
    border-color: var(--text-secondary);
    color: var(--text-primary);
}

.form-group.d-flex .btn { 
    min-width: 140px; 
    text-align: center; 
}

/* Placeholders */
::placeholder { 
    color: var(--text-secondary) !important; 
    opacity: 0.7 !important; 
}

::-webkit-input-placeholder { 
    color: var(--text-secondary) !important; 
}

:-ms-input-placeholder { 
    color: var(--text-secondary) !important; 
}

::-ms-input-placeholder { 
    color: var(--text-secondary) !important; 
}

/* Help Text */
.help-block {
    font-size: 0.8125rem;
    color: var(--text-secondary);
    margin-top: 0.375rem;
}

/* Error States */
.has-error .form-control,
.has-error .form-select {
    border-color: #ef4444;
}

.has-error label {
    color: #ef4444;
}

/* Success States */
.has-success .form-control,
.has-success .form-select {
    border-color: var(--success-color);
}

/* File Input Styling */
input[type="file"] {
    padding: 0.5rem !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    .form-header {
        font-size: 1.25rem;
    }
    
    .form-group.d-flex {
        flex-direction: column;
    }
    
    .form-group.d-flex .btn {
        width: 100%;
    }
}

/* Loading State */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Select Dropdown Enhancement */
.form-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 16px 12px;
}
</style>

<div class="documents-create">
    <div class="letter">
        <div class="card">
            <div class="card-body">
                <!-- Title with icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-cloud-upload"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>
                
                <!-- Decorative line -->
                <hr class="double-line">
                
                <!-- Render the form -->
                <?= $this->render('_form', [
                    'model' => $model,
                    'companyList' => $companyList,
                    'boardList' => $boardList,
                    'committeeList' => $committeeList,
                    'usersList' => $usersList,
                    'assignedUsers' => $assignedUsers,
                    'meetingList' => $meetingList, 
                ]) ?>
            </div>
        </div>
    </div>
</div>