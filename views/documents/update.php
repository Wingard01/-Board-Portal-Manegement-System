<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Documents */
/* @var $companyList array */
/* @var $boardList array */
/* @var $committeeList array */
/* @var $usersList array */
/* @var $assignedUsers array */

$this->title = 'Update Document: ' . $model->file_name;
$this->params['breadcrumbs'][] = ['label' => 'Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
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

/* Make all form labels bold */
label {
    font-weight: 700;
    color: #4b4a4aff;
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
</style>

<div class="documents-update">
    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <!-- Title with edit icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fa fa-edit"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Render the form -->
                <?= $this->render('_form', [
                    'model' => $model,
                    'companyList' => $companyList,
                    'boardList' => $boardList,
                    'committeeList' => $committeeList,
                    'usersList' => $usersList,
                    'assignedUsers' => $assignedUsers,
                ]) ?>
            </div>
        </div>
    </div>
</div>