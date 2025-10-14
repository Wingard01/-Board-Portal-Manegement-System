<?php
use yii\helpers\Html;

/* @var $meeting app\models\Meetings */
/* @var $participants app\models\MeetingParticipants[] */
$this->title = "Participants for " . $meeting->title;
?>

<h3><?= Html::encode($this->title) ?></h3>

<p>
    <?= Html::a('Add Participant', ['create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-success']) ?>
</p>

<?php if ($participants): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Role</th>
                <th>RSVP Status</th>
                <th>Attendance Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $counter = 1; foreach ($participants as $p): ?>
            <tr>
                <td><?= $counter++ ?></td>
                <td><?= $p->user ? Html::encode($p->user->username) : '-' ?></td>
                <td><?= $p->role ? Html::encode($p->role->name) : '-' ?></td>
                <td><?= Html::encode($p->rsvp_status) ?></td>
                <td><?= Html::encode($p->attendance_status) ?></td>
                <td>
                    <?= Html::a('Delete', ['delete', 'id' => $p->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'data' => ['confirm' => 'Are you sure?', 'method' => 'post']
                    ]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No participants added yet.</p>
<?php endif; ?>
