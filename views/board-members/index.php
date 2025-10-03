<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Board Members';
?>

<div class="container mt-4">
    <h2><?= Html::encode($this->title) ?></h2>

    <p>
        <?= Html::a('Add Member', ['board-members/add'], ['class' => 'btn btn-success']) ?>
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Board</th>
                <th>User</th>
                <th>Role</th>
                <th>Joined At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($members as $member): ?>
                <tr>
                    <td><?= $member->id ?></td>
                    <td><?= Html::encode($member->board->name) ?></td>
                    <td><?= Html::encode($member->user->username) ?></td>
                    <td><?= Html::encode($member->role ? $member->role->name : '-') ?></td>
                    <td><?= $member->joined_at ?></td>
                    <td>
                        <a href="<?= Url::to(['board-members/edit', 'id' => $member->id]) ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= Url::to(['board-members/delete', 'id' => $member->id]) ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Are you sure you want to delete this member?')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
