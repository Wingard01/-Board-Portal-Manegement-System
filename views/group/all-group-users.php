<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $users app\models\User[] */
/* @var $group_id int */

$this->title = 'Group Users';
$this->params['breadcrumbs'][] = ['label' => 'Group Dashboard', 'url' => ['dashboard', 'group_id' => $group_id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="user-index">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="form-header"><?= Html::encode($this->title) ?></h4>
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add User', ['add-group-users', 'group_id' => $group_id], ['class' => 'btn btn-outline-primary btn-sm']) ?>
            </div>

            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $i => $u): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= Html::encode($u->username) ?></td>
                                <td><?= Html::encode($u->email) ?></td>
                                <td><?= Html::encode($u->role_name) ?></td>
                                <td><?= Html::encode($u->phone_number) ?></td>
                                <td>
                                    <?= Html::a('<i class="fas fa-edit"></i>', ['edit-group-users', 'id' => $u->id, 'group_id' => $group_id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                    <?= Html::a('<i class="fas fa-trash"></i>', ['delete-group-user', 'id' => $u->id, 'group_id' => $group_id], [
                                        'class' => 'btn btn-sm btn-outline-primary',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this user?',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">No users found for this group.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>
