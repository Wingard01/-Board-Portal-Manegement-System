<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $roles array */
/* @var $group_id int */
/* @var $groupList array */

$this->title = 'Add User';
$this->params['breadcrumbs'][] = ['label' => 'Group Users', 'url' => ['all-group-users', 'group_id' => $group_id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="user-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h4><?= Html::encode($this->title) ?></h4>

            <?php $form = ActiveForm::begin(); ?>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'username')->textInput(['placeholder' => 'Username', 'required' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'email')->input('email', ['placeholder' => 'Email', 'required' => true]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?php if (!empty($groupList)): ?>
                        <?= $form->field($model, 'group_id')->dropDownList($groupList, ['prompt' => 'Select Group', 'required' => true]) ?>
                    <?php else: ?>
                        <?= $form->field($model, 'group_id')->hiddenInput(['value' => $group_id])->label(false) ?>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'role_name')->dropDownList($roles, ['prompt' => 'Select Role', 'required' => true]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'phone_number')->textInput(['placeholder' => 'Phone', 'required' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'nin')->textInput(['placeholder' => 'NIN', 'required' => true]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'residence')->textInput(['placeholder' => 'Residence', 'required' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'home_district')->textInput(['placeholder' => 'Home District', 'required' => true]) ?>
                </div>
            </div>

            <h5>Next of Kin</h5>
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'next_of_kin_name')->textInput(['placeholder' => 'Next of Kin Name', 'required' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'next_of_kin_phone')->textInput(['placeholder' => 'Next of Kin Phone', 'required' => true]) ?>
                </div>
            </div>

            <div class="mb-3">
                <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Password', 'required' => true]) ?>
            </div>

            <div class="form-group">
                <?= Html::submitButton('Create User', ['class' => 'btn btn-outline-primary']) ?>
                <?= Html::a('Cancel', ['all-group-users', 'group_id' => $group_id], ['class' => 'btn btn-outline-secondary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
