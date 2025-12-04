<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use yii\data\ArrayDataProvider;

/* @var $this yii\web\View */
/* @var $model app\models\Company */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Get branches safely
$branches = $model->branches;
$branchesCount = count($branches);
?>

<div class="company-view">

    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2"><?= Html::encode($this->title) ?></h1>
            <?= Html::a('<i class="fas fa-arrow-left"></i> Back to Companies', ['index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
        </div>
        <div class="col-md-4 text-end">
            <div class="btn-group">
                <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-outline-primary']) ?>
                
                <!-- Only show Add Branch button if this is not already a branch -->
                <?php if ($model->parent_id === null): ?>
                  <?= Html::a('Add New Branch', ['branch/add-branch', 'company_id' => $model->id], [
        'class' => 'btn btn-primary w-100'
    ])?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Company Information Card -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Company Information</h5>
        </div>
        <div class="card-body">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'name',
                    'registration_number',
                    'tax_id',
                    'industry',
                    [
                        'attribute' => 'headquarters',
                        'visible' => $model->parent_id === null
                    ],
                    'contact_phone',
                    'contact_email',
                    'website',
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function($model) {
                            return Html::tag('span', $model->status, [
                                'class' => $model->status === 'Active' ? 'badge bg-success' : 'badge bg-danger'
                            ]);
                        }
                    ],
                    'size',
                    'incorporation_date:date',
                    [
                        'attribute' => 'parent_id',
                        'label' => 'Parent Company',
                        'value' => function($model) {
                            return $model->parentCompany ? $model->parentCompany->name : 'None';
                        },
                        'visible' => $model->parent_id !== null
                    ],
                    [
                        'attribute' => 'group_id',
                        'label' => 'Group',
                        'value' => function($model) {
                            return $model->group ? $model->group->name : 'None';
                        },
                        'visible' => $model->group_id !== null
                    ],
                    'description:ntext',
                ],
            ]) ?>
        </div>
    </div>

    <!-- Governance Structure Cards -->
    <div class="row mb-4">
        <!-- Board Card -->
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">Board of Directors</h6>
                    <span class="badge bg-primary">0</span>
                </div>
                <div class="card-body">
                    <p class="card-text text-muted small">Governance and strategic oversight committee</p>
                    <?= Html::a('Manage Board', ['#'], [
                        'class' => 'btn btn-outline-primary w-100'
                    ]) ?>
                </div>
            </div>
        </div>

        <!-- Committees Card -->
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">Committees</h6>
                    <span class="badge bg-primary">0</span>
                </div>
                <div class="card-body">
                    <p class="card-text text-muted small">Specialized governance committees</p>
                    <?= Html::a('Manage Committees', ['#'], [
                        'class' => 'btn btn-outline-success w-100'
                    ]) ?>
                </div>
            </div>
        </div>

        <!-- Branches Card - Only show if this company can have branches -->
        <?php if ($model->parent_id === null): ?>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">Branches</h6>
                    <span class="badge bg-info"><?= $branchesCount ?></span>
                </div>
                <div class="card-body">
    <p class="card-text text-muted small">Operational branches and locations</p>
     <?= Html::a('Add New Branch', ['branch/add-branch', 'company_id' => $model->id], [
        'class' => 'btn btn-primary w-100'
    ])?>
</div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Branches List Section - Only show if this company has branches -->
    <?php if ($model->parent_id === null && $branchesCount > 0): ?>
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Current Branches</h5>
        </div>
        <div class="card-body">
            <?= GridView::widget([
                'dataProvider' => new ArrayDataProvider([
                    'allModels' => $branches,
                    'pagination' => false,
                ]),
                'layout' => "{items}",
                'tableOptions' => ['class' => 'table table-striped'],
                'columns' => [
                    [
                        'attribute' => 'name',
                        'format' => 'raw',
                        'value' => function($branch) {
                            return Html::a($branch->name, ['view', 'id' => $branch->id], [
                                'class' => 'fw-bold text-decoration-none'
                            ]);
                        }
                    ],
                    'headquarters:text:Location',
                    'contact_phone',
                    'contact_email',
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function($branch) {
                            return Html::tag('span', $branch->status, [
                                'class' => $branch->status === 'Active' ? 'badge bg-success' : 'badge bg-danger'
                            ]);
                        }
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update}',
                        'buttons' => [
                            'view' => function($url, $branch) {
                                return Html::a('<i class="fas fa-eye"></i>', $url, [
                                    'class' => 'btn btn-sm btn-outline-primary',
                                    'title' => 'View Branch'
                                ]);
                            },
                            'update' => function($url, $branch) {
                                return Html::a('<i class="fas fa-edit"></i>', $url, [
                                    'class' => 'btn btn-sm btn-outline-secondary',
                                    'title' => 'Edit Branch'
                                ]);
                            },
                        ]
                    ],
                ],
            ]) ?>
        </div>
    </div>
    <?php elseif ($model->parent_id === null): ?>
    <!-- Empty branches state -->
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-building text-muted fa-3x mb-3"></i>
            <h5 class="text-muted">No Branches Yet</h5>
            <p class="text-muted">This company doesn't have any branches yet.</p>
            <?= Html::a('Add First Branch', ['create', 'parent_id' => $model->id], [
                'class' => 'btn btn-success'
            ]) ?>
        </div>
    </div>
    <?php endif; ?>

</div>