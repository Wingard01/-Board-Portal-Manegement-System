<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'All Departments';
$departments = $dataProvider->getModels();
?>

<div class="container-fluid py-5">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h3 class="fw-bold text-primary mb-4"><i class="fas fa-building"></i> <?= Html::encode($this->title) ?></h3>

            <div class="mb-4 d-flex flex-wrap gap-2">
                <?= Html::a('<i class="fas fa-plus-circle"></i> Add New Department', ['add-department'], [
                    'class' => 'btn btn-primary',
                    'encode' => false
                ]) ?>

                <?= Html::a('<i class="fas fa-user-plus"></i> Add Department Member', ['department-members/add-member'], [
                    'class' => 'btn btn-success',
                    'encode' => false
                ]) ?>
            </div>

            <div class="table-responsive">
                <table class="table table-hover" style="table-layout: fixed;">
                    <thead style="background-color: #3b82f6; color: #fff;">
                        <tr>
                            <th>#</th>
                            <th><i class="fas fa-briefcase"></i> Department Name</th>
                            <th><i class="fas fa-building"></i> Company</th>
                            <th><i class="fas fa-user-tie"></i> Department Head</th>
                            <th><i class="fas fa-cog"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($departments as $index => $dept): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= Html::encode($dept->name) ?></td>
                            <td><?= $dept->company ? Html::encode($dept->company->name) : 'N/A' ?></td>
                            <td><?= $dept->departmentHead ? Html::encode($dept->departmentHead->username) : 'N/A' ?></td>
                            <td class="d-flex flex-wrap gap-1">
                                <?= Html::a('<i class="fas fa-edit"></i>', ['departments/update-department', 'id' => $dept->id], ['class' => 'btn btn-primary btn-sm']) ?>
                                <?= Html::a('<i class="fas fa-trash-alt"></i>', ['departments/delete-department', 'id' => $dept->id], [
                                    'class' => 'btn btn-danger btn-sm',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this department?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                                <?= Html::a('<i class="fas fa-user-plus"></i> Add Member', ['department-members/add-member', 'department_id' => $dept->id], [
                                    'class' => 'btn btn-success btn-sm'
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

<style>
.btn {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-weight: 500;
    border-radius: 6px;
    padding: 0.35rem 0.9rem;
    transition: all 0.2s;
}
.btn:hover { transform: translateY(-1px); }

.table td, .table th { vertical-align: middle; padding: 0.5rem 0.75rem; }
.table tbody tr:hover { background-color: #eff6ff; }
</style>
