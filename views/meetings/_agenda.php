<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $meeting app\models\Meetings */
/* @var $agendaItems app\models\AgendaItem[] */

if (!isset($meeting)) {
    throw new \yii\base\InvalidArgumentException('The $meeting variable is not set in _agenda.php');
}

// If agendaItems is not passed, fetch it from the meeting model
if (!isset($agendaItems)) {
    $agendaItems = $meeting->agendaItems;
}

$this->title = 'Agenda Items';
?>

<?php
$css = <<<CSS
.agenda-card h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.agenda-card .fa-list {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}

.agenda-card .float-right .btn {
    margin-top: -2px;
}

/* Add button color */
.agenda-card .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.agenda-card .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.agenda-card .action-icon {
    color: #1a73e8;
    font-size: 1.1rem;
    padding: 0 6px;
    text-decoration: none;
    transition: color 0.2s ease;
}
.agenda-card .action-icon:hover {
    color: #0c47a1;
}

/* Compact action icons */
.action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
}
.action-icon:hover {
    color: #155ab6 !important;
}

.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}

th .th-flex i {
    margin: 0;
    padding: 0;
}

.agenda-card .card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    margin-bottom: 1rem;
}

.agenda-card .card-header {
    background-color: #1a73e8 !important;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.agenda-card .table {
    margin-bottom: 0;
}

.agenda-card .table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
}

.agenda-card .btn-light {
    background-color: #fff;
    border-color: #fff;
    color: #1a73e8;
    transition: background-color 0.3s ease, transform 0.2s ease;
}
.agenda-card .btn-light:hover {
    background-color: #f8f9fa;
    color: #155ab6;
    transform: translateY(-1px);
}
CSS;

$this->registerCss($css);
?>

<div class="agenda-card">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-list"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Agenda Item', ['agenda-items/create', 'meeting_id' => $meeting->id], ['class' => 'btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <?php if (empty($agendaItems)): ?>
        <div class="alert alert-info">
            No agenda items yet. Click "Add Agenda Item" to add one.
        </div>
    <?php else: ?>
        <div class="table-responsive card">
            <?= GridView::widget([
                'dataProvider' => new \yii\data\ArrayDataProvider([
                    'allModels' => $agendaItems,
                    'pagination' => false,
                ]),
                'layout' => "{items}",
                'tableOptions' => ['class' => 'table table-striped table-hover'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    [
                        'attribute' => 'title',
                        'header' => '<i class="fas fa-heading"></i> Title',
                        'format' => 'raw',
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ],
                    [
                        'attribute' => 'description',
                        'header' => '<i class="fas fa-align-left"></i> Description',
                        'format' => 'raw',
                        'value' => function($model) {
                            return Html::encode($model->description);
                        },
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{update} {delete}',
                        'buttons' => [
                            'update' => function ($url, $model) {
                                return Html::a('<i class="fas fa-edit"></i>', ['agenda-items/update', 'id' => $model->id], ['class' => 'action-icon', 'title' => 'Edit']);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="fas fa-trash"></i>', ['agenda-items/delete', 'id' => $model->id], [
                                    'class' => 'action-icon',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this agenda item?',
                                        'method' => 'post'
                                    ],
                                ]);
                            }
                        ],
                        'header' => '<i class="fas fa-cog"></i> Actions',
                        'headerOptions' => ['style' => 'text-align:left;'],
                    ],
                ],
            ]) ?>
        </div>
    <?php endif; ?>

</div>