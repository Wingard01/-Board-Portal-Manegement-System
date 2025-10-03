<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Committees';
?>

<div class="container mt-4">
    <h2><?= Html::encode($this->title) ?></h2>

    <p>
        <?= Html::a('Add Committee', ['committees/add'], ['class' => 'btn btn-success']) ?>
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Company</th>
                <th>Department</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($committees as $committee): ?>
                <tr>
                    <td><?= $committee->id ?></td>
                    <td><?= Html::encode($committee->name) ?></td>
                    <td><?= $committee->company ? Html::encode($committee->company->name) : '-' ?></td>
                    <td><?= $committee->department ? Html::encode($committee->department->name) : '-' ?></td>
                    <td><?= Html::encode($committee->status) ?></td>
                    <td><?= $committee->created_at ?></td>
                    <td>
                        <a href="<?= Url::to(['committees/edit', 'id' => $committee->id]) ?>" class="btn btn-primary btn-sm" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= Url::to(['committees/delete', 'id' => $committee->id]) ?>" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this committee?')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
