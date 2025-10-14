<?php 
use yii\Helpers\Html;
?>
<div class="card p-3 shadow-sm">
    <h5>Participants</h5>
    <p>
        <?= Html::a('Add Participant', ['meeting-participants/create', 'meeting_id' => $meeting->id], ['class'=>'btn btn-success btn-sm']) ?>
    </p>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($participants)): ?>
                <?php foreach ($participants as $participant): ?>
                    <tr>
                        <td><?= Html::encode($participant->user->username ?? '-') ?></td>
                        <td><?= Html::encode($participant->role->name ?? '-') ?></td>
                        <td>
                            <?= Html::a('Edit', ['meeting-participants/update', 'id'=>$participant->id], ['class'=>'btn btn-warning btn-sm']) ?>
                            <?= Html::a('Delete', ['meeting-participants/delete', 'id'=>$participant->id], [
                                'class'=>'btn btn-danger btn-sm',
                                'data'=>['confirm'=>'Are you sure?','method'=>'post']
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3">No participants yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
