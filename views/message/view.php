<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $thread app\models\MessageThread */
/* @var $newMessage app\models\Message */

$this->title = $thread->subject;
$this->params['breadcrumbs'][] = ['label' => 'Messages', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="mdi mdi-forum me-2"></i><?= Html::encode($thread->subject) ?></h4>
                    <div class="participants">
                        <small>
                            <i class="mdi mdi-account-group me-1"></i>
                            <?php 
                            $participantNames = [];
                            foreach ($thread->participants as $participant) {
                                $participantNames[] = $participant->user->username;
                            }
                            echo Html::encode(implode(', ', $participantNames));
                            ?>
                        </small>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Messages -->
                    <div class="message-thread mb-4" style="max-height: 400px; overflow-y: auto;">
                        <?php foreach ($thread->messages as $message): ?>
                            <div class="message mb-3 <?= $message->sender_id == Yii::$app->user->id ? 'text-end' : '' ?>">
                                <div class="d-flex <?= $message->sender_id == Yii::$app->user->id ? 'justify-content-end' : '' ?>">
                                    <div class="message-bubble <?= $message->sender_id == Yii::$app->user->id ? 'bg-primary text-white' : 'bg-blue' ?> rounded-3 p-3" style="max-width: 70%;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <strong class="<?= $message->sender_id == Yii::$app->user->id ? 'text-white' : 'text-primary' ?>">
                                                <?= Html::encode($message->sender->username) ?>
                                            </strong>
                                            <small class="<?= $message->sender_id == Yii::$app->user->id ? 'text-white-50' : 'text-muted' ?>">
                                                <?= $message->getTimeAgo() ?>
                                            </small>
                                        </div>
                                        <p class="mb-0"><?= nl2br(Html::encode($message->message)) ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Reply Form -->
                    <div class="reply-form">
                        <?php $form = ActiveForm::begin(); ?>
                        
                        <?= $form->field($newMessage, 'message')->textarea([
                            'rows' => 3,
                            'placeholder' => 'Type your message here...',
                            'class' => 'form-control'
                        ])->label(false) ?>
                        
                        <div class="text-end mt-2">
                            <?= Html::submitButton('<i class="mdi mdi-send me-2"></i>Send Message', [
                                'class' => 'btn btn-primary'
                            ]) ?>
                        </div>
                        
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.message-bubble {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.message-thread {
    border: 1px solid #e9ecef;
    border-radius: 0.375rem;
    padding: 1rem;
}
</style>