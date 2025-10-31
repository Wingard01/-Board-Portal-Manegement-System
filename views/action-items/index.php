<?php
use yii\helpers\Html;

$this->title = 'Action Items for Meeting: ' . $meeting->title;
?>

<h3><?= Html::encode($this->title) ?></h3>

<p>
    <?= Html::a('Add Action Item', ['create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-success btn-sm']) ?>
</p>

<?php if ($actionItems): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Description</th>
                <th>Agenda Item</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Assigned To</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $counter = 1; ?>
            <?php foreach ($actionItems as $item): ?>
                <tr>
                    <td><?= $counter++ ?></td>
                    <td><?= Html::encode($item->description) ?></td>
                    <td><?= $item->agendaItem ? Html::encode($item->agendaItem->title) : '-' ?></td>
                    <td><?= Html::encode($item->status) ?></td>
                    <td><?= $item->due_date ?: '-' ?></td>
                    <td><?= $item->assignedTo ? Html::encode($item->assignedTo->username) : '-' ?></td>
                    <td>
                        <?= Html::a('Edit', ['update', 'id' => $item->id], ['class' => 'btn btn-primary btn-sm']) ?>
                        <?= Html::a('Delete', ['delete', 'id' => $item->id], [
                            'class' => 'btn btn-danger btn-sm',
                            'data' => ['confirm' => 'Are you sure?', 'method' => 'post']
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No action items found.</p>
<?php endif; ?>