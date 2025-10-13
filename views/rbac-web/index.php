<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\rbac\Role[] $roles */
/** @var yii\rbac\Permission[] $permissions */

$this->title = 'Roles & Permissions';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-4"><?= Html::encode($this->title) ?></h3>

                    <div class="mb-4 d-flex justify-content-between">
                        <h5 class="fw-bold text-dark">Roles</h5>
                    </div>

                    <table class="table table-bordered table-striped mb-5">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Permissions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roles as $role): ?>
                                <tr>
                                    <td><?= Html::encode($role->name) ?></td>
                                    <td><?= Html::encode($role->description) ?></td>
                                    <td>
                                        <?= Html::a('Assign Permissions', ['assign-permissions', 'role' => $role->name], ['class' => 'btn btn-sm btn-primary']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark">Permissions</h5>
                        <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Add Permission', ['create-permission'], ['class' => 'btn btn-success', 'encode' => false]) ?>
                    </div>

                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($permissions as $perm): ?>
                                <tr>
                                    <td><?= Html::encode($perm->name) ?></td>
                                    <td><?= Html::encode($perm->description) ?></td>
                                    <td>
                                        <?= Html::a('<i class="bi bi-pencil-square"></i>', ['update-permission', 'name' => $perm->name], ['title' => 'Edit', 'class' => 'btn btn-sm btn-outline-primary']) ?>
                                        <?= Html::a('<i class="bi bi-trash"></i>', ['delete-permission', 'name' => $perm->name], [
                                            'title' => 'Delete',
                                            'class' => 'btn btn-sm btn-outline-danger',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this permission?',
                                                'method' => 'post',
                                            ]
                                        ]) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
