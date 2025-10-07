<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Boards';
?>

<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-3"><i class="fas fa-chess-board"></i> <?= Html::encode($this->title) ?></h3>

                    <div class="mb-4">
                        <a href="<?= Url::to(['boards/add']) ?>" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Add Board
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th><i class="fas fa-building"></i> Company</th>
                                    <th><i class="fas fa-chess-board"></i> Board Name</th>
                                    <th><i class="fas fa-align-left"></i> Description</th>
                                    <th><i class="fas fa-calendar-alt"></i> Created At</th>
                                    <th><i class="fas fa-cog"></i> Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($boards as $index => $board): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= Html::encode($board->company ? $board->company->name : 'N/A') ?></td>
                                        <td><?= Html::encode($board->name) ?></td>
                                        <td><?= Html::encode($board->description) ?></td>
                                        <td><?= Html::encode($board->created_at) ?></td>
                                        <td class="action-buttons">
                                            <a href="<?= Url::to(['boards/edit', 'id' => $board->id]) ?>" class="btn btn-primary btn-sm me-1" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= Url::to(['boards/delete', 'id' => $board->id]) ?>" class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Are you sure you want to delete this board?')" title="Delete">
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
    /* Same blue as Companies page */
    .table thead {
        background-color: #3b82f6; /* Tailwind Blue-500 */
        color: #ffffff;
    }
    .table-hover tbody tr:hover { background-color: #eff6ff; }
    .action-buttons .btn { display: inline-flex; align-items: center; gap: 0.3rem; }
    .btn-sm { padding: 0.35rem 0.65rem; font-size: 0.875rem; border-radius: 6px; }
</style>
