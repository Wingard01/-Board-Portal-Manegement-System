<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Users;
use app\models\Departments;

/* @var $this yii\web\View */
/* @var $model app\models\ExecutiveManagement */
/* @var $form yii\widgets\ActiveForm */

$companyId = Yii::$app->session->get('company_id'); // current company ID

// Fetch active users for this company only
$usersList = ArrayHelper::map(
    Users::find()
        ->where(['status' => 'active', 'company_id' => $companyId])
        ->orderBy(['first_name' => SORT_ASC, 'last_name' => SORT_ASC])
        ->all(),
    'id',
    function($user) {
        return trim($user->first_name . ' ' . $user->last_name) ?: $user->username;
    }
);

// Fetch departments for this company only
$departmentsList = ArrayHelper::map(
    Departments::find()
        ->where(['company_id' => $companyId])
        ->orderBy(['name' => SORT_ASC])
        ->all(),
    'id',
    'name'
);

// Fetch RBAC roles - Direct database query approach
$rolesList = [];

// Check if you're using DbManager for RBAC
if (Yii::$app->authManager instanceof \yii\rbac\DbManager) {
    // Query directly from auth_item table
    $roles = (new \yii\db\Query())
        ->select(['name', 'description'])
        ->from('{{%auth_item}}')
        ->where(['type' => 1]) // type 1 = role, type 2 = permission
        ->orderBy(['name' => SORT_ASC])
        ->all();
    
    // Create roles list
    foreach ($roles as $role) {
        $rolesList[$role['name']] = !empty($role['description']) ? $role['description'] : $role['name'];
    }
} else {
    // Fallback to authManager method
    $authManager = Yii::$app->authManager;
    $roles = $authManager->getRoles();
    
    foreach ($roles as $role) {
        $rolesList[$role->name] = !empty($role->description) ? $role->description : $role->name;
    }
}

// Debug: Uncomment to see what roles are being fetched
// echo '<pre>'; print_r($rolesList); echo '</pre>'; die();

?>

<div class="executive-management-form">
    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'user_id')->dropDownList(
                $usersList,
                ['prompt' => 'Select Executive', 'class' => 'form-control']
            ) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'role')->dropDownList(
                $rolesList,
                ['prompt' => 'Select Role', 'class' => 'form-control']
            ) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'department_id')->dropDownList(
                $departmentsList,
                ['prompt' => 'Select Department', 'class' => 'form-control']
            ) ?>
        </div>

        <div class="col-md-6">
            <?= $form->field($model, 'start_date')->input('date') ?>
        </div>
    </div>

    <div class="form-group d-flex">
        <?= Html::submitButton(
            $model->isNewRecord ? '<i class="fa fa-plus"></i> Create' : '<i class="fa fa-edit"></i> Update',
            ['class' => 'btn btn-primary']
        ) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>