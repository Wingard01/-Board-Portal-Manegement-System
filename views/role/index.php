<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\models\ItemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Roles';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="auth-item-index hd-title" data-title="<?= Html::encode($this->title) ?>">
    <div class="row">
        <div class="col">
            <h4 class="box-title"><i class="icon-plus"></i> <?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <?= Html::a('Add Role', ['create'], ['class' => 'btn btn-primary pull-right aclink']) ?>
            <?= Html::a('Add Permission', ['create-permission'], ['class' => 'btn btn-primary pull-right aclink me-2']) ?>
        </div>
    </div>

    <div class="table table-responsive no-padding" style="padding: 0">
        <?php Pjax::begin(); ?>
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                'name',
                [
                    'attribute' => 'type',
                    'value' => function ($model) {
                        return $model->type == 1 ? 'Role' : 'Permission';
                    },
                    'filter' => [1 => 'Role', 2 => 'Permission'],
                ],
                'description:ntext',
                [
                    'label' => 'Actions',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $actions = [];
                        if ($model->type == 1) {
                            $actions[] = Html::a('<i class="fa fa-exchange"></i>', ['perms', 'name' => $model->name], ['class' => 'aclink', 'title' => 'Assign Permissions']);
                            $actions[] = Html::a('<i class="icon-info"></i>', ['view', 'id' => $model->name], ['class' => 'aclink', 'title' => 'View']);
                        }
                        $actions[] = Html::a('<i class="icon-note"></i>', [$model->type == 1 ? 'update' : 'update-permission', 'id' => $model->name], ['class' => 'aclink', 'title' => 'Edit']);
                        if ($model->type == 1 && $model->name !== 'super_admin' && count(Yii::$app->authManager->getAssignments($model->name)) == 0) {
                            $actions[] = Html::a('<i class="icon-close text-danger"></i>', ['delete', 'id' => $model->name], [
                                'class' => 'aclink',
                                'data' => ['method' => 'post', 'confirm' => 'Are you sure you want to delete this role?'],
                                'title' => 'Delete',
                            ]);
                        } elseif ($model->type == 2) {
                            $actions[] = Html::a('<i class="icon-close text-danger"></i>', ['delete-permission', 'id' => $model->name], [
                                'class' => 'aclink',
                                'data' => ['method' => 'post', 'confirm' => 'Are you sure you want to delete this permission?'],
                                'title' => 'Delete',
                            ]);
                        }
                        return implode(' ', $actions);
                    },
                ],
            ],
        ]); ?>
        <?php Pjax::end(); ?>
    </div>
</div>