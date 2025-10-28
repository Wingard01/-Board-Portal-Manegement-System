<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $threads app\models\MessageThread[] */

$this->title = 'Messages';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1"><i class="mdi mdi-message-text me-2"></i>Messages</h4>
            <p class="text-muted mb-0">Communicate with your team members</p>
        </div>
        <div>
            <?= Html::a('<i class="mdi mdi-email-plus me-2"></i> New Message', ['compose'], ['class' => 'btn btn-primary me-2']) ?>
            <?= Html::a('<i class="mdi mdi-forum-plus me-2"></i> Start Thread', ['start-thread'], ['class' => 'btn btn-success']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-0">
                    <?php if (empty($threads)): ?>
                        <div class="text-center py-5">
                            <i class="mdi mdi-message-text-outline display-1 text-muted"></i>
                            <h4 class="text-muted mt-3">No messages yet</h4>
                            <p class="text-muted">Start a conversation with your team members</p>
                            <div class="mt-3">
                                <?= Html::a('Send First Message', ['compose'], ['class' => 'btn btn-primary me-2']) ?>
                                <?= Html::a('Start Group Thread', ['start-thread'], ['class' => 'btn btn-success']) ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($threads as $thread): ?>
                                <a href="<?= Url::to(['view', 'id' => $thread->id]) ?>" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1 fw-bold"><?= Html::encode($thread->subject) ?></h6>
                                        <small class="text-muted"><?= Yii::$app->formatter->asRelativeTime($thread->created_at) ?></small>
                                    </div>
                                    <?php if ($thread->lastMessage): ?>
                                        <p class="mb-1 text-muted">
                                            <strong><?= Html::encode($thread->lastMessage->sender->username) ?>:</strong>
                                            <?= \yii\helpers\StringHelper::truncateWords(Html::encode($thread->lastMessage->message), 15) ?>
                                        </p>
                                    <?php endif; ?>
                                    <small class="text-muted">
                                        Participants: 
                                        <?php 
                                        $participantNames = [];
                                        foreach ($thread->participants as $participant) {
                                            if ($participant->user_id != Yii::$app->user->id) {
                                                $participantNames[] = $participant->user->username;
                                            }
                                        }
                                        echo Html::encode(implode(', ', array_slice($participantNames, 0, 3)));
                                        if (count($participantNames) > 3) echo '...';
                                        ?>
                                    </small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>