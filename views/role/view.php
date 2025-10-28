<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\AuthItem */

$this->title = 'View Role: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Roles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="hd-title" data-title="<?= Html::encode($this->title) ?>">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 letter">
            <h4><i class="icon-eye"></i>&nbsp; &nbsp; <?= Html::encode($this->title) ?></h4>
            <hr class="l_header">
            <p>&nbsp;</p>

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'name',
                    'description:ntext',
                    [
                        'attribute' => 'type',
                        'value' => $model->type == 1 ? 'Role' : 'Permission',
                    ],
                    [
                        'label' => 'Assigned Permissions',
                        'value' => function ($model) {
                            $permissions = Yii::$app->authManager->getPermissionsByRole($model->name);
                            return implode(', ', array_keys($permissions)) ?: 'None';
                        },
                    ],
                    'created_at:datetime',
                    'updated_at:datetime',
                ],
            ]) ?>

            <p>
                <?= Html::a('Update', ['update', 'id' => $model->name], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Delete', ['delete', 'id' => $model->name], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this role?',
                        'method' => 'post',
                    ],
                ]) ?>
                <?= Html::a('Assign Permissions', ['perms', 'name' => $model->name], ['class' => 'btn btn-info']) ?>
            </p>
        </div>
    </div>
</div>