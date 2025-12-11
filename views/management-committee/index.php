<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Management Committees';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.management-committee-index {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    padding: 20px 25px;
    margin-top: 10px;
}

/* Title */
.management-committee-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.management-committee-index .fa-sitemap {
    color: rgb(10, 12, 14);
    font-size: 0.9rem;
}

/* Buttons */
.management-committee-index .btn {
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: none !important;
    color: #fff !important;
}
.management-committee-index .btn.btn-primary,
.management-committee-index .btn.btn-success {
    background-color: #1a73e8 !important;
}
.management-committee-index .btn.btn-primary:hover,
.management-committee-index .btn.btn-success:hover {
    background-color: #155ab6 !important;
}

.action-icon {
    color: #1a73e8 !important;
    font-size: 13px !important;
    padding: 0 6px !important;
}
.action-icon:hover {
    color: #155ab6 !important;
}

/* Table header */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}
CSS;

$this->registerCss($css);
?>

<div class="management-committee-index">

    <div class="row mb-2">
        <div class="col">
            <h4><i class="fa fa-sitemap"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>

        <!-- TOP RIGHT BUTTONS -->
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;Add Committee', ['create'], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('<i class="fa fa-user-plus"></i>&nbsp;Add Committee Member', ['management-committee-members/create'], ['class' => 'btn btn-success']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'name',
                    'header' => '<div class="th-flex"><i class="fas fa-users"></i><span>Committee Name</span></div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],

                [
                    'attribute' => 'type',
                    'header' => '<div class="th-flex"><i class="fas fa-tag"></i><span>Type</span></div>',
                ],

                [
                    'attribute' => 'status',
                    'format' => 'boolean',
                    'header' => '<div class="th-flex"><i class="fas fa-toggle-on"></i><span>Status</span></div>',
                ],

                [
                    'attribute' => 'created_at',
                    'header' => '<div class="th-flex"><i class="fas fa-clock"></i><span>Created</span></div>',
                ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => fn($url,$model)=>
                            Html::a('<i class="fas fa-eye"></i>', ['view','id'=>$model->id],['class'=>'action-icon']),
                        'update' => fn($url,$model)=>
                            Html::a('<i class="fas fa-edit"></i>', ['update','id'=>$model->id],['class'=>'action-icon']),
                        'delete' => fn($url,$model)=>
                            Html::a('<i class="fas fa-trash-alt"></i>', ['delete','id'=>$model->id],[
                                'class'=>'action-icon',
                                'data'=>['confirm'=>'Delete this committee?','method'=>'post']
                            ]),
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i><span>Actions</span></div>',
                ],
            ],
        ]); ?>
    </div>

</div>
