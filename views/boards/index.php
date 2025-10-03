<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Boards';
?>

<div class="container mt-4">
    <h2><?= Html::encode($this->title) ?></h2>

    <p>
        <a href="<?= Url::to(['boards/add']) ?>" class="btn btn-success">
            <i class="fas fa-plus"></i> Add Board
        </a>
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Company</th>
                <th>Name</th>
                <th>Description</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($boards as $board): ?>
                <tr>
                    <td><?= $board->id ?></td>
                    <td><?= $board->company_id ?></td>
                    <td><?= Html::encode($board->name) ?></td>
                    <td><?= Html::encode($board->description) ?></td>
                    <td><?= $board->created_at ?></td>
                    <td>
                        <!-- Edit icon -->
                        <a href="<?= Url::to(['boards/edit', 'id' => $board->id]) ?>" class="btn btn-sm btn-primary" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>

                        <!-- Delete icon -->
                        <a href="<?= Url::to(['boards/delete', 'id' => $board->id]) ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this board?')" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
