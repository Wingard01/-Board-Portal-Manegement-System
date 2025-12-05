<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $thread app\models\MessageThread */
/* @var $users app\models\User[] */

$this->title = 'Start New Thread';
$this->params['breadcrumbs'][] = ['label' => 'Messages', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="mdi mdi-forum-plus me-2"></i>Start New Thread</h4>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->field($thread, 'subject')->textInput([
                        'placeholder' => 'Enter thread subject',
                        'class' => 'form-control form-control-lg',
                    ]) ?>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-2">Add Participants</label>
                        <div class="participants-list border rounded p-3">
                            <?php foreach ($users as $user): ?>
                                <div class="form-check">
                                    <?= Html::checkbox("participants[]", false, [
                                        'value' => $user->id,
                                        'class' => 'form-check-input',
                                        'id' => 'user-' . $user->id
                                    ]) ?>
                                    <?= Html::label(
                                        $user->getFullName() . ' (' . $user->email . ')', 
                                        'user-' . $user->id, 
                                        ['class' => 'form-check-label']
                                    ) ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="form-text">
                            <small class="text-muted">Select team members to add to this conversation thread.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary me-2']) ?>
                        <?= Html::submitButton('<i class="mdi mdi-forum-plus me-2"></i>Start Thread', [
                            'class' => 'btn btn-primary'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>