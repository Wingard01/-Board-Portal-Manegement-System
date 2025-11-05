<?php

use yii\bootstrap5\Html;
?>


<div class="text-center mt-5">
    <h3>Add a Company or Group</h3>
    <div class="mt-3">
        <?= Html::a('Add Single Company', ['company/add'], ['class' => 'btn btn-primary mx-2']) ?>
        <?= Html::a('Add Group', ['group/add'], ['class' => 'btn btn-success mx-2']) ?>
    </div>
</div>
