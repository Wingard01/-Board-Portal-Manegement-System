<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Committee */
/* @var $companyName string */
/* @var $departments array */

$this->title = 'Update ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Committees', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Inline CSS for double line and form header (same as add.php) -->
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
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.form-header i {
    color: rgb(10, 12, 14);
    font-size: 1.1rem;
}

/* Make all form labels bold */
    label {
        font-weight: 700;
        /* or 600 if you want slightly lighter bold */
        color: #4b4a4aff;
        /* ensure good contrast */
    }

/* Circle behind the pencil icon */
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
    color: #000; 
    font-size: 10px;
}
</style>

<div class="committee-update">

    <div class="letter">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <!-- Header with pencil icon -->
                <h4 class="form-header">
                    <span class="icon-circle">
                        <i class="fas fa-pen-to-square"></i>
                    </span>
                    <?= Html::encode($this->title) ?>
                </h4>

                <!-- Decorative double line -->
                <hr class="double-line">

                <!-- Render the shared form -->
                <?= $this->render('_form', [
                    'model' => $model,
                    'companyName' => $companyName,
                    'departments' => $departments,
                ]) ?>

            </div>
        </div>
    </div>

</div>
