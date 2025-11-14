<?php

use yii\helpers\Url;
use app\models\Company;
use app\components\UserAccessHelper;

$currentEntity = UserAccessHelper::getCurrentEntityLabel(Yii::$app->user);
$currentRoute = Yii::$app->controller->route;
$user = Yii::$app->user;

// Get branch info (which uses the company model)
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

        <!-- User Management (Branch Specific) -->
        <?php if (canAccessAny(['user.view', 'user.create', 'role.view', 'role.assign', 'permission.manage', 'rbac.manage'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $userMgmtOpen ? '' : 'collapsed' ?>"
                    data-toggle="collapse"
                    href="#user-mgmt-collapse"
                    aria-expanded="<?= $userMgmtOpen ? 'true' : 'false' ?>"
                    aria-controls="user-mgmt-collapse">
                    <span class="icon-bg"><i class="mdi mdi-account-cog menu-icon"></i></span>
                    <span class="menu-title">User Management</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $userMgmtOpen ?>" id="user-mgmt-collapse">
                    <ul class="nav flex-column sub-menu">

                        <?php if (canAccess('user.create', $isSuperAdmin)): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'users/create' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/users/create', 'company_id' => $branchId]) ?>">
                                    Add User
                                </a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'users/index' ? 'active' : '' ?>"
                                href="<?= Url::to(['/users/index', 'company_id' => $branchId]) ?>">
                                View Users
                            </a>
                        </li>

                        <?php if (canAccess('role.view', $isSuperAdmin)): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'roles/index' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/roles/index', 'company_id' => $branchId]) ?>">
                                    Manage Roles
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if (canAccess('role.view', $isSuperAdmin)): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'rbac-web/index' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/roles/index', 'company_id' => $branchId]) ?>">
                                    Roles & Permission
                                </a>
                            </li>
                        <?php endif; ?>

                    </ul>
                </div>
            </li>
        <?php endif; ?>


        <!-- Departments -->
        <?php if (canAccessAny(['department.view', 'department.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= (strpos($currentRoute, 'departments/') === 0) ? 'active' : '' ?>"
                    href="<?= Url::to(['/departments/branch-departments', 'company_id' => $branchId]) ?>">
                    <span class="icon-bg"><i class="mdi mdi-domain menu-icon"></i></span>
                    <span class="menu-title"> Our Departments</span>
                </a>
            </li>
        <?php endif; ?>

        <!-- Boards -->
        <!-- < ?php if (canAccessAny(['board.view', 'board.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link < ?= $boardOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#board-collapse" aria-expanded="< ?= $boardOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-account-group menu-icon"></i></span>
                    <span class="menu-title">Boards</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse < ?= $boardOpen ?>" id="board-collapse">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="< ?= Url::to(['/boards/add', 'company_id' => $branchId]) ?>">Add Board</a></li>
                        <li class="nav-item"><a class="nav-link" href="< ?= Url::to(['/boards/index', 'company_id' => $branchId]) ?>">View Boards</a></li>
                    </ul>
                </div>
            </li>
        < ?php endif; ?> -->

        <!-- Committees -->
        <?php if (canAccessAny(['committee.view', 'committee.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $committeeOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                    href="#committee-mgmt-collapse" aria-expanded="<?= $committeeOpen ? 'true' : 'false' ?>"
                    aria-controls="committee-mgmt-collapse">
                    <span class="icon-bg"><i class="mdi mdi-account-multiple menu-icon"></i></span>
                    <span class="menu-title">Our Committees</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $committeeOpen ?>" id="committee-mgmt-collapse">
                    <ul class="nav flex-column sub-menu">
                        <?php if (canAccess('committee.create', $isSuperAdmin)): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'committees/add' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/committees/add', 'company_id' => $branchId]) ?>">Add Committee</a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'committees/index' ? 'active' : '' ?>"
                                href="<?= Url::to(['/committees/index', 'company_id' => $branchId]) ?>">View Committees</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'committee-members/index' ? 'active' : '' ?>"
                                href="<?= Url::to(['/committee-members/index', 'company_id' => $branchId]) ?>">Committee Members</a>
                        </li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>


        <!-- Documents (Branch Specific) -->
        <?php if (canAccessAny(['documents.view', 'documents.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $documentsOpen ? '' : 'collapsed' ?>"
                    data-toggle="collapse"
                    href="#documents-collapse"
                    aria-expanded="<?= $documentsOpen ? 'true' : 'false' ?>"
                    aria-controls="documents-collapse">
                    <span class="icon-bg"><i class="mdi mdi-folder-multiple menu-icon"></i></span>
                    <span class="menu-title">Our Documents</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $documentsOpen ?>" id="documents-collapse">
                    <ul class="nav flex-column sub-menu">
                        <?php if (canAccess('documents.create', $isSuperAdmin)): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'documents/create' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/documents/create', 'company_id' => $branchId]) ?>">Upload Document</a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'documents/index' ? 'active' : '' ?>"
                                href="<?= Url::to(['/documents/index', 'company_id' => $branchId]) ?>">View Documents</a>
                        </li>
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

        <!-- Calendar (Branch Specific) -->
        <?php if (canAccess('calendar.view', $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $currentRoute == 'calendar/index' ? 'active' : '' ?>"
                    href="<?= Url::to(['/calendar/index', 'company_id' => $branchId]) ?>">
                    <span class="icon-bg"><i class="mdi mdi-calendar menu-icon"></i></span>
                    <span class="menu-title">Our Calendar</span>
                </a>
            </li>
        <?php endif; ?>

        <!-- Reports (Branch Specific) -->
        <?php if (canAccess('reports.view', $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $reportsOpen ? '' : 'collapsed' ?>"
                    data-toggle="collapse"
                    href="#reports-collapse"
                    aria-expanded="<?= $reportsOpen ? 'true' : 'false' ?>"
                    aria-controls="reports-collapse">
                    <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
                    <span class="menu-title">Our Reports</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $reportsOpen ?>" id="reports-collapse">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'reports/attendance' ? 'active' : '' ?>"
                                href="<?= Url::to(['/reports/attendance', 'company_id' => $branchId]) ?>">Attendance</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'reports/resolutions' ? 'active' : '' ?>"
                                href="<?= Url::to(['/reports/resolutions', 'company_id' => $branchId]) ?>">Resolutions</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'reports/performance' ? 'active' : '' ?>"
                                href="<?= Url::to(['/reports/performance', 'company_id' => $branchId]) ?>">Performance</a>
                        </li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- Action Items (Branch Specific) -->
        <?php if (canAccess('action.view', $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $currentRoute == 'action-items/index' ? 'active' : '' ?>"
                    href="<?= Url::to(['/action-items/index', 'company_id' => $branchId]) ?>">
                    <span class="icon-bg"><i class="mdi mdi-checkbox-marked-circle-outline menu-icon"></i></span>
                    <span class="menu-title">Action Items</span>
                </a>
            </li>
        <?php endif; ?>

        <!-- Planning Tools (Branch Specific) -->
        <?php if (!$isSuperAdmin && canAccessAny(['planning-tool.view', 'planning-tool.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= strpos($currentRoute, 'planning-tools/') === 0 ? 'active' : 'collapsed' ?>"
                    data-toggle="collapse"
                    href="#planning-tools-collapse"
                    aria-expanded="<?= strpos($currentRoute, 'planning-tools/') === 0 ? 'true' : 'false' ?>"
                    aria-controls="planning-tools-collapse">
                    <span class="icon-bg"><i class="mdi mdi-calendar-check menu-icon"></i></span>
                    <span class="menu-title">Planning Tools</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= strpos($currentRoute, 'planning-tools/') === 0 ? 'show' : '' ?>" id="planning-tools-collapse">
                    <ul class="nav flex-column sub-menu">
                        <?php if (canAccess('planning-tool.create', $isSuperAdmin)): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'planning-tools/add' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/planning-tools/create', 'company_id' => $branchId]) ?>">
                                    Add Planning Tool
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'planning-tools/all' ? 'active' : '' ?>"
                                href="<?= Url::to(['/planning-tools/index', 'company_id' => $branchId]) ?>">
                                View Planning Tools
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

    </ul>
</nav>