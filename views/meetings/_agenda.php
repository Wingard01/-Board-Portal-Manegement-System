<?php 
use yii\Helpers\Html;
?>
<div class="card p-3 shadow-sm">
    <h5>Agenda Items</h5>
    <p>
        <?= Html::a('Add Agenda Item', ['agenda-items/create', 'meeting_id' => $meeting->id], ['class'=>'btn btn-success btn-sm']) ?>
    </p>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($agendaItems)): ?>
                <?php foreach ($agendaItems as $item): ?>
                    <tr>
                        <td><?= Html::encode($item->title) ?></td>
                        <td><?= Html::encode($item->description) ?></td>
                        <td>
                            <?= Html::a('Edit', ['agenda-items/update', 'id'=>$item->id], ['class'=>'btn btn-warning btn-sm']) ?>
                            <?= Html::a('Delete', ['agenda-items/delete', 'id'=>$item->id], [
                                'class'=>'btn btn-danger btn-sm',
                                'data'=>['confirm'=>'Are you sure?','method'=>'post']
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3">No agenda items yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
