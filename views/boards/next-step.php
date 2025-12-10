<?php

use yii\helpers\Html;

$this->title = "Next Step";
?>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <h4 class="mb-3">Board Created Successfully</h4>
        <p>What would you like to do next?</p>

        <div class="d-flex flex-column gap-3 mt-3">

            <?= Html::a(
                '➤ Add Board Members',
                ['../board-members/add', 'board_id' => $board->id],
                ['class' => 'btn btn-outline-primary']
            ) ?>

            <?= Html::a(
                '➤ Add Committees',
                ['../committees/add', 'board_id' => $board->id],
                ['class' => 'btn btn-outline-primary']
            ) ?>

            <?= Html::a(
                '➤ Skip for Now (Return to Boards)',
                ['index'],
                ['class' => 'btn btn-outline-secondary']
            ) ?>

        </div>
    </div>
</div>