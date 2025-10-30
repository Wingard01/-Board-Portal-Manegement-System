<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\LinkPager;

/** @var yii\web\View $this */
/** @var yii\rbac\Role $role */
/** @var yii\data\ArrayDataProvider $permissionsProvider */
/** @var string[] $assigned */

$this->title = 'Assign Permissions - ' . $role->name;

$script = <<<JS
// Store selected permissions in localStorage
const STORAGE_KEY = 'selected_permissions_' + '{$role->name}';

// Load saved selections from localStorage
function loadSelections() {
    const saved = localStorage.getItem(STORAGE_KEY);
    return saved ? JSON.parse(saved) : [];
}

// Save selections to localStorage
function saveSelections(selections) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(selections));
}

// Toggle checkbox selection
function togglePermission(name, checked) {
    let selections = loadSelections();
    if (checked && !selections.includes(name)) {
        selections.push(name);
    } else if (!checked) {
        selections = selections.filter(p => p !== name);
    }
    saveSelections(selections);
}

// Apply saved selections to the checkboxes on load
function applySelections() {
    const selections = loadSelections();
    document.querySelectorAll('input[name="permissions[]"]').forEach(cb => {
        cb.checked = selections.includes(cb.value);
    });
}

// Handle checkbox changes
document.addEventListener('change', function(e) {
    if (e.target.name === 'permissions[]') {
        togglePermission(e.target.value, e.target.checked);
    }
});

// When pagination links are clicked, load the next page via AJAX
document.addEventListener('click', function(e) {
    if (e.target.closest('.pagination a')) {
        e.preventDefault();
        const url = e.target.closest('a').getAttribute('href');

        fetch(url, {headers: {'X-Requested-With': 'XMLHttpRequest'}})
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const newDoc = parser.parseFromString(html, 'text/html');
                const newList = newDoc.querySelector('#permission-list');
                const newPager = newDoc.querySelector('#permission-pager');

                document.querySelector('#permission-list').innerHTML = newList.innerHTML;
                document.querySelector('#permission-pager').innerHTML = newPager.innerHTML;

                applySelections();
            });
    }
});

// On form submit, include all selected permissions (from all pages)
document.addEventListener('submit', function(e) {
    if (e.target.id === 'permission-form') {
        const selections = loadSelections();
        // Remove any existing hidden inputs
        document.querySelectorAll('input[name="permissions_all[]"]').forEach(el => el.remove());

        selections.forEach(p => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'permissions_all[]';
            hidden.value = p;
            e.target.appendChild(hidden);
        });
    }
});

// Initial apply
applySelections();
JS;

$this->registerJs($script);
?>

<div class="container-fluid py-5 min-vh-100">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-3"><?= Html::encode($this->title) ?></h3>
                    <p class="text-muted mb-4">Select the permissions that should belong to this role.</p>

                    <?php $form = ActiveForm::begin(['id' => 'permission-form']); ?>

                    <div id="permission-list" class="row">
                        <?php foreach ($permissionsProvider->getModels() as $perm): ?>
                            <div class="col-md-6 mb-2">
                                <label class="form-check-label">
                                    <input type="checkbox" name="permissions[]" value="<?= $perm->name ?>"
                                           <?= in_array($perm->name, $assigned) ? 'checked' : '' ?>>
                                    <?= Html::encode($perm->description ?: $perm->name) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <div id="permission-pager" class="mt-3">
                        <?= LinkPager::widget([
                            'pagination' => $permissionsProvider->pagination,
                            'options' => ['class' => 'pagination justify-content-end'],
                            'activePageCssClass' => 'active',
                            'linkContainerOptions' => ['class' => 'page-item'],
                            'linkOptions' => ['class' => 'page-link'],
                        ]) ?>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-3 mt-4">
                        <?= Html::a('Cancel',  ['index'], ['class' => 'btn btn-secondary me-2']) ?>
                        <?= Html::submitButton('Save Changes', ['class' => 'btn btn-primary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
