<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\ManagementCommittee;
use app\models\Users;

$companyId = Yii::$app->session->get('company_id'); // current company ID

// Fetch committees for this company only (optional, if committees are company-specific)
$committees = ArrayHelper::map(
    ManagementCommittee::find()
        ->where(['company_id' => $companyId])
        ->orderBy(['name' => SORT_ASC])
        ->all(),
    'id',
    'name'
);

// Fetch active users for this company only
$users = ArrayHelper::map(
    Users::find()
        ->where(['status' => 'active', 'company_id' => $companyId])
        ->orderBy(['first_name' => SORT_ASC, 'last_name' => SORT_ASC])
        ->all(),
    'id',
    function($user) {
        return trim($user->first_name . ' ' . $user->last_name) ?: $user->username;
    }
);
?>

<div class="management-committee-members-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'committee_id')->dropDownList(
        $committees, 
        ['prompt' => 'Select Committee']
    ) ?>

    <?= $form->field($model, 'user_id')->dropDownList(
        $users, 
        ['prompt' => 'Select Member']
    ) ?>

    <?= $form->field($model, 'role')->dropDownList([
        'Chairperson' => 'Chairperson',
        'Secretary' => 'Secretary',
        'Member' => 'Member',
    ], ['prompt'=>'Select Role']) ?>

    <?= $form->field($model, 'date_joined')->input('date') ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
