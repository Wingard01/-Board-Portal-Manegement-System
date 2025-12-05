<?php
use yii\helpers\Html;

/* @var $this yii\web\View */

$this->title = 'All Companies';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="all-companies-menu card p-3 shadow-sm">
    <h4 class="mb-3">All Companies</h4>
    
    <div class="list-group">
        <?= Html::a('Group Companies', ['group/all-groups'], ['class' => 'list-group-item list-group-item-action']) ?>
        <?= Html::a('Single Companies', ['index'], ['class' => 'list-group-item list-group-item-action']) ?>
    </div>
</div>

<style>
.all-companies-menu h4 {
    font-weight: 600;
    color: #0a0c0e;
}

.list-group-item {
    font-size: 0.95rem;
    padding: 10px 15px;
    margin-bottom: 5px;
    border-radius: 0.35rem;
    transition: background 0.2s;
}

.list-group-item:hover {
    background-color: #f1f5f9;
}
</style>
