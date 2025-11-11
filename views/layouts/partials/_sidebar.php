<?php

use yii\helpers\Url;

$currentRoute = Yii::$app->controller->route;
$user = Yii::$app->user;

// Get company information from session
$companyId = Yii::$app->session->get('company_id');
$companyName = Yii::$app->session->get('company_name');

// Fallback: try to get from user identity
if (!$companyName && !$user->isGuest) {
    $identity = $user->identity;
    if ($identity->company_id) {
        $companyId = $identity->company_id;
        $company = \app\models\Company::findOne($companyId);
        $companyName = $company ? $company->name : null;

        // Update session for future use
        if ($companyName) {
            Yii::$app->session->set('company_name', $companyName);
        }
    }
}

// Superadmin check
$isSuperAdmin = !$user->isGuest && $user->identity->role_id == 1;

// Collapse states
$companyOpen = (strpos($currentRoute, 'company/') === 0 || strpos($currentRoute, 'department/') === 0 || strpos($currentRoute, 'branch/') === 0) ? 'show' : '';
$boardOpen = (strpos($currentRoute, 'boards/') === 0 || strpos($currentRoute, 'board-members/') === 0 || strpos($currentRoute, 'committees/') === 0 || strpos($currentRoute, 'committee-members/') === 0 || strpos($currentRoute, 'board/') === 0) ? 'show' : '';
$committeeOpen = (strpos($currentRoute, 'committee/') === 0 || strpos($currentRoute, 'meetings/') === 0) ? 'show' : '';
$documentsOpen = (strpos($currentRoute, 'documents/') === 0) ? 'show' : '';
$reportsOpen = (strpos($currentRoute, 'reports/') === 0) ? 'show' : '';
$userMgmtOpen = (strpos($currentRoute, 'users/') === 0 || strpos($currentRoute, 'roles/') === 0) ? 'show' : '';
$companyDashboardOpen = ($currentRoute == 'company/dashboard') ? 'show' : '';
$companiesOpen = (strpos($currentRoute, 'groups/') === 0 || strpos($currentRoute, 'company/index') === 0) ? 'show' : '';

// Helper function for permissions
function canAccess($permission, $isSuperAdmin)
{
    return $isSuperAdmin || Yii::$app->user->can($permission);
}

// Helper function to check if user has any permission from an array
function canAccessAny($permissions, $isSuperAdmin)
{
    if ($isSuperAdmin)
        return true;
    foreach ($permissions as $permission) {
        if (Yii::$app->user->can($permission)) {
            return true;
        }
    }
    return false;
}

