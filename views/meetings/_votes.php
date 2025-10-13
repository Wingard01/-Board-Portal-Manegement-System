<?php
use yii\helpers\Html;

?>
<div class="card p-3 shadow-sm">
    <h5>Votes</h5>
    <p>
        <?= Html::a('Add Vote', ['votes/create', 'meeting_id' => $meeting->id], ['class'=>'btn btn-success btn-sm']) ?>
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
                            <?= Html::a('Edit', ['votes/update', 'id'=>$vote->id], ['class'=>'btn btn-warning btn-sm']) ?>
                            <?= Html::a('Delete', ['votes/delete', 'id'=>$vote->id], [
                                'class'=>'btn btn-danger btn-sm',
                                'data'=>['confirm'=>'Are you sure?','method'=>'post']
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">No votes recorded yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
