<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Roles */

$this->title = 'Add Role';
?>

<div class="container-fluid py-5 align-items-center min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h3 class="fw-bold text-primary mb-2"><?= Html::encode($this->title) ?></h3>
                        <p class="text-muted mb-0">Fill in the details below to create a new user role</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'fieldConfig' => [
                            'labelOptions' => ['class' => 'form-label fw-bold text-dark mb-2'],
                        ]
                    ]); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'name')->textInput([
                            'maxlength' => true,
                            'placeholder' => 'e.g., System Administrator, Secretary, Board Member',
                            'class' => 'form-control form-control-lg',
                        ])->label('Role Name') ?>
                        <div class="form-text">
                            Choose a descriptive name that clearly identifies the role's purpose
                        </div>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'description')->textarea([
                            'rows' => 4,
                            'placeholder' => 'Describe the key responsibilities, permissions, and access levels for this role...',
                            'class' => 'form-control',
                        ])->label('Role Description') ?>
                        <div class="form-text">
                            Provide detailed information about capabilities, restrictions, and typical use cases
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                           <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary btn-lg me-2']) ?>
                        <?= Html::submitButton('Create Role', [
                            'class' => 'btn btn-primary btn-lg px-4'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

