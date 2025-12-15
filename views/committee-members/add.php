<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\CommitteeMembers */
/* @var $committees array */
/* @var $users array */
/* @var $roles array */
/* @var $next string */
/* @var $committee_id int */

$this->title = 'Add Committee Member';
$this->params['breadcrumbs'][] = ['label' => 'Committee Members', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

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

    label {
        font-weight: 700;
        color: #4b4a4aff;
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
        justify-content: flex-start;
        gap: 8px;
    }

    .form-group.d-flex .btn {
        width: 140px;
        text-align: center;
    }

    ::placeholder {
        color: #6c757d !important;
        opacity: 1 !important;
    }

    /* Style for Select2 */
    .select2-container--krajee .select2-selection--multiple {
        min-height: 32px;
    }

    .select2-container--krajee .select2-selection--multiple .select2-selection__choice {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
        margin-top: 4px;
    }

    /* Added styling for user multi-select CSS */
    .multi-select-help {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 5px;
    }

    select[multiple] {
        min-height: 150px;
    }

    select[multiple] option {
        padding: 5px 10px;
    }

    select[multiple] option:checked {
        background-color: #007bff;
        color: white;
    }
</style>

<div class="committee-member-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-plus"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>
            <hr class="double-line">

            <?= $this->render('_form', [
                'model' => $model,
                'committees' => $committees,
                'users' => $users,
                'board_id' => $board_id,
                'committee_id' => $committee_id,
            ]) ?>


        </div>
    </div>
</div>