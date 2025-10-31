<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;

/** @var yii\web\View $this */
/** @var yii\data\ArrayDataProvider $rolesProvider */
/** @var yii\data\ArrayDataProvider $permissionsProvider */

$this->title = 'Roles & Permissions';
$this->params['breadcrumbs'][] = $this->title;

$primaryColor = '#1a73e8';

$css = <<<CSS
.rbac-index .btn.btn-primary {
    background-color: #1a73e8 !important;
    border-color: #1a73e8 !important;
    font-size: 0.90rem !important;
    font-weight: 600 !important;
    padding: 6px 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.rbac-index .btn.btn-primary:hover {
    background-color: #155ab6 !important;
    border-color: #155ab6 !important;
}

.btn-assign {
    background-color: #fff;
    border: 1px solid $primaryColor;
    color: $primaryColor;
    font-weight: 600;
    padding: 6px 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
}
.btn-assign:hover {
    background-color: $primaryColor;
    color: #fff;
    text-decoration: none;
}

/* Pagination links */
.pagination .page-item .page-link {
    color: #1a73e8;
    border: 1px solid #dbe7fb;
    background-color: #fff;
    font-weight: 500;
    transition: all 0.2s ease;
}
.pagination .page-item .page-link:hover {
    background-color: #1a73e8;
    color: #fff;
}
.pagination .page-item.active .page-link {
    background-color: #1a73e8 !important;
    color: #fff !important;
    border-color: #1a73e8 !important;
}
.pagination .page-item.disabled .page-link {
    color: #aaa;
    border-color: #dbe7fb;
    background-color: #fff;
}

.action-icon {
    color: $primaryColor !important;
    font-size: 12px !important;
    margin: 0 2px !important;
    padding: 0 !important;
    line-height: 1 !important;
    display: inline-block;
    transition: color 0.2s ease;
    background: none !important;
    border: none !important;
}
.action-icon:hover {
    color: #155ab6 !important;
    text-decoration: none;
}
CSS;
$this->registerCss($css);

$js = <<<JS
function ajaxLoadSection(containerId, url) {
    const container = document.querySelector(containerId);
    if (!container) return;

    container.style.opacity = '0.5';
    fetch(url, {headers: {'X-Requested-With': 'XMLHttpRequest'}})
        .then(res => res.text())
        .then(html => {
            const parser = new DOMParser();
            const newDoc = parser.parseFromString(html, 'text/html');
            const newContent = newDoc.querySelector(containerId);
            if (newContent) container.innerHTML = newContent.innerHTML;
            container.style.opacity = '1';
        })
        .catch(() => {
            container.style.opacity = '1';
            alert('Failed to load content.');
        });
}

// Delegate pagination clicks
document.addEventListener('click', function(e) {
    const link = e.target.closest('.pagination a');
    if (!link) return;
    const container = link.closest('[id^="roles-section"]') ? '#roles-section' : 
                      link.closest('[id^="permissions-section"]') ? '#permissions-section' : null;
    if (!container) return;

    e.preventDefault();
    ajaxLoadSection(container, link.href);
});
JS;
$this->registerJs($js);
?>

<div class="container-fluid py-5 min-vh-100 rbac-index">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h3 class="fw-bold mb-4" style="color: <?= $primaryColor ?>;">
                        <?= Html::encode($this->title) ?>
                    </h3>

                    <!-- ROLES SECTION -->
                    <div id="roles-section">
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold text-dark">Roles</h5>
                        </div>

                        <table class="table table-bordered table-striped mb-3">
                            <thead style="background-color: <?= $primaryColor ?>; color: #fff;">
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Permissions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rolesProvider->getModels() as $role): ?>
                                    <tr>
                                        <td><?= Html::encode($role->name) ?></td>
                                        <td><?= Html::encode($role->description) ?></td>
                                        <td>
                                            <?= Html::a('Assign Permissions', ['assign-permissions', 'role' => $role->name], [
                                                'class' => 'btn btn-outline-primary btn-sm'
                                            ]) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <?= LinkPager::widget([
                            'pagination' => $rolesProvider->pagination,
                            'options' => ['class' => 'pagination justify-content-end'],
                            'activePageCssClass' => 'active',
                            'linkContainerOptions' => ['class' => 'page-item'],
                            'linkOptions' => ['class' => 'page-link'],
                        ]) ?>
                    </div>

                    <!-- PERMISSIONS SECTION -->
                    <div id="permissions-section" class="mt-5">
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold text-dark">Permissions</h5>
                            <?= Html::a('<i class="bi bi-plus-circle me-1"></i> Add Permission', ['create-permission'], [
                                'class' => 'btn btn-primary',
                                'encode' => false
                            ]) ?>
                        </div>

                        <table class="table table-bordered table-striped">
                            <thead style="background-color: <?= $primaryColor ?>; color: #fff;">
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($permissionsProvider->getModels() as $perm): ?>
                                    <tr>
                                        <td><?= Html::encode($perm->name) ?></td>
                                        <td><?= Html::encode($perm->description) ?></td>
                                        <td>
                                            <?= Html::a('<i class="bi bi-pencil-square"></i>', ['update-permission', 'name' => $perm->name], [
                                                'title' => 'Edit',
                                                'class' => 'action-icon',
                                            ]) ?>
                                            <?= Html::a('<i class="bi bi-trash"></i>', ['delete-permission', 'name' => $perm->name], [
                                                'title' => 'Delete',
                                                'class' => 'action-icon',
                                                'data' => [
                                                    'confirm' => 'Are you sure you want to delete this permission?',
                                                    'method' => 'post',
                                                ],
                                            ]) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <?= LinkPager::widget([
                            'pagination' => $permissionsProvider->pagination,
                            'options' => ['class' => 'pagination justify-content-end'],
                            'activePageCssClass' => 'active',
                            'linkContainerOptions' => ['class' => 'page-item'],
                            'linkOptions' => ['class' => 'page-link'],
                        ]) ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
