<?php
use yii\helpers\Html;

$this->title = $model->title;
?>

<h1><?= Html::encode($this->title) ?></h1>

<p>
    <?= Html::a('Update', ['update', 'id'=>$model->id], ['class'=>'btn btn-warning']) ?>
    <?= Html::a('Delete', ['delete', 'id'=>$model->id], [
        'class'=>'btn btn-danger',
        'data'=>['confirm'=>'Are you sure?','method'=>'post']
    ]) ?>
</p>

<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item"><a class="nav-link active" href="#details" data-toggle="tab">Details</a></li>
    <li class="nav-item"><a class="nav-link" href="#participants" data-toggle="tab">Participants</a></li>
    <li class="nav-item"><a class="nav-link" href="#agenda" data-toggle="tab">Agenda</a></li>
    <li class="nav-item"><a class="nav-link" href="#minutes" data-toggle="tab">Minutes</a></li>
    <li class="nav-item"><a class="nav-link" href="#resolutions" data-toggle="tab">Resolutions</a></li>
    <li class="nav-item"><a class="nav-link" href="#actions" data-toggle="tab">Action Items</a></li>
     <li class="nav-item"><a class="nav-link" href="#votes" data-toggle="tab">Votes</a></li>
</ul>

<div class="tab-content mt-3">
    <div class="tab-pane fade show active" id="details">
        <?= $this->render('_details', ['meeting' => $model]) ?>
    </div>
    <div class="tab-pane fade" id="participants">
        <?= $this->render('_participants', ['meeting' => $model, 'participants' => $model->meetingParticipants]) ?>
    </div>
    <div class="tab-pane fade" id="agenda">
        <?= $this->render('_agenda', ['meeting' => $model, 'agendaItems' => $model->agendaItems]) ?>
    </div>
    <div class="tab-pane fade" id="minutes">
        <?= $this->render('_minutes', ['meeting' => $model, 'minutes' => $model->minutes]) ?>
    </div>
    <div class="tab-pane fade" id="resolutions">
        <?= $this->render('_resolutions', ['meeting' => $model, 'resolutions' => $model->resolutions]) ?>
    </div>
    <div class="tab-pane fade" id="actions">
        <?= $this->render('_actions', ['meeting' => $model, 'actions' => $model->actionItems]) ?>
    </div>
    <div class="tab-pane fade" id="votes">
    <?= $this->render('_votes', [
        'meeting' => $model,
        'votes' => $model->votes, // make sure your Meetings model has getVotes() relation
    ]) ?>
</div>

</div>
