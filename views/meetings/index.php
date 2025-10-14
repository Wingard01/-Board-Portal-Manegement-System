<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'All Meetings';
?>

<h1><?= Html::encode($this->title) ?></h1>

<p>
    <?= Html::a('Create Meeting', ['create'], ['class' => 'btn btn-success']) ?>
</p>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Location</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($meetings as $i => $meeting): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= Html::encode($meeting->title) ?></td>
                <td><?= Yii::$app->formatter->asDatetime($meeting->start_time) ?></td>
                <td><?= Yii::$app->formatter->asDatetime($meeting->end_time) ?></td>
                <td><?= Html::encode($meeting->location) ?></td>
                <td><?= Html::encode(ucfirst($meeting->status)) ?></td>
                <td>
                    <?= Html::a('View', ['view', 'id' => $meeting->id], ['class' => 'btn btn-primary btn-sm']) ?>
                    <?= Html::a('Update', ['update', 'id' => $meeting->id], ['class' => 'btn btn-warning btn-sm']) ?>
                    <?= Html::a('Delete', ['delete', 'id' => $meeting->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this meeting?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
