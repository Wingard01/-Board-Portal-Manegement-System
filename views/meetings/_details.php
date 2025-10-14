<?php 
use yii\Helpers\Html;
?>
<div class="card p-3 shadow-sm">
    <h5>Meeting Information</h5>
    <table class="table table-bordered">
        <tr>
            <th>Title</th>
            <td><?= Html::encode($meeting->title) ?></td>
        </tr>
        <tr>
            <th>Start Time</th>
            <td><?= Html::encode($meeting->start_time) ?></td>
        </tr>
        <tr>
            <th>End Time</th>
            <td><?= Html::encode($meeting->end_time) ?></td>
        </tr>
        <tr>
            <th>Location</th>
            <td><?= Html::encode($meeting->location) ?></td>
        </tr>
        <tr>
            <th>Description</th>
            <td><?= Html::encode($meeting->description) ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?= Html::encode($meeting->status) ?></td>
        </tr>
    </table>
</div>
