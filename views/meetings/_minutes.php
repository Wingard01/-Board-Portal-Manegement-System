<?php 
use yii\helpers\Html;
?>

<h5>Meeting Minutes</h5>

<?php if ($minutes): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Content</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Approved By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td><?= Html::encode($minutes->content) ?></td>
                <td><?= Html::encode($minutes->status) ?></td>
                <td><?= $minutes->createdBy ? Html::encode($minutes->createdBy->username) : '-' ?></td>
                <td><?= $minutes->approvedBy ? Html::encode($minutes->approvedBy->username) : '-' ?></td>
                <td>
                    <?= Html::a('Edit', ['minutes/edit', 'id' => $minutes->id], ['class' => 'btn btn-primary btn-sm']) ?>
                    <?= Html::a('Delete', ['minutes/delete', 'id' => $minutes->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'data' => ['confirm' => 'Are you sure?', 'method' => 'post']
                    ]) ?>
                </td>
            </tr>
        </tbody>
    </table>
<?php else: ?>
    <p>No minutes recorded yet.</p>
<?php endif; ?>

<p>
    <?= Html::a('Add Minutes', ['minutes/create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-success btn-sm']) ?>
</p>
<p>
    <?= \yii\helpers\Html::a('Generate PDF', ['minutes/generate-pdf', 'meeting_id' => $meeting->id], [
        'class' => 'btn btn-info btn-sm',
        'target' => '_blank'
    ]) ?>
</p>
