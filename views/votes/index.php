<?php
use yii\helpers\Html;

$this->title = "Votes for Meeting: {$meeting->title}";
?>

<h1><?= Html::encode($this->title) ?></h1>

<p>
    <?= Html::a('Add Vote', ['create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-success']) ?>
</p>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Agenda Item</th>
            <th>User</th>
            <th>Vote</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($votes)): ?>
            <?php $counter = 1; ?>
            <?php foreach ($votes as $vote): ?>
                <tr>
                    <td><?= $counter++ ?></td>
                    <td><?= $vote->agendaItem ? Html::encode($vote->agendaItem->title) : '-' ?></td>
                    <td><?= $vote->user ? Html::encode($vote->user->username) : '-' ?></td>
                    <td><?= Html::encode($vote->vote) ?></td>
                    <td><?= Html::encode($vote->created_at) ?></td>
                    <td>
                        <?= Html::a('Edit', ['update', 'id' => $vote->id], ['class'=>'btn btn-warning btn-sm']) ?>
                        <?= Html::a('Delete', ['delete', 'id' => $vote->id], [
                            'class'=>'btn btn-danger btn-sm',
                            'data' => ['confirm' => 'Are you sure?', 'method' => 'post']
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No votes recorded yet.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
