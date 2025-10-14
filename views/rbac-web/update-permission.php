<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\rbac\Permission $permission */

$this->title = 'Update Permission: ' . $permission->name;
$this->params['breadcrumbs'][] = ['label' => 'Roles & Permissions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-3"><?= Html::encode($this->title) ?></h3>

                    <?php $form = ActiveForm::begin(); ?>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Permission Name</label>
                        <input type="text" name="name" value="<?= Html::encode($permission->name) ?>" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <input type="text" name="description" value="<?= Html::encode($permission->description) ?>" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3 mt-4">
                        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary me-2']) ?>
                        <?= Html::submitButton('Update Permission', ['class' => 'btn btn-primary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
