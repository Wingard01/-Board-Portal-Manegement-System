<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Committee Members';
?>

<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-3"><i class="fas fa-user-friends"></i> <?= Html::encode($this->title) ?></h3>

                    <div class="mb-4">
                        <a href="<?= Url::to(['committee-members/add']) ?>" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Add Member
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th><i class="fas fa-users-cog"></i> Committee</th>
                                    <th><i class="fas fa-user"></i> User</th>
                                    <!-- <th><i class="fas fa-briefcase"></i> Role</th> -->
                                    <th><i class="fas fa-calendar-alt"></i> Joined At</th>
                                    <th><i class="fas fa-cog"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($members as $index => $member): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= Html::encode($member->committee->name) ?></td>
                                        <td><?= Html::encode($member->user->username) ?></td>
                                        <!-- <td>< ?= Html::encode($member->role ? $member->role->name : '-') ?></td> -->
                                        <td><?= Html::encode($member->joined_at) ?></td>
                                        <td class="action-buttons">
                                            <a href="<?= Url::to(['committee-members/edit', 'id' => $member->id]) ?>" class="btn btn-primary btn-sm me-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= Url::to(['committee-members/delete', 'id' => $member->id]) ?>" class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Are you sure you want to delete this member?')" title="Delete">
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
