<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var yii\rbac\Role $role */
/** @var yii\rbac\Permission[] $allPermissions */
/** @var string[] $assigned */

$this->title = 'Assign Permissions to ' . $role->name;
$this->params['breadcrumbs'][] = ['label' => 'Roles & Permissions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <!-- Title with icon -->
                    <h4 class="form-header">
                        <span class="icon-circle">
                            <i class="fas fa-key"></i>
                        </span>
                        <?= Html::encode($this->title) ?>
                    </h4>

                    <!-- Decorative double line -->
                    <hr class="double-line">

                    <p class="text-muted mb-4">Select the permissions that should belong to this role.</p>

                    <?php $form = ActiveForm::begin(); ?>

                    <div class="row">
                        <?php foreach ($allPermissions as $perm): ?>
                            <div class="col-md-3 mb-2">
                                <label class="form-check-label">
                                    <input type="checkbox" name="permissions[]" value="<?= $perm->name ?>"
                                        <?= in_array($perm->name, $assigned) ? 'checked' : '' ?>>
                                    <?= Html::encode($perm->description ?: $perm->name) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-group d-flex mt-4 border-top pt-3" style="gap: 8px;">
                        <?= Html::submitButton( 'Save Changes', [
                            'class' => 'btn btn-outline-primary',
                            'style' => 'width:140px;'
                        ]) ?>


                        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['index'], [
                            'class' => 'btn btn-outline-secondary',
                            'style' => 'width:140px;'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add this CSS block to match the double-line and title style -->
<style>
    .form-header {
        font-size: 0.9rem;
        font-weight: 600;
        color: rgb(10, 12, 14);
        margin: 0 0 10px 0;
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
        width: 20px;
        height: 20px;
    }

    .icon-circle i {
        color: #000;
        font-size: 12px;
    }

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

    .form-control:not(textarea),
    .form-select {
        height: 32px !important;
        padding: 4px 8px !important;
        font-size: 0.9rem;
    }

    textarea.form-control {
        min-height: 100px !important;
    }
</style>