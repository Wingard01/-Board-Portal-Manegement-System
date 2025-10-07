<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Committees';
?>

<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-3"><i class="fas fa-users-cog"></i> <?= Html::encode($this->title) ?></h3>

                    <div class="mb-4">
                        <a href="<?= Url::to(['committees/add']) ?>" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Add Committee
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th><i class="fas fa-user-shield"></i> Name</th>
                                    <th><i class="fas fa-building"></i> Company</th>
                                    <th><i class="fas fa-briefcase"></i> Department</th>
                                    <th><i class="fas fa-toggle-on"></i> Status</th>
                                    <th><i class="fas fa-calendar-alt"></i> Created At</th>
                                    <th><i class="fas fa-cog"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($committees as $index => $committee): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= Html::encode($committee->name) ?></td>
                                        <td><?= $committee->company ? Html::encode($committee->company->name) : '-' ?></td>
                                        <td><?= $committee->department ? Html::encode($committee->department->name) : '-' ?></td>
                                        <td><?= Html::encode($committee->status) ?></td>
                                        <td><?= Html::encode($committee->created_at) ?></td>
                                        <td class="action-buttons">
                                            <a href="<?= Url::to(['committees/edit', 'id' => $committee->id]) ?>" class="btn btn-primary btn-sm me-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= Url::to(['committees/delete', 'id' => $committee->id]) ?>" class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Are you sure you want to delete this committee?')" title="Delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div> <!-- /.table-responsive -->
                </div> <!-- /.card-body -->
            </div> <!-- /.card -->
        </div> <!-- /.col-12 -->
    </div> <!-- /.row -->
</div> <!-- /.container-fluid -->

<style>
    .table th, .table td { vertical-align: middle; }
    .table thead {
        background-color: #3b82f6; /* same blue as other tables */
        color: #ffffff;
    }
    .table-hover tbody tr:hover { background-color: #eff6ff; }
    .action-buttons .btn { display: inline-flex; align-items: center; gap: 0.3rem; }
    .btn-sm { padding: 0.35rem 0.65rem; font-size: 0.875rem; border-radius: 6px; }
</style>
