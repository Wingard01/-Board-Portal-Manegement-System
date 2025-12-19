<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Departments;
use app\models\Users;
use app\models\AuthItem;

/* @var $this yii\web\View */
/* @var $model app\models\DepartmentMembers */
/* @var $form yii\widgets\ActiveForm */

$companyId = Yii::$app->session->get('company_id');

// Fetch departments for this company
$departments = Departments::find()
    ->where(['company_id' => $companyId])
    ->orderBy(['name' => SORT_ASC])
    ->all();

// Fetch active users for this company
$users = Users::find()
    ->where(['status' => 'active', 'company_id' => $companyId])
    ->orderBy(['first_name' => SORT_ASC, 'last_name' => SORT_ASC])
    ->all();

// Fetch roles from RBAC
$auth = Yii::$app->authManager;
$allRoles = $auth->getRoles();

// Debug: Check what roles exist
// Uncomment to see all available roles
// echo '<pre>All Roles: ';
// foreach ($allRoles as $role) {
//     echo $role->name . "\n";
// }
// echo '</pre>';

// Filter specific department-related roles only
$departmentRolesList = ['Head of Department', 'Department Manager', 'Department Member', 'Assistant Manager'];
$departmentRoles = [];

foreach ($allRoles as $role) {
    if (in_array($role->name, $departmentRolesList)) {
        $departmentRoles[$role->name] = $role->name;
    }
}

// Fallback: If no roles found in RBAC, show the expected roles anyway
// This helps identify if roles don't exist in RBAC
if (empty($departmentRoles)) {
    // Show warning in development
    if (YII_DEBUG) {
        Yii::warning('No department roles found in RBAC. Using fallback roles.', __METHOD__);
    }
    
    // Use fallback roles
    $departmentRoles = [
        'Head of Department' => 'Head of Department',
        'Department Manager' => 'Department Manager',
        'Department Member' => 'Department Member',
        'Assistant Manager' => 'Assistant Manager',
    ];
}

?>

<div class="department-member-form">
    <?php $form = ActiveForm::begin(); ?>

    <div class="row mb-2">
        <div class="col-md-6">
            <?= $form->field($model, 'department_id')->dropDownList(
                ArrayHelper::map($departments, 'id', 'name'),
                ['prompt' => 'Select Department']
            ) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'user_id')->dropDownList(
                ArrayHelper::map($users, 'id', function($user) {
                    return trim($user->first_name . ' ' . $user->last_name) ?: $user->username;
                }),
                ['prompt' => 'Select User']
            ) ?>
        </div>
    </div>

    <div class="mb-3">
        <?= $form->field($model, 'role')->dropDownList(
            $departmentRoles,
            ['prompt' => 'Select Role (optional)']
        ) ?>
    </div>

    <!-- Hidden company_id -->
    <?= $form->field($model, 'company_id')->hiddenInput()->label(false) ?>

    <div class="form-group d-flex gap-2">
        <?= Html::submitButton('Save Member', ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('Cancel', ['departments/all-departments'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>