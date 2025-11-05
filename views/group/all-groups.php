<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $groups app\models\Group[] */

$this->title = 'All Groups';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="all-groups card p-3 shadow-sm">
    <h4 class="mb-3"><?= Html::encode($this->title) ?></h4>

    <?php if (!empty($groups)): ?>
        <ul class="list-group">
            <?php foreach ($groups as $group): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= Html::encode($group->name) ?>
                    <?= Html::a('View Companies', ['group/index', 'group_id' => $group->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <div class="text-muted mt-2">No groups found.</div>
    <?php endif; ?>
</div>

<style>
.all-groups h4 {
    font-weight: 600;
    color: #0a0c0e;
}

.list-group-item {
    font-size: 0.95rem;
    padding: 10px 15px;
    margin-bottom: 5px;
    border-radius: 0.35rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
</style>
