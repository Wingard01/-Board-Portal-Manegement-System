<?php

use yii\helpers\Url;
use app\models\Company;
use app\components\UserAccessHelper;

$currentEntity = UserAccessHelper::getCurrentEntityLabel(Yii::$app->user);
$currentRoute = Yii::$app->controller->route;
$user = Yii::$app->user;

// Get branch info (which uses the company model)
$companyId = !$user->isGuest ? ($user->identity->company_id ?? null) : null;

$branchId = Yii::$app->session->get('branch_id');
$branchName = Yii::$app->session->get('branch_name');

if (!$branchName && !$user->isGuest) {
    $identity = $user->identity;
    if ($identity->company_id) {
        $company = Company::findOne($identity->company_id);
        if ($company && $company->parent_id !== null) {
            $branchId = $company->id;
            $branchName = $company->name;
            Yii::$app->session->set('branch_id', $branchId);
            Yii::$app->session->set('branch_name', $branchName);
        }
    }
}

$isSuperAdmin = !$user->isGuest && $user->identity->role_id == 1;

// Collapse states
$boardOpen = (strpos($currentRoute, 'boards/') === 0 || strpos($currentRoute, 'board-members/') === 0) ? 'show' : '';
$committeeOpen = (strpos($currentRoute, 'committees/') === 0 || strpos($currentRoute, 'committee-members/') === 0) ? 'show' : '';
$meetingOpen = (strpos($currentRoute, 'meetings/') === 0) ? 'show' : '';
$documentsOpen = (strpos($currentRoute, 'documents/') === 0) ? 'show' : '';
$reportsOpen = (strpos($currentRoute, 'reports/') === 0) ? 'show' : '';
$userMgmtOpen = (strpos($currentRoute, 'users/') === 0 || strpos($currentRoute, 'roles/') === 0) ? 'show' : '';

// Helper permission checks
function canAccess($permission, $isSuperAdmin)
{
    return $isSuperAdmin || Yii::$app->user->can($permission);
}

function canAccessAny($permissions, $isSuperAdmin)
{
    if ($isSuperAdmin) return true;
    foreach ($permissions as $permission) {
        if (Yii::$app->user->can($permission)) return true;
    }
    return false;
}
?>

<style>
    /* Your existing CSS styles remain the same */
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

    .sidebar .nav .nav-item .menu-arrow,
    .sidebar .nav .nav-item .nav-link .menu-arrow,
    .sidebar .nav .nav-item .nav-link[aria-expanded="true"] .menu-arrow,
    .sidebar .nav .nav-item .menu-arrow:before {
        color: #ffffff !important;
    }

    .sidebar .nav .nav-link[aria-expanded="true"] .menu-arrow {
        transform: rotate(90deg);
        transition: transform 0.3s ease;
    }

    .sidebar .nav .nav-link[aria-expanded="false"] .menu-arrow {
        transform: rotate(0deg);
        transition: transform 0.3s ease;
    }

    .sidebar .nav .nav-item.nav-category {
        color: #ffffff !important;
    }

    .sidebar .nav .nav-item::before,
    .sidebar .nav .nav-link::before {
        display: none !important;
        background: none !important;
        border: none !important;
    }

    .sidebar .nav .nav-item .nav-link:hover {
        background: rgba(255, 255, 255, 0.15) !important;
        border-radius: 6px;
        transition: background 0.3s ease;
    }

    .company-info {
        padding: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 10px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        margin: 10px 15px;
    }

    .company-name {
        color: #ffffff;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .company-label {
        color: rgba(255, 255, 255, 0.8);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>


<nav class="sidebar sidebar-offcanvas" id="sidebar" style="background: #0953b4ff;">
    <ul class="nav">

        <!-- Branch Info -->
        <?php if ($branchName): ?>
            <li class="nav-item">
                <div class="company-info">
                    <div class="company-name">
                        <i class="mdi mdi-office-building" style="margin-right:8px;"></i>
                        <?= htmlspecialchars($branchName) ?>
                    </div>
                    <div class="company-label">Active Branch</div>
                </div>
            </li>
        <?php endif; ?>

        <!-- Dashboard -->
        <?php if (canAccess('dashboard.view', $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $currentRoute == 'branch/dashboard' ? 'active' : '' ?>"
                   href="<?= Url::to(['/branch/dashboard', 'id' => $branchId]) ?>">
                    <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                    <span class="menu-title">Dashboard</span>
                </a>
            </li>
        <?php endif; ?>

         <?php if (canAccessAny(['department.view', 'department.add'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= strpos($currentRoute, 'departments/') === 0 ? 'active' : '' ?>"
                   href="<?= Url::to(['/departments/all-departments', 'company_id' => $companyId]) ?>">
                     <span class="icon-bg"><i class="mdi mdi-domain menu-icon"></i></span>
                    <span class="menu-title">Our Departments</span>
                </a>
            </li>
        <?php endif; ?>

        <!-- Boards -->
        <?php if (canAccessAny(['board.view', 'board.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $boardOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#board-collapse" aria-expanded="<?= $boardOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-account-group menu-icon"></i></span>
                    <span class="menu-title">Boards</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $boardOpen ?>" id="board-collapse">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/boards/add', 'company_id' => $branchId]) ?>">Add Board</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/boards/index', 'company_id' => $branchId]) ?>">View Boards</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- Committees -->
        <?php if (canAccessAny(['committee.view', 'committee.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $committeeOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#committee-collapse" aria-expanded="<?= $committeeOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-account-multiple menu-icon"></i></span>
                    <span class="menu-title">Committees</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $committeeOpen ?>" id="committee-collapse">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/committees/create', 'company_id' => $branchId]) ?>">Add Committee</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/committees/index', 'company_id' => $branchId]) ?>">View Committees</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- Meetings -->
        <?php if (canAccessAny(['meeting.view', 'meeting.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $meetingOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#meeting-collapse" aria-expanded="<?= $meetingOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-calendar-multiple menu-icon"></i></span>
                    <span class="menu-title">Meetings</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $meetingOpen ?>" id="meeting-collapse">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/meetings/create', 'company_id' => $branchId]) ?>">Schedule Meeting</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/meetings/index', 'company_id' => $branchId]) ?>">View Meetings</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- Documents -->
        <?php if (canAccessAny(['documents.view', 'documents.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $documentsOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#documents-collapse" aria-expanded="<?= $documentsOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-folder-multiple menu-icon"></i></span>
                    <span class="menu-title">Documents</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $documentsOpen ?>" id="documents-collapse">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/documents/create', 'company_id' => $branchId]) ?>">Upload Document</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/documents/index', 'company_id' => $branchId]) ?>">View Documents</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- Reports -->
        <?php if (canAccess('reports.view', $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $reportsOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#reports-collapse" aria-expanded="<?= $reportsOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
                    <span class="menu-title">Reports</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $reportsOpen ?>" id="reports-collapse">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/reports/attendance', 'company_id' => $branchId]) ?>">Attendance</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/reports/resolutions', 'company_id' => $branchId]) ?>">Resolutions</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- Users -->
        <?php if (canAccessAny(['user.view', 'user.create', 'role.view'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $userMgmtOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#user-collapse" aria-expanded="<?= $userMgmtOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-account-cog menu-icon"></i></span>
                    <span class="menu-title">User Management</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $userMgmtOpen ?>" id="user-collapse">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/users/index', 'company_id' => $branchId]) ?>">View Users</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/roles/index', 'company_id' => $branchId]) ?>">Roles</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

    </ul>
</nav>
