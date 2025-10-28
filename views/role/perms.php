<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\AuthItem */
/* @var $available array */
/* @var $assigned array */
/* @var $name string */

$this->title = 'Assign Permissions to: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Roles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="perms-view hd-title" data-title="<?= Html::encode($this->title) ?>">
    <div class="row">
        <div class="col">
            <h4 class="lead text-uppercase">
                <i class="fa fa-institution"></i> <?= Html::encode($this->title) ?>
            </h4>
        </div>
        <div class="col">
            <div class="row float-right">
                <div class="col">
                    <div class="btn-group-md">
                        <?= Html::a('Delete', ['delete', 'id' => $model->name], [
                            'class' => 'btn btn-danger',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this role?',
                                'method' => 'post',
                            ],
                        ]) ?>
                        <?= Html::a('Update', ['update', 'id' => $model->name], ['class' => 'btn btn-primary']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="class-associate">
        <div class="element-box row">
            <div class="col-5">
                <b>Permissions Available</b>:
                <div class="form-group has-feedback">
                    <input name="search_av" type="text" class="form-control perm-search" placeholder="Search..." data-target="available"/>
                    <span class="glyphicon glyphicon-search form-control-feedback"></span>
                </div>
                <?= Html::listBox('selected', '', $available, [
                    'id' => 'available',
                    'multiple' => true,
                    'size' => 20,
                    'class' => 'form-control',
                    'style' => 'width:100%;height:350px;padding:5px',
                ]) ?>
            </div>

            <div class="col-2 text-center" style="padding-top:100px;">
                <br><br>
                <?= Html::a('>>', '#', ['class' => 'btn btn-block btn-outline-primary', 'title' => 'Assign', 'data-action' => 'assign']) ?><br><br>
                <?= Html::a('<<', '#', ['class' => 'btn btn-block btn-outline-danger', 'title' => 'Delete', 'data-action' => 'delete']) ?><br>
            </div>

            <div class="col-5">
                <b>Assigned</b>:
                <div class="form-group has-feedback">
                    <input name="search_asgn" type="text" class="form-control perm-search" placeholder="Search..." data-target="assigned"/>
                    <span class="glyphicon glyphicon-search form-control-feedback"></span>
                </div>
                <?= Html::listBox('selected', '', $assigned, [
                    'id' => 'assigned',
                    'multiple' => true,
                    'size' => 20,
                    'class' => 'form-control',
                    'style' => 'width:100%;height:350px;padding:5px',
                ]) ?>
            </div>
        </div>
    </div>

    <?= $this->render('_script', ['name' => $name]) ?>
</div>