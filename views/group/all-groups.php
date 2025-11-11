<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\models\Group;
use Yii;

$this->title = 'Groups';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.group-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.group-index .fa-layer-group {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons */
.group-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.9rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.group-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.group-index .action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    margin: 0 3px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
}
.group-index .action-icon:hover {
    color: #155ab6 !important;
}

/* Table headers */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}
th .th-flex i {
    margin: 0;
    padding: 0;
}

td {
    padding-left: 1.35rem !important;
}

/* Card wrapper */
.shadow-card {
    background: #fff;
    border-radius: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    padding: 1rem 1.25rem;
}
CSS;
$this->registerCss($css);
?>

<div class="group-index shadow-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-layer-group"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Group', ['add-group'], ['class' => 'btn btn-primary']) ?>

            </div>
        </div>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Group Name</th>
                <th>Companies</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataProvider->getModels() as $index => $group): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= Html::encode($group->name) ?></td>
                    <td><?= $group->getCompanies()->count() ?></td>
                    <td>
                        <?= Html::a('<i class="fa fa-eye action-icon"></i>', ['index', 'group_id' => $group->id], ['title' => 'View']) ?>
                        <?= Html::a('<i class="fa fa-pen action-icon"></i>', ['edit', 'group_id' => $group->id], ['title' => 'Edit']) ?>
                        <?= Html::a('<i class="fa fa-trash action-icon"></i>', ['delete', 'group_id' => $group->id], [
                            'title' => 'Delete',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this group?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>


</div>