<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\Message */
/* @var $users app\models\User[] */

$this->title = 'Compose Message';
$this->params['breadcrumbs'][] = ['label' => 'Messages', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="mdi mdi-email-plus me-2"></i>Compose Message</h4>
                </div>
                <div class="card-body">
                    <?php $form = ActiveForm::begin(); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'receiver_id')->dropDownList(
                            ArrayHelper::map($users, 'id', function($user) {
                                return $user->getFullName() . ' (' . $user->email . ')';
                            }),
                            [
                                'prompt' => 'Select Recipient',
                                'class' => 'form-select form-select-lg',
                            ]
                        ) ?>
                    </div>

                    <?= $form->field($model, 'message')->textarea([
                        'rows' => 8,
                        'placeholder' => 'Type your message here...',
                        'class' => 'form-control form-control-lg',
                    ]) ?>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary me-2']) ?>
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