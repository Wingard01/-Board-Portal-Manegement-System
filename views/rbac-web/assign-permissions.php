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
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-3"><?= Html::encode($this->title) ?></h3>
                    <p class="text-muted mb-4">Select the permissions that should belong to this role.</p>

                    <?php $form = ActiveForm::begin(); ?>

                    <div class="row">
                        <?php foreach ($allPermissions as $perm): ?>
                            <div class="col-md-6 mb-2">
                                <label class="form-check-label">
                                    <input type="checkbox" name="permissions[]" value="<?= $perm->name ?>" 
                                           <?= in_array($perm->name, $assigned) ? 'checked' : '' ?>>
                                    <?= Html::encode($perm->description) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3 mt-4">
                        <?= Html::a('Cancel', Yii::$app->request->referrer ?: ['index'], ['class' => 'btn btn-secondary me-2']) ?>
                        <?= Html::submitButton('Save Changes', ['class' => 'btn btn-primary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
