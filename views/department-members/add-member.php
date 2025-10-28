<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\DepartmentMembers */
/* @var $departments array */
/* @var $users array */
/* @var $roles array */

$this->title = 'Add Department Member';
$this->params['breadcrumbs'][] = ['label' => 'Department Members', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
.double-line {
    border: 0;
    border-top: 2px solid #1a73e8;
    height: 2px;
    margin: 8px 0 20px;
    position: relative;
}
.double-line::after {
    content: '';
    display: block;
    width: 100%;
    border-top: 2px solid #1a73e8;
    position: absolute;
    top: 3px;
    left: 0;
}
.form-header {
    font-size: 0.9rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.form-header i {
    color: rgb(10, 12, 14);
    font-size: 1.1rem;
}
.icon-circle {
    background-color: #fff;
    border: 2px solid #000;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 15px;
    height: 15px;
}
.icon-circle i {
    color: #000;
    font-size: 10px;
}
label {
    font-weight: 700;
    color: #4b4a4aff;
}
.form-control:not(textarea),
.form-select {
    height: 32px !important;
    padding: 4px 8px !important;
    font-size: 0.9rem;
}
textarea.form-control {
    min-height: 100px !important;
}
.form-group.d-flex {
    justify-content: flex-start;
    gap: 8px;
}
.form-group.d-flex .btn {
    width: 140px;
    text-align: center;
}
::placeholder {
    color: #6c757d !important;
    opacity: 1 !important;
}
.member-list {
    margin-top: 20px;
}
.member-list h5 {
    font-weight: 600;
}
.member-list p {
    margin: 2px 0;
}
</style>

<div class="department-member-create">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="form-header">
                <span class="icon-circle"><i class="fa fa-plus"></i></span>
                <?= Html::encode($this->title) ?>
            </h4>
            <hr class="double-line">

            <!-- ADD MEMBER FORM -->
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'department_id')->dropDownList($departments, ['prompt' => 'Select Department']) ?>

            <?= $form->field($model, 'user_id')->dropDownList($users, ['prompt' => 'Select User']) ?>

            <?= $form->field($model, 'role')->dropDownList($roles, ['prompt' => 'Select Role']) ?>

            <div class="form-group d-flex">
                <?= Html::submitButton('Add Member', ['class' => 'btn btn-primary']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <!-- LIST EXISTING MEMBERS IF $department IS SET -->
            <?php if (isset($department) && $department): ?>
                <div class="member-list">
                    <h5>Members in <?= Html::encode($department->name) ?></h5>
                    <?php
                    $members = $department->getDepartmentMembers()->with('user')->all();
                    if ($members) {
                        foreach ($members as $member) {
                            $roleName = $member->roleName ?? 'N/A';
                            echo "<p>" . Html::encode($member->user->username) . " ({$roleName})</p>";
                        }
                    } else {
                        echo "<p>No members added yet.</p>";
                    }
                    ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
