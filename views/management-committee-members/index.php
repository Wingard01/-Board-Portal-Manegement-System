<?php
use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Committee Members';
$this->params['breadcrumbs'][] = $this->title;

/* Copy exact CSS from department page */
$css = <<<CSS
.committee-members {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    padding: 20px 25px;
    margin-top: 10px;
}

/* Title styling */
.committee-members h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.committee-members .fa-users {
    color: rgb(10, 12, 14A);
    font-size: 0.8rem;
}

.committee-members .float-right .btn {
    margin-top: -2px;
}

/* Blue unified buttons */
.committee-members .btn {
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: none !important;
    color: #fff !important;
}
.committee-members .btn.btn-primary,
.committee-members .btn.btn-success {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.committee-members .btn:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.committee-members .action-icon {
    color: #1a73e8 !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    text-decoration: none !important;
    transition: color 0.2s;
}
.committee-members .action-icon:hover {
    color: #155ab6 !important;
}

/* Table headers */
.th-flex {
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Table cell spacing */
td {
    padding-left: 1.35rem !important;
}
CSS;

$this->registerCss($css);
?>

<div class="committee-members">

    <!-- Header row -->
    <div class="row mb-2">
        <div class="col">
            <h4>
                <i class="fa fa-users"></i>&nbsp;
                <?= Html::encode($this->title) ?>
            </h4>
        </div>

        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add Member', ['create'], [
                    'class' => 'btn btn-primary'
                ]) ?>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'committee_id',
                    'header' => '<div class="th-flex"><i class="fas fa-layer-group"></i><span>Committee</span></div>',
                    'value' => 'committee.name',
                    'format' => 'raw',
                ],

                [
                    'attribute' => 'user_id',
                    'header' => '<div class="th-flex"><i class="fas fa-user"></i><span>Member Name</span></div>',
                    'value' => 'user.fullname',
                    'format' => 'raw',
                ],

                [
                    'attribute' => 'role',
                    'header' => '<div class="th-flex"><i class="fas fa-briefcase"></i><span>Role</span></div>',
                ],

                [
                    'attribute' => 'date_joined',
                    'header' => '<div class="th-flex"><i class="fas fa-calendar-plus"></i><span>Joined</span></div>',
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{update} {delete}',
                    'buttons' => [
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $model->id], [
                                'class' => 'action-icon',
                                'title' => 'Update Member',
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('<i class="fas fa-trash-alt"></i>', ['delete', 'id' => $model->id], [
                                'class' => 'action-icon',
                                'title' => 'Delete Member',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this member?',
                                    'method' => 'post',
                                ],
                            ]);
                        }
                    ],
                    'header' => '<div class="th-flex"><i class="fas fa-cog"></i><span>Actions</span></div>',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
            ],
        ]); ?>
    </div>

</div>
