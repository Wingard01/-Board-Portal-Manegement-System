<?php 
use yii\helpers\Html;
?>
<div class="card p-3 shadow-sm">
    <h5>Action Items</h5>
    <p>
        <?= Html::a('Add Action Item', ['action-items/create', 'meeting_id' => $meeting->id], ['class'=>'btn btn-success btn-sm']) ?>
    </p>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Description</th>
                <th>Agenda Item</th>
                <th>Assigned To</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($actions)): ?>
                <?php foreach ($actions as $action): ?>
                    <tr>
                        <td><?= Html::encode($action->description) ?></td>
                        <td><?= $action->agendaItem ? Html::encode($action->agendaItem->title) : '-' ?></td>
                        <td><?= $action->assignedTo ? Html::encode($action->assignedTo->username) : '-' ?></td>
                        <td><?= Html::encode($action->status) ?></td>
                        <td>
                            <?= Html::a('Edit', ['action-items/update', 'id' => $action->id], ['class'=>'btn btn-warning btn-sm']) ?>
                            <?= Html::a('Delete', ['action-items/delete', 'id' => $action->id], [
                                'class'=>'btn btn-danger btn-sm',
                                'data' => ['confirm' => 'Are you sure?', 'method' => 'post']
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No action items yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
