<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\LinkPager;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\models\DocumentsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Documents';
?>

<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f4f8;
        color: #1e3a8a;
    }

    .card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        border: none;
        width: 100%;
        margin-bottom: 2rem;
    }

    .card-body {
        padding: 1.5rem 2rem;
    }

    h3 {
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        color: #1e3a8a;
    }

    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 1rem;
    }

    .table thead {
        background-color: #3b82f6;
        color: #ffffff;
    }

    .table th, .table td {
        padding: 0.75rem 1rem;
        text-align: left;
        border-bottom: 1px solid #dbeafe;
        vertical-align: middle;
    }

    .table th i {
        margin-right: 0.5rem;
    }

    .table tbody tr:hover {
        background-color: #e0f2fe;
        transition: background-color 0.2s;
    }

    .btn {
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        text-decoration: none;
        transition: background-color 0.2s, transform 0.1s;
        font-size: 0.85rem;
        border: none;
        cursor: pointer;
    }

    .btn i {
        font-size: 0.9rem;
    }

    .btn-primary { 
        background-color: #2563eb; 
        color: #ffffff; 
    }
    .btn-primary:hover { 
        background-color: #1d4ed8; 
        transform: translateY(-1px); 
    }

    .btn-warning { 
        background-color: #f59e0b; 
        color: #ffffff; 
    }
    .btn-warning:hover { 
        background-color: #d97706; 
        transform: translateY(-1px); 
    }

    .btn-success { 
        background-color: #10b981; 
        color: #ffffff; 
    }
    .btn-success:hover { 
        background-color: #059669; 
        transform: translateY(-1px); 
    }

    .btn-danger { 
        background-color: #dc2626; 
        color: #ffffff; 
    }
    .btn-danger:hover { 
        background-color: #b91c1c; 
        transform: translateY(-1px); 
    }

    .text-muted {
        color: #6b7280;
    }

    .action-buttons {
        display: flex;
        gap: 0.4rem;
        flex-wrap: wrap;
    }

    .cell-content {
        word-wrap: break-word;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        max-width: 250px;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table th, .table td { 
            padding: 0.5rem 0.75rem; 
            font-size: 0.875rem; 
        }
        .card-body { 
            padding: 1rem; 
        }
        .cell-content {
            max-width: 150px;
        }
    }
</style>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <h3><i class="fas fa-file-alt"></i> <?= Html::encode($this->title) ?></h3>

        <!-- Toolbar: Search + Upload -->
        <div style="display:flex; justify-content: space-between; flex-wrap:wrap; gap:0.8rem; margin-bottom:1rem;">
            <div style="flex:1; max-width:350px; position:relative;">
                <?php $form = ActiveForm::begin([
                    'method' => 'post',
                    'action' => ['index'],
                    'options' => ['data-pjax' => 1],
                ]); ?>
                    <?= $form->field($searchModel, 'globalSearch')->textInput([
                        'id' => 'search-input',
                        'class' => 'form-control',
                        'placeholder' => 'Search document...',
                        'autocomplete' => 'off',
                        'style'=>'height:32px; padding-right:30px;'
                    ])->label(false) ?>
                    <i class="fas fa-search" style="position:absolute; right:10px; top:7px; color:#6b7280;"></i>
                <?php ActiveForm::end(); ?>
            </div>
            <div>
                <?= Html::a('<i class="fas fa-upload"></i> Upload Document', ['create'], ['class' => 'btn btn-primary btn-sm']) ?>
            </div>
        </div>

        <?php Pjax::begin(['id' => 'documents-pjax', 'timeout' => 5000]); ?>

        <div style="overflow-x:auto;">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col"><i class="fas fa-hashtag"></i> #</th>
                        <th scope="col"><i class="fas fa-file"></i> File Name</th>
                        <th scope="col"><i class="fas fa-tag"></i> Type</th>
                        <th scope="col"><i class="fas fa-calendar-alt"></i> Meeting</th>
                        <th scope="col"><i class="fas fa-list-ul"></i> Agenda</th>
                        <th scope="col"><i class="fas fa-user"></i> Uploader</th>
                        <th scope="col"><i class="fas fa-clock"></i> Created At</th>
                        <th scope="col"><i class="fas fa-cog"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataProvider->getModels() as $index => $doc): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <div class="cell-content">
                                <?= Html::encode($doc->file_name) ?>
                            </div>
                        </td>
                        <td><?= Html::encode($doc->document_type) ?></td>
                        <td>
                            <div class="cell-content">
                                <?= $doc->meeting ? Html::encode($doc->meeting->title) : '<span class="text-muted">N/A</span>' ?>
                            </div>
                        </td>
                        <td>
                            <div class="cell-content">
                                <?= $doc->agendaItem ? Html::encode($doc->agendaItem->title) : '<span class="text-muted">N/A</span>' ?>
                            </div>
                        </td>
                        <td><?= $doc->uploader ? Html::encode($doc->uploader->username) : '<span class="text-muted">N/A</span>' ?></td>
                        <td style="white-space: nowrap;"><?= Yii::$app->formatter->asDatetime($doc->created_at, 'php:Y-m-d H:i') ?></td>
                        <td>
                            <div class="action-buttons">
                                <?= Html::a('<i class="fas fa-eye"></i>', ['view', 'id'=>$doc->id], ['class'=>'btn btn-sm btn-primary','title'=>'View']) ?>
                                <?= Html::a('<i class="fas fa-edit"></i>', ['update', 'id'=>$doc->id], ['class'=>'btn btn-sm btn-warning','title'=>'Edit']) ?>
                                <?= Html::a('<i class="fas fa-file-download"></i>', ['view-file', 'id'=>$doc->id], ['class'=>'btn btn-sm btn-success','target'=>'_blank','title'=>'Open Document']) ?>
                                <?= Html::a('<i class="fas fa-trash"></i>', ['delete', 'id'=>$doc->id], ['class'=>'btn btn-sm btn-danger','data'=>['confirm'=>'Are you sure?','method'=>'post'],'title'=>'Delete']) ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem;">
            <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
        </div>

        <?php Pjax::end(); ?>
    </div>
</div>
