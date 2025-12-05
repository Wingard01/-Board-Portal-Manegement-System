<?php
use yii\helpers\Html;

$this->title = 'Resolutions for ' . $meeting->title;
?>

<div class="container mt-4">
    <h3><?= Html::encode($this->title) ?></h3>

    <p>
        <?= Html::a('Add Resolution', ['create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-primary']) ?>
    </p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Agenda Item</th>
                <th>Resolution Text</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resolutions as $index => $resolution): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= $resolution->agendaItem ? $resolution->agendaItem->title : 'N/A' ?></td>
                    <td><?= Html::encode($resolution->resolution_text) ?></td>
                    <td><?= Html::encode($resolution->status) ?></td>
                    <td>
                        <?= Html::a('Edit', ['update', 'id' => $resolution->id], ['class' => 'btn btn-sm btn-warning']) ?>
                        <?= Html::a('Delete', ['delete', 'id' => $resolution->id], [
                            'class' => 'btn btn-sm btn-danger',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this resolution?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
