<?php
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'All Users';
$this->params['breadcrumbs'][] = $this->title;

$css = <<<CSS
.users-index h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: rgb(10, 12, 14);
    margin: 0;
    padding-top: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.users-index .fa-user {
    color: rgb(10, 12, 14);
    font-size: 0.8rem;
}
.users-index .float-right .btn {
    margin-top: -2px;
}

/* Add button color */
.users-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
}
.users-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

/* Action icons */
.users-index .action-icon {
    color: #1a73e8;
    font-size: 1.1rem;
    padding: 0 6px;
    text-decoration: none;
    transition: color 0.2s ease;
}
.users-index .action-icon:hover {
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

.users-index th,
.users-index th i,
.users-index th .th-flex {
    color: #000 !important; 
}


th .th-flex i {
    margin: 0;
    padding: 0;
}

td {
    padding-left: 1.35rem !important;
}

/* Add User button style */
.users-index .btn.btn-primary {
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Search box styles */
    
/* .search-wrapper {
    max-width: 300px;
}

.search-wrapper input {
    width: 100%;
    padding: 4px 30px;
    border-radius: 6px;
    border: 1px solid #ccc;
    height: 32px;
}


.search-wrapper .fa-search {
    position: absolute;
    top: 50%;
    left: 25px;
    transform: translateY(-50%);
    color: #6c757d;
    pointer-events: none;
}

.search-wrapper button {
    position: absolute;
    top: 50%;
    right: 0;
    transform: translateY(-50%);
    height: 32px;
    border: none;
    background: transparent;
    padding: 0 8px;
    cursor: pointer;
    color: #1a73e8;
} */
/* End Search box styles */

CSS;

$this->registerCss($css);
?>

<div class="users-index">

    <div class="row mb-0">
        <div class="col">
            <h4><i class="fa fa-user"></i>&nbsp;<?= Html::encode($this->title) ?></h4>
        </div>
        <div class="col">
            <div class="float-right">
                <?= Html::a('<i class="fa fa-plus"></i>&nbsp;&nbsp;Add User', ['add-user'], ['class' => 'aclink btn btn-primary']) ?>
            </div>
        </div>
    </div>

    <div class="table table-responsive mt-2">

        <!-- <div class="row mb-3">
            <div class="col-md-4">
                <div class="search-wrapper">
                    < ?php \yii\widgets\ActiveForm::begin([
                        'method' => 'get',
                        'action' => ['all-users'],
                        'options' => ['data-pjax' => 1, 'id' => 'search-form'],
                    ]); ?>
                    <i class="fas fa-search"></i>
                    < ?= Html::textInput('CompanyUsersSearch[globalSearch]', Yii::$app->request->get('CompanyUsersSearch')['globalSearch'] ?? '', [
                        'class' => 'form-control',
                        'placeholder' => 'Search users...',
                        'autocomplete' => 'off',
                        'id' => 'search-input'
                    ]) ?>
            
                    < ?php \yii\widgets\ActiveForm::end(); ?>
                </div>
            </div>
        </div> -->

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'layout' => "{items}\n{pager}",
            'tableOptions' => ['class' => 'table table-striped'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],

                [
                    'attribute' => 'username',
                    'header' => '<i class="fas fa-user"></i> Username',
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'email',
                    'header' => '<i class="fas fa-envelope"></i> Email',
                    'format' => 'raw',
                    'value' => function ($model) {
                                return $model->email ? Html::encode($model->email) : '<span class="text-muted">N/A</span>';
                            },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'company_id',
                    'header' => '<i class="fas fa-building"></i> Company',
                    'value' => function ($model) {
                                return $model->company ? Html::encode($model->company->name) : '-';
                            },
                    'headerOptions' => ['style' => 'text-align:left;'],
                ],
                [
                    'attribute' => 'role_name',
                    'label' => '<div class="th-flex"><i class="fas fa-user-shield"></i> Role</div>',
                    'format' => 'raw',       // for cell values if needed
                    'encodeLabel' => false,  // this ensures the header HTML is rendered
                ],
                [
                    'attribute' => 'created_at',
                    'label' => '<div class="th-flex"><i class="fas fa-calendar-alt"></i> Created</div>',
                    'format' => ['datetime', 'php:Y-m-d H:i:s'],
                    'encodeLabel' => false,
                ],

                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {update} {delete} {assign-role}',
                    'header' => '<i class="fas fa-cog"></i> Actions',
                    'headerOptions' => ['style' => 'text-align:left;'],
                    'buttons' => [
                        'view' => function ($url, $model) {
                                    return Html::a('<i class="fas fa-eye"></i>', ['view', 'id' => $model->id], [
                                        'title' => 'View',
                                        'class' => 'action-icon',
                                    ]);
                                },
                        'update' => function ($url, $model) {
                                    return Html::a('<i class="fas fa-edit"></i>', ['update', 'id' => $model->id], [
                                        'title' => 'Update',
                                        'class' => 'action-icon',
                                    ]);
                                },
                        'delete' => function ($url, $model) {
                                    return Html::a('<i class="fas fa-trash"></i>', ['delete', 'id' => $model->id], [
                                        'title' => 'Delete',
                                        'class' => 'action-icon',
                                        'data' => [
                                            'confirm' => 'Are you sure you want to delete this user?',
                                            'method' => 'post',
                                        ],
                                    ]);
                                },
                        // 'assign-role' => function ($url, $model) {
                        //             return Html::a('<i class="fas fa-user-cog"></i>', ['assign-role', 'id' => $model->id], [
                        //                 'title' => 'Assign Role',
                        //                 'class' => 'action-icon',
                        //             ]);
                        //         },
                    ],
                ],
            ],
        ]); ?>
    </div>

</div>


<!-- <script>
    const searchInput = document.getElementById('search-input');

searchInput.addEventListener('keypress', function(e){
    if(e.key === 'Enter') {
        e.preventDefault();
        document.getElementById('search-form').submit();
    }
});
</script> -->