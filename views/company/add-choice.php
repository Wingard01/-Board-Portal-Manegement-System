<?php
use yii\helpers\Html;

$this->title = 'Add Company or Group';
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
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
        font-size: 1.1rem;
        color: rgb(10, 12, 14);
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

    .btn {
        height: 36px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .btn i {
        margin-right: 5px;
    }

    .button-row {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 10px;
        margin-top: 25px;
    }

    .text-center-info {
        text-align: center;
        font-size: 0.95rem;
        color: #6c757d;
        margin-top: 10px;
    }
</style>

<div class="company-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <!-- Title aligned to the left -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-building"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <hr class="double-line">

            <!-- Centered text -->
            <p class="text-center-info">
                Please choose whether to register a single company or create a new group.
            </p>

            <!-- Buttons on the left, close together -->
            <div class="button-row">
                <?= Html::a('<i class="fa fa-plus"></i> Add Single Company', ['company/add'], [
                    'class' => 'btn btn-outline-primary'
                ]) ?>

                <?= Html::a('<i class="fa fa-layer-group"></i> Add Group', ['group/add-group'], [
                    'class' => 'btn btn-outline-primary'
                ]) ?>

                <?= Html::a('<i class="fa fa-times"></i> Cancel', ['company/index'], [
                    'class' => 'btn btn-outline-secondary'
                ]) ?>
            </div>
        </div>
    </div>
</div>
