<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Create Permission';
$this->params['breadcrumbs'][] = ['label' => 'Roles & Permissions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-3"><?= Html::encode($this->title) ?></h3>
                    <p class="text-muted mb-4">Define a new permission that can be assigned to roles.</p>

                    <?php $form = ActiveForm::begin(); ?>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Permission Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g., manage.posts" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <input type="text" name="description" class="form-control" placeholder="e.g., Manage all blog posts" required>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3 mt-4">
                        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary me-2']) ?>
                        <?= Html::submitButton('Create Permission', ['class' => 'btn btn-success']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
