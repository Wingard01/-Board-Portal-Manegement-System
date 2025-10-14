<?php
use yii\helpers\Html;
?>

<h5>Meeting Resolutions</h5>

<?php if (!empty($resolutions)): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Resolution</th>
                <th>Status</th>
                <th>Created By</th>
                <th>Approved By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $counter = 1; ?>
        <?php foreach ($resolutions as $resolution): ?>
            <tr>
                <td><?= $counter++ ?></td>
                <td><?= Html::encode($resolution->resolution_text) ?></td>
                <td><?= Html::encode($resolution->status) ?></td>
                <td><?= $resolution->createdBy ? Html::encode($resolution->createdBy->username) : '-' ?></td>
                <td><?= $resolution->approvedBy ? Html::encode($resolution->approvedBy->username) : '-' ?></td>
                <td>
                    <?= Html::a('Edit', ['resolutions/update', 'id' => $resolution->id], ['class' => 'btn btn-primary btn-sm']) ?>
                    <?= Html::a('Delete', ['resolutions/delete', 'id' => $resolution->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'data' => ['confirm' => 'Are you sure?', 'method' => 'post']
                    ]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No resolutions found for this meeting.</p>
<?php endif; ?>

<p>
    <?= Html::a('Add Resolution', ['resolutions/create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-success btn-sm']) ?>
</p>
