<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Company Members';
?>

<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-3"><i class="fas fa-users"></i> <?= Html::encode($this->title) ?></h3>

                    <?php if (Yii::$app->user->can('company-member.add')): ?>
                        <div class="mb-4">
                            <a href="<?= Url::to(['company-member/create']) ?>" class="btn btn-primary">
                                <i class="fas fa-plus-circle"></i> Add Member
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th><i class="fas fa-building"></i> Company</th>
                                    <th><i class="fas fa-user"></i> User</th>
                                    <th><i class="fas fa-user-tag"></i> Role</th>
                                    <th><i class="fas fa-calendar-alt"></i> Added On</th>
                                    <th><i class="fas fa-cog"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dataProvider->getModels() as $index => $member): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= Html::encode($member->company->name ?? '-') ?></td>
                                        <td><?= Html::encode($member->user->username ?? '-') ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= Html::encode($member->roleName ?? '-') ?>
                                            </span>
                                        </td>
                                        <td><?= Yii::$app->formatter->asDatetime($member->created_at) ?></td>
                                        <td class="action-buttons">
                                            <?php if (Yii::$app->user->can('company-member.update')): ?>
                                                <a href="<?= Url::to(['company-members/update-member', 'id' => $member->id]) ?>" class="btn btn-primary btn-sm me-1" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if (Yii::$app->user->can('company-member.delete')): ?>
                                                <a href="<?= Url::to(['company-members/delete-member', 'id' => $member->id]) ?>" class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Are you sure you want to delete this member?')" title="Delete">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$dataProvider->getCount()): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No company members found.</td>
                                    </tr>
                                <?php endif; ?>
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
        background-color: #3b82f6; /* Blue header */
        color: #ffffff;
    }
    .table-hover tbody tr:hover { background-color: #eff6ff; }
    .action-buttons .btn { display: inline-flex; align-items: center; gap: 0.3rem; }
    .btn-sm { padding: 0.35rem 0.65rem; font-size: 0.875rem; border-radius: 6px; }
    .badge.bg-info { background-color: #0dcaf0; color: #000; font-size: 0.85rem; padding: 0.35em 0.6em; }
</style>