// Check if user can manage company-specific data
$canManageCompanyData = $companyId; // Both super admin and regular users if they have a company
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
        <!-- <li class="nav-item nav-category">Board System Portal</li> -->

        <!-- Company Information Display -->
        <?php if (!$user->isGuest && $companyName): ?>
            <li class="nav-item">
                <div class="company-info">
                    <div class="company-name">
                        <i class="mdi mdi-office-building" style="margin-right: 8px;"></i>
                        <?= htmlspecialchars($companyName) ?>
                    </div>
                    <div class="company-label">
                        <?= $isSuperAdmin ? 'Currently Viewing' : 'Active Company' ?>
                    </div>
                </div>
            </li>
        <?php elseif (!$user->isGuest && $isSuperAdmin): ?>
            <li class="nav-item">
                <div class="company-info">
                    <div class="company-name">
                        <i class="mdi mdi-shield-account" style="margin-right: 8px;"></i>
                        Super Administrator
                    </div>
                    <div class="company-label">Full System Access</div>
                </div>
            </li>
        <?php endif; ?>

        <!-- Main Dashboard -->
        <?php if (canAccess('dashboard.view', $isSuperAdmin)): ?>
            <li class="nav-item">
                <?php if ($isSuperAdmin): ?>
                    <a class="nav-link <?= $currentRoute == 'site/dashboard' ? 'active' : '' ?>"
                        href="<?= Url::to(['/site/dashboard']) ?>">
                        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                        <span class="menu-title">System Dashboard</span>
                    </a>
                <?php else: ?>
                    <a class="nav-link <?= $currentRoute == 'company/dashboard' ? 'active' : '' ?>"
                        href="<?= Url::to(['/company/dashboard', 'id' => $companyId]) ?>">
                        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                        <span
                            class="menu-title"><?= $companyName ? htmlspecialchars($companyName . ' Dashboard') : 'Company Dashboard' ?></span>
                    </a>
                <?php endif; ?>
            </li>
        <?php endif; ?>

        <!-- COMPANIES SECTION (For both Super Admin and Regular Users) -->
        <?php if (canAccessAny(['company.view', 'company.create', 'groups.view'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $companiesOpen ? '' : 'collapsed' ?>"
                    data-toggle="collapse"
                    href="#companies-collapse"
                    aria-expanded="<?= $companiesOpen ? 'true' : 'false' ?>"
                    aria-controls="companies-collapse">
                    <span class="icon-bg"><i class="mdi mdi-office-building-multiple menu-icon"></i></span>
                    <span class="menu-title">Companies</span>
                    <i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $companiesOpen ?>" id="companies-collapse">
                    <ul class="nav flex-column sub-menu">
                        <!-- Groups -->
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'group/all-groups' ? 'active' : '' ?>"
                                href="<?= Url::to(['/group/all-groups']) ?>">
                                Groups
                            </a>
                        </li>

                        <!-- Single Companies -->
                        <li class="nav-item">
                            <a class="nav-link <?= $currentRoute == 'company/index' ? 'active' : '' ?>"
                                href="<?= Url::to(['/company/index']) ?>">
                                Single Companies
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- COMPANY MANAGEMENT (Different views for Super Admin vs Regular Users) -->

        <!-- For Regular Users: Company-Specific Management -->
        <?php if (!$isSuperAdmin && $canManageCompanyData): ?>

            <!-- Departments (Company Specific) -->
            <?php if (canAccessAny(['department.view', 'department.create'], $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentRoute, 'departments/') === 0 ? 'active' : '' ?>"
                        href="<?= Url::to(['/departments/all-departments', 'company_id' => $companyId]) ?>">
                        <span class="icon-bg"><i class="mdi mdi-domain menu-icon"></i></span>
                        <span class="menu-title">Our Departments</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- Board Management (Company Specific) -->
            <?php if (canAccessAny(['board.view', 'board.create'], $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $boardOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#board-mgmt-collapse"
                        aria-expanded="<?= $boardOpen ? 'true' : 'false' ?>" aria-controls="board-mgmt-collapse">
                        <span class="icon-bg"><i class="mdi mdi-account-group menu-icon"></i></span>
                        <span class="menu-title">Our Boards</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse <?= $boardOpen ?>" id="board-mgmt-collapse">
                        <ul class="nav flex-column sub-menu">
                            <?php if (canAccess('board.create', $isSuperAdmin)): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'boards/add' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/boards/add', 'company_id' => $companyId]) ?>">Add Board</a>
                                </li>
                            <?php endif; ?>

                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'boards/index' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/boards/index', 'company_id' => $companyId]) ?>">View Boards</a>
                            </li>

                            <?php if (canAccess('board-member.view', $isSuperAdmin)): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'board-members/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/board-members/index', 'company_id' => $companyId]) ?>">Board
                                        Members</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <!-- Committee Management (Company Specific) -->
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
                                        href="<?= Url::to(['/committees/add', 'company_id' => $companyId]) ?>">Add Committee</a>
                                </li>
                            <?php endif; ?>

                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'committees/index' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/committees/index', 'company_id' => $companyId]) ?>">View Committees</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'committee-members/index' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/committee-members/index', 'company_id' => $companyId]) ?>">Committee
                                    Members</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <!-- Meeting Management (Company Specific) -->
            <?php if (canAccessAny(['meeting.view', 'meeting.create'], $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $committeeOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                        href="#meeting-mgmt-collapse" aria-expanded="<?= $committeeOpen ? 'true' : 'false' ?>"
                        aria-controls="meeting-mgmt-collapse">
                        <span class="icon-bg"><i class="mdi mdi-calendar-multiple menu-icon"></i></span>
                        <span class="menu-title">Our Meetings</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse <?= $committeeOpen ?>" id="meeting-mgmt-collapse">
                        <ul class="nav flex-column sub-menu">
                            <?php if (canAccess('meeting.create', $isSuperAdmin)): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'meetings/create' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/meetings/create', 'company_id' => $companyId]) ?>">Schedule Meeting</a>
                                </li>
                            <?php endif; ?>

                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'meetings/index' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/meetings/index', 'company_id' => $companyId]) ?>">View Meetings</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <!-- Action Items (Company Specific) -->
            <?php if (canAccess('action.view', $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'action-items/index' ? 'active' : '' ?>" href="<?= Url::to(['/action-items/index', 'company_id' => $companyId]) ?>">
                        <span class="icon-bg"><i class="mdi mdi-checkbox-marked-circle-outline menu-icon"></i></span>
                        <span class="menu-title">Action Items</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- Documents (Company Specific) -->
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
                                    <a class="nav-link <?= $currentRoute == 'documents/create' ? 'active' : '' ?>" href="<?= Url::to(['/documents/create', 'company_id' => $companyId]) ?>">Upload Document</a>
                                </li>
                            <?php endif; ?>

                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'documents/index' ? 'active' : '' ?>" href="<?= Url::to(['/documents/index', 'company_id' => $companyId]) ?>">View Documents</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <!-- Reports (Company Specific) -->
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
                                <a class="nav-link <?= $currentRoute == 'reports/attendance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/attendance', 'company_id' => $companyId]) ?>">Attendance</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'reports/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/reports/resolutions', 'company_id' => $companyId]) ?>">Resolutions</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'reports/performance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/performance', 'company_id' => $companyId]) ?>">Performance</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <!-- Calendar (Company Specific) -->
            <?php if (canAccess('calendar.view', $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'calendar/index' ? 'active' : '' ?>" href="<?= Url::to(['/calendar/index', 'company_id' => $companyId]) ?>">
                        <span class="icon-bg"><i class="mdi mdi-calendar menu-icon"></i></span>
                        <span class="menu-title">Our Calendar</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- User Management (Company Specific) -->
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
                                        href="<?= Url::to(['/users/create', 'company_id' => $companyId]) ?>">
                                        Add User
                                    </a>
                                </li>
                            <?php endif; ?>

                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'users/index' ? 'active' : '' ?>"
                                    href="<?= Url::to(['/users/index', 'company_id' => $companyId]) ?>">
                                    View Users
                                </a>
                            </li>

                            <?php if (canAccess('role.view', $isSuperAdmin)): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'roles/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/roles/index', 'company_id' => $companyId]) ?>">
                                        Manage Roles
                                    </a>
                                </li>


                            <?php endif; ?>
                            <?php if (canAccess('role.view', $isSuperAdmin)): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'rbac-web/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/roles/index', 'company_id' => $companyId]) ?>">
                                        Roles $ Permission
                                    </a>
                                </li>


                            <?php endif; ?>

                        </ul>
                    </div>
                </li>
            <?php endif; ?>
            <?php if (!$isSuperAdmin && $canManageCompanyData && canAccessAny(['planning-tool.view', 'planning-tool.create'], $isSuperAdmin)): ?>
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
                                    <a class="nav-link <?= $currentRoute == 'planning-tools/add' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/create', 'company_id' => $companyId]) ?>">Add Planning Tool</a>
                                </li>
                            <?php endif; ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'planning-tools/all' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/index', 'company_id' => $companyId]) ?>">View Planning Tools</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>



        <?php endif; ?> <!-- End Regular User Section -->

        <!-- FOR SUPER ADMIN: Global Management Views -->
        <?php if ($isSuperAdmin): ?>

            <!-- OLD COMPANY MANAGEMENT - COMMENTED OUT -->
            <?php /*
            <?php if (canAccessAny(['company.view', 'company.create'], $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $companyOpen ? '' : 'collapsed' ?>"
                        data-toggle="collapse"
                        href="#company-mgmt-collapse"
                        aria-expanded="<?= $companyOpen ? 'true' : 'false' ?>"
                        aria-controls="company-mgmt-collapse">
                        <span class="icon-bg"><i class="mdi mdi-office-building-multiple menu-icon"></i></span>
                        <span class="menu-title">Companies</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse <?= $companyOpen ?>" id="company-mgmt-collapse">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'company/add-choice' ? 'active' : '' ?>" href="<?= Url::to(['/company/add-choice']) ?>">Add Company</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'company/all-companies-menu' ? 'active' : '' ?>" href="<?= Url::to(['/company/all-companies-menu']) ?>">All Companies</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>
            */ ?>

            <!-- Global Boards View (Super Admin - All Boards) -->
            <?php if (canAccessAny(['board.view', 'board.create'], $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $boardOpen ? '' : 'collapsed' ?>"
                        data-toggle="collapse"
                        href="#board-mgmt-collapse"
                        aria-expanded="<?= $boardOpen ? 'true' : 'false' ?>"
                        aria-controls="board-mgmt-collapse">
                        <span class="icon-bg"><i class="mdi mdi-account-group menu-icon"></i></span>
                        <span class="menu-title">Boards</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse <?= $boardOpen ?>" id="board-mgmt-collapse">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'boards/add' ? 'active' : '' ?>" href="<?= Url::to(['/boards/add']) ?>">Add Board</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'boards/index' ? 'active' : '' ?>" href="<?= Url::to(['/boards/index']) ?>">All Boards</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'board-members/index' ? 'active' : '' ?>" href="<?= Url::to(['/board-members/index']) ?>">Board Members</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <!-- Global Committees View (Super Admin - All Committees) -->
            <?php if (canAccessAny(['committee.view', 'committee.create'], $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $committeeOpen ? '' : 'collapsed' ?>"
                        data-toggle="collapse"
                        href="#committee-mgmt-collapse"
                        aria-expanded="<?= $committeeOpen ? 'true' : 'false' ?>"
                        aria-controls="committee-mgmt-collapse">
                        <span class="icon-bg"><i class="mdi mdi-account-multiple menu-icon"></i></span>
                        <span class="menu-title">Committees</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse <?= $committeeOpen ?>" id="committee-mgmt-collapse">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'committees/create' ? 'active' : '' ?>" href="<?= Url::to(['/committees/create']) ?>">Add Committee</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'committees/index' ? 'active' : '' ?>" href="<?= Url::to(['/committees/index']) ?>">All Committees</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'committee-members/index' ? 'active' : '' ?>" href="<?= Url::to(['/committee-members/index']) ?>">Committee Members</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <!-- Global Meetings View (Super Admin - All Meetings) -->
            <?php if (canAccessAny(['meeting.view', 'meeting.create'], $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $committeeOpen ? '' : 'collapsed' ?>"
                        data-toggle="collapse"
                        href="#meeting-mgmt-collapse"
                        aria-expanded="<?= $committeeOpen ? 'true' : 'false' ?>"
                        aria-controls="meeting-mgmt-collapse">
                        <span class="icon-bg"><i class="mdi mdi-calendar-multiple menu-icon"></i></span>
                        <span class="menu-title">Meetings</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse <?= $committeeOpen ?>" id="meeting-mgmt-collapse">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'meetings/create' ? 'active' : '' ?>" href="<?= Url::to(['/meetings/create']) ?>">Schedule Meeting</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'meetings/index' ? 'active' : '' ?>" href="<?= Url::to(['/meetings/index']) ?>">All Meetings</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <!-- Global Action Items (Super Admin - All Actions) -->
            <?php if (canAccess('action.view', $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'actions/index' ? 'active' : '' ?>" href="<?= Url::to(['/actions/index']) ?>">
                        <span class="icon-bg"><i class="mdi mdi-checkbox-marked-circle-outline menu-icon"></i></span>
                        <span class="menu-title">Action Items</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- Global Documents (Super Admin - All Documents) -->
            <?php if (canAccessAny(['documents.view', 'documents.create'], $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $documentsOpen ? '' : 'collapsed' ?>"
                        data-toggle="collapse"
                        href="#documents-collapse"
                        aria-expanded="<?= $documentsOpen ? 'true' : 'false' ?>"
                        aria-controls="documents-collapse">
                        <span class="icon-bg"><i class="mdi mdi-folder-multiple menu-icon"></i></span>
                        <span class="menu-title">Documents</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse <?= $documentsOpen ?>" id="documents-collapse">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'documents/create' ? 'active' : '' ?>" href="<?= Url::to(['/documents/create']) ?>">Upload Document</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'documents/index' ? 'active' : '' ?>" href="<?= Url::to(['/documents/index']) ?>">All Documents</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <!-- Global Reports (Super Admin - All Reports) -->
            <?php if (canAccess('reports.view', $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $reportsOpen ? '' : 'collapsed' ?>"
                        data-toggle="collapse"
                        href="#reports-collapse"
                        aria-expanded="<?= $reportsOpen ? 'true' : 'false' ?>"
                        aria-controls="reports-collapse">
                        <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
                        <span class="menu-title">Reports</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse <?= $reportsOpen ?>" id="reports-collapse">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'reports/attendance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/attendance']) ?>">Attendance</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'reports/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/reports/resolutions']) ?>">Resolutions</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'reports/performance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/performance']) ?>">Performance</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>
            <?php if ($isSuperAdmin && canAccessAny(['planning-tool.view', 'planning-tool.create'], $isSuperAdmin)): ?>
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
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'planning-tools/add-tool.php' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/add-tool']) ?>">Add Planning Tool</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'planning-tools/all-tools' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/all-tools']) ?>">All Planning Tools</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>


            <!-- Global Calendar (Super Admin - All Events) -->
            <?php if (canAccess('calendar.view', $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'calendar/index' ? 'active' : '' ?>" href="https://calendar.google.com/calendar/u/0/r" target="_blank" onclick="trackGoogleCalendarClick()">
                        <span class="icon-bg"><i class="mdi mdi-calendar menu-icon"></i></span>
                        <span class="menu-title">Calendar</span>
                    </a>
                </li>
            <?php endif; ?>

        <?php endif; ?> <!-- End Super Admin Section -->

        <!-- SYSTEM MANAGEMENT (Super Admin Only) -->
        <?php if ($isSuperAdmin): ?>


            <!-- Roles & Permissions Management -->
            <?php if (canAccessAny(['role.view', 'permission.manage', 'rbac.manage'], $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentRoute, 'rbac') === 0 || strpos($currentRoute, 'roles/') === 0 || strpos($currentRoute, 'permissions/') === 0 ? 'active' : '' ?>"
                        href="<?= Url::to(['/rbac-web/index']) ?>">
                        <span class="icon-bg"><i class="mdi mdi-shield-key menu-icon"></i></span>
                        <span class="menu-title">Roles & Permissions</span>
                    </a>
                </li>
            <?php endif; ?>
            <!-- User Management -->
            <?php if (canAccessAny(['user.view', 'user.create'], $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $userMgmtOpen ? '' : 'collapsed' ?>"
                        data-toggle="collapse"
                        href="#user-mgmt-collapse"
                        aria-expanded="<?= $userMgmtOpen ? 'true' : 'false' ?>"
                        aria-controls="user-mgmt-collapse">
                        <span class="icon-bg"><i class="mdi mdi-account-settings menu-icon"></i></span>
                        <span class="menu-title">User Management</span>
                        <i class="menu-arrow"></i>
                    </a>
                    <div class="collapse <?= $userMgmtOpen ?>" id="user-mgmt-collapse">
                        <ul class="nav flex-column sub-menu">
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'users/add-user' ? 'active' : '' ?>" href="<?= Url::to(['/users/add-user']) ?>">Add User</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'users/all-users' ? 'active' : '' ?>" href="<?= Url::to(['/users/all-users']) ?>">All Users</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

            <!-- System Settings -->
            <?php if (canAccess('settings.view', $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'settings/index' ? 'active' : '' ?>" href="<?= Url::to(['#']) ?>">
                        <span class="icon-bg"><i class="mdi mdi-cog-outline"></i></span>
                        <span class="menu-title">System Settings</span>
                    </a>
                </li>
            <?php endif; ?>

            <!-- Audit Logs -->
            <?php if (canAccess('audit.view', $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'audit/index' ? 'active' : '' ?>" href="<?= Url::to(['#']) ?>">
                        <span class="icon-bg"><i class="mdi mdi-history menu-icon"></i></span>
                        <span class="menu-title">Audit Logs</span>
                    </a>
                </li>
            <?php endif; ?>

        <?php endif; ?> <!-- End System Management -->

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