<?php
use yii\helpers\Html;
use yii\widgets\Pjax;

$this->title = 'All Meetings';
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h2 class="mb-0"><?= Html::encode($this->title) ?></h2>
        <?= Html::a('Create Meeting', ['create'], ['class' => 'btn btn-light']) ?>
    </div>
    <div class="card-body p-4">
        <?php Pjax::begin(['id' => 'meetings-pjax']); ?>
        
        <?php if ($dataProvider->getCount() == 0): ?>
            <div class="alert alert-info" role="alert">
                No meetings found. Click "Create Meeting" to schedule a new meeting.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Title</th>
                            <th scope="col">Start Time</th>
                            <th scope="col">End Time</th>
                            <th scope="col">Location</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataProvider->getModels() as $i => $meeting): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= Html::encode($meeting->title) ?></td>
                                <td><?= Yii::$app->formatter->asDatetime($meeting->start_time, 'php:Y-m-d H:i') ?></td>
                                <td><?= Yii::$app->formatter->asDatetime($meeting->end_time, 'php:Y-m-d H:i') ?></td>
                                <td><?= Html::encode($meeting->location) ?></td>
                                <td>
                                    <span class="badge <?= $meeting->status === 'scheduled' ? 'bg-primary' : ($meeting->status === 'completed' ? 'bg-success' : 'bg-danger') ?>">
                                        <?= Html::encode(ucfirst($meeting->status)) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <?= Html::a('View', ['view', 'id' => $meeting->id], [
                                            'class' => 'btn btn-primary btn-sm',
                                            'data-pjax' => '0',
                                        ]) ?>
                                        <?= Html::a('Update', ['update', 'id' => $meeting->id], [
                                            'class' => 'btn btn-warning btn-sm',
                                            'data-pjax' => '0',
                                        ]) ?>
                                        <?= Html::a('Delete', ['delete', 'id' => $meeting->id], [
                                            'class' => 'btn btn-danger btn-sm',
                                            'data' => [
                                                'confirm' => 'Are you sure you want to delete this meeting?',
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?= \yii\widgets\LinkPager::widget([
                'pagination' => $dataProvider->pagination,
                'options' => ['class' => 'pagination justify-content-center mt-4'],
                'linkOptions' => ['class' => 'page-link'],
                'disabledPageCssClass' => 'page-link disabled',
            ]) ?>
        <?php endif; ?>
        
        <?php Pjax::end(); ?>
    </div>
</div>

<?php
// Register custom CSS
$this->registerCss(<<<CSS
.card {
    border-radius: 8px;
    overflow: hidden;
}

.card-header.bg-primary {
    background-color: #007bff !important;
    border-bottom: none;
}

.table {
    border-radius: 6px;
    overflow: hidden;
}
.table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #333;
}
.table tbody tr:hover {
    background-color: #e9f1ff;
    transition: background-color 0.3s ease;
}

.badge.bg-primary { background-color: #007bff !important; }
.badge.bg-success { background-color: #28a745 !important; }
.badge.bg-danger { background-color: #dc3545 !important; }

.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
}
.btn-primary:hover {
    background-color: #0056b3;
    border-color: #0056b3;
}

.d-flex.gap-2 { gap: 0.5rem; }

@media (max-width: 768px) {
    .card-body { padding: 1.5rem; }
    .btn-sm { padding: 0.25rem 0.5rem; font-size: 0.75rem; }
    .d-flex.gap-2 { flex-wrap: wrap; }
}
CSS
);
?>