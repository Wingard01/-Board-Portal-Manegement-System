<?php
use yii\helpers\Html;

/** @var $meeting app\models\Meetings */
/** @var $agendaItems app\models\AgendaItems[] */

$this->title = 'Agenda Items for ' . $meeting->title;
?>

<h3><?= Html::encode($this->title) ?></h3>

<p>
    <?= Html::a('Add Agenda Item', ['create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-success']) ?>
</p>

<?php if ($agendaItems): ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Description</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $counter = 1; foreach ($agendaItems as $item): ?>
            <tr>
                <td><?= $counter++ ?></td>
                <td><?= Html::encode($item->title) ?></td>
                <td><?= Html::encode($item->description) ?></td>
                <td><?= Html::encode($item->priority) ?></td>
                <td><?= Html::encode($item->status) ?></td>
                <td><?= $item->createdBy ? Html::encode($item->createdBy->username) : '-' ?></td>
                <td>
                    <?= Html::a('Edit', ['edit', 'id' => $item->id], ['class' => 'btn btn-primary btn-sm']) ?>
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
    <p>No agenda items yet.</p>
<?php endif; ?>
