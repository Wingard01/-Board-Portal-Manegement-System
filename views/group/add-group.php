<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add Group';
$this->params['breadcrumbs'][] = ['label' => 'Groups', 'url' => ['index']];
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

    .form-control {
        height: 34px !important;
        font-size: 0.9rem;
        padding: 5px 10px;
    }

    label {
        font-weight: 700;
        color: #4b4a4a;
    }

    .btn {
        height: 36px;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .form-group.d-flex {
        justify-content: flex-start;
        /* Align buttons to the left */
        gap: 8px;
    }
</style>

<div class="group-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <!-- Header -->
            <h4 class="form-header">
                <span class="icon-circle">
                    <i class="fa fa-layer-group"></i>
                </span>
                <?= Html::encode($this->title) ?>
            </h4>

            <hr class="double-line">

            <!-- Form -->
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'name')->textInput([
                'maxlength' => true,
                'placeholder' => 'Enter group name'
            ]) ?>

            <div class="form-group d-flex">
                <?= Html::submitButton('<i class="fa fa-save"></i> Save Group', [
                    'class' => 'btn btn-outline-primary'
                ]) ?>

                <?= Html::a('<i class="fa fa-times"></i> Cancel', ['group/all-groups'], [
                    'class' => 'btn btn-outline-secondary'
                ]) ?>

            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>