<?php
use yii\helpers\Url;

// Get current route
$currentRoute = Yii::$app->controller->route;
$user = Yii::$app->user;

// Superadmin check
$isSuperAdmin = !$user->isGuest && $user->identity->role_id == 1;

// Use company object passed from controller (dummy data fallback)
if (!isset($company)) {
    $company = (object)[
        'id' => null,
        'name' => 'No Company'
    ];
}
$companyId = $company->id;
$companyName = $company->name;

// Collapse states
$companyOpen = (strpos($currentRoute, 'company/') === 0 || strpos($currentRoute, 'department/') === 0) ? 'show' : '';
$boardOpen = (strpos($currentRoute, 'boards/') === 0 || strpos($currentRoute, 'board-members/') === 0 || strpos($currentRoute, 'committees/') === 0) ? 'show' : '';
$committeeOpen = (strpos($currentRoute, 'committee/') === 0 || strpos($currentRoute, 'meetings/') === 0) ? 'show' : '';
$documentsOpen = (strpos($currentRoute, 'documents/') === 0) ? 'show' : '';
$reportsOpen = (strpos($currentRoute, 'reports/') === 0) ? 'show' : '';
$userMgmtOpen = (strpos($currentRoute, 'users/') === 0 || strpos($currentRoute, 'roles/') === 0) ? 'show' : '';

// Helper functions
function canAccess($permission, $isSuperAdmin) {
    return $isSuperAdmin || Yii::$app->user->can($permission);
}
function canAccessAny($permissions, $isSuperAdmin) {
    if ($isSuperAdmin) return true;
    foreach ($permissions as $permission) {
        if (Yii::$app->user->can($permission)) return true;
    }
    return false;
}
?>

<style>
.sidebar .nav .nav-item .nav-link,
.sidebar .nav .nav-item .menu-title,
.sidebar .nav .nav-item .nav-link.active,
.sidebar .nav .nav-item .nav-link:hover {
    color: #ffffff !important;
}
.sidebar .nav .nav-item .menu-icon,
.sidebar .nav .nav-item .nav-link .menu-icon {
    color: #ffffff !important;
}
.sidebar .nav .nav-item .menu-arrow {
    color: #ffffff !important;
    transition: transform 0.3s ease;
}
.sidebar .nav .nav-link[aria-expanded="true"] .menu-arrow { transform: rotate(90deg); }
.sidebar .nav .nav-link[aria-expanded="false"] .menu-arrow { transform: rotate(0deg); }
.sidebar .nav .nav-item.nav-category { color: #ffffff !important; }
.sidebar .nav .nav-link:hover { background-color: #0033cc !important; border-radius: 6px; transition: background-color 0.3s ease; }
</style>

<nav class="sidebar sidebar-offcanvas" id="sidebar" style="background: #01177cff;">
    <ul class="nav">
        <li class="nav-item nav-category">Board System Portal</li>

        <!-- Company Dashboard -->
        <?php if ($companyId && canAccess('company.dashboard.view', $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $currentRoute == 'company/dashboard' ? 'active' : '' ?>" 
               href="<?= Url::to(['/company/dashboard', 'id' => $companyId]) ?>">
                <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                <span class="menu-title"><?= htmlspecialchars($companyName . ' Dashboard') ?></span>
            </a>
        </li>
        <?php endif; ?>

        <!-- General Dashboard for users without company -->
        <?php if (!$companyId && canAccess('dashboard.view', $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $currentRoute == 'site/dashboard' ? 'active' : '' ?>" href="<?= Url::to(['/site/dashboard']) ?>">
                <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                <span class="menu-title">General Dashboard</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Company Management -->
        <?php if (canAccessAny(['company.view', 'department.view'], $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $companyOpen ? '' : 'collapsed' ?>" 
               data-toggle="collapse" 
               href="#company-mgmt-collapse" 
               aria-expanded="<?= $companyOpen ? 'true' : 'false' ?>" 
               aria-controls="company-mgmt-collapse">
                <span class="icon-bg"><i class="mdi mdi-office-building menu-icon"></i></span>
                <span class="menu-title">Company Management</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse <?= $companyOpen ?>" id="company-mgmt-collapse">
                <ul class="nav flex-column sub-menu">
                    <?php if (canAccess('company.create', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'company/add' ? 'active' : '' ?>" href="<?= Url::to(['/company/add']) ?>">Add Company</a>
                    </li>
                    <?php endif; ?>
                    <?php if (canAccess('company.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'company/index' ? 'active' : '' ?>" href="<?= Url::to(['/company/index']) ?>">All Companies</a>
                    </li>
                    <?php endif; ?>
                    <?php if (canAccess('department.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'departments/all-departments' ? 'active' : '' ?>" href="<?= Url::to(['/departments/all-departments']) ?>">All Departments</a>
                    </li>
                    <?php endif; ?>
                    <?php if (canAccess('department.create', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'departments/add-department' ? 'active' : '' ?>" href="<?= Url::to(['/departments/add-department']) ?>">Add Department</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>
        <?php endif; ?>

        <!-- Board Management -->
        <?php if (canAccessAny(['board.view', 'board-member.view', 'committee.view'], $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $boardOpen ? '' : 'collapsed' ?>" 
               data-toggle="collapse" 
               href="#board-mgmt-collapse" 
               aria-expanded="<?= $boardOpen ? 'true' : 'false' ?>" 
               aria-controls="board-mgmt-collapse">
                <span class="icon-bg"><i class="mdi mdi-domain menu-icon"></i></span>
                <span class="menu-title">Board Management</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse <?= $boardOpen ?>" id="board-mgmt-collapse">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link <?= $currentRoute == 'boards/index' ? 'active' : '' ?>" href="<?= Url::to(['/boards/index']) ?>">All Boards</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board-members/index' ? 'active' : '' ?>" href="<?= Url::to(['/board-members/index']) ?>">Board Members</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentRoute == 'committees/index' ? 'active' : '' ?>" href="<?= Url::to(['/committees/index']) ?>">Committees</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentRoute == 'committee-members/index' ? 'active' : '' ?>" href="<?= Url::to(['/committee-members/index']) ?>">Committee Members</a></li>
                </ul>
            </div>
        </li>
        <?php endif; ?>

        <!-- Meeting Management -->
        <?php if (canAccess('meeting.view', $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $committeeOpen ? '' : 'collapsed' ?>" 
               data-toggle="collapse" 
               href="#meeting-mgmt-collapse" 
               aria-expanded="<?= $committeeOpen ? 'true' : 'false' ?>" 
               aria-controls="meeting-mgmt-collapse">
                <span class="icon-bg"><i class="mdi mdi-account-group menu-icon"></i></span>
                <span class="menu-title">Meeting Management</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse <?= $committeeOpen ?>" id="meeting-mgmt-collapse">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link <?= $currentRoute == 'meetings/create' ? 'active' : '' ?>" href="<?= Url::to(['/meetings/create']) ?>">Schedule Meeting</a></li>
                    <li class="nav-item"><a class="nav-link <?= $currentRoute == 'meetings/index' ? 'active' : '' ?>" href="<?= Url::to(['/meetings/index']) ?>">All Meetings</a></li>
                </ul>
            </div>
        </li>
        <?php endif; ?>

        <!-- Logout -->
        <li class="nav-item sidebar-user-actions">
            <div class="sidebar-user-menu">
                <a href="<?= Url::to(['/site/logout']) ?>" data-method="post" class="nav-link">
                    <i class="mdi mdi-logout menu-icon"></i>
                    <span class="menu-title">Log Out</span>
                </a>
            </div>
        </li>
    </ul>
</nav>
