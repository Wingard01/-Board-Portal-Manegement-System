<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\ExecutiveManagement */
/* @var $companyList array */
/* @var $usersList array */
/* @var $executivesList array */
/* @var $boardsList array */
/* @var $departmentsList array */

$this->title = 'Appoint Executive';
$this->params['breadcrumbs'][] = ['label' => 'Executive Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
/* Main title styling */
.main-page-title {
    font-size: 2rem;
    font-weight: 300;
    color: #bbb;
    margin: 0 0 30px 0;
    padding: 0;
}

/* Form fields styling */
label {
    font-weight: 600;
    color: #5f6368;
    font-size: 0.9rem;
}

.form-control {
    height: 42px;
    padding: 8px 12px;
    font-size: 0.95rem;
    border: 1px solid #ddd;
    border-radius: 4px;
}

textarea.form-control {
    height: auto !important;
    min-height: 120px;
}

.form-control:focus {
    border-color: #1a73e8;
    outline: none;
    box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.1);
}

/* Placeholder styling */
::placeholder {
    color: #999 !important;
    opacity: 1;
}

/* Hint text */
.hint-block {
    font-size: 0.85rem;
    color: #80868b;
    margin-top: 5px;
    font-style: italic;
}

/* Button styling */
.btn {
    padding: 10px 24px;
    font-size: 0.95rem;
    font-weight: 500;
    border-radius: 4px;
}

.btn-success {
    background-color: #28a745;
    color: white;
    border: none;
}

.btn-success:hover {
    background-color: #218838;
}

.btn-primary {
    background-color: #1a73e8;
    color: white;
    border: none;
}

.btn-primary:hover {
    background-color: #1557b0;
}

.btn-default, .btn-secondary {
    background-color: #f1f3f4;
    color: #5f6368;
    border: 1px solid #dadce0;
}

.btn-default:hover, .btn-secondary:hover {
    background-color: #e8eaed;
}

/* Help text */
.help-block {
    color: #dc3545;
    font-size: 0.85rem;
    margin-top: 5px;
}

/* Static field */
.form-control-static {
    padding: 10px 0;
    font-size: 0.95rem;
    color: #202124;
}

/* Section styling */
.executive-form-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.section-title {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #3498db;
    font-size: 1rem;
}

.current-user-info {
    background: #e3f2fd;
    padding: 15px;
    border-radius: 6px;
    border-left: 4px solid #2196f3;
}

/* Row spacing */
.mb-2 {
    margin-bottom: 0.5rem;
}

.mb-3 {
    margin-bottom: 1rem;
}

.mb-4 {
    margin-bottom: 1.5rem;
}

.mt-4 {
    margin-top: 1.5rem;
}

.text-danger {
    color: #dc3545;
}

.d-flex {
    display: flex;
}

.gap-2 {
    gap: 0.5rem;
}

.btn-lg {
    padding: 10px 24px;
    font-size: 1rem;
}
</style>

<div class="executive-management-create">
    <?= $this->render('_form', [
        'model' => $model,
        'companyList' => $companyList ?? [],
        'usersList' => $usersList ?? [],
        'executivesList' => $executivesList ?? [],
        'boardsList' => $boardsList ?? [],
        'departmentsList' => $departmentsList ?? [],
    ]) ?>
</div>