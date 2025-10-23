<?php
use yii\helpers\Url;

$currentRoute = Yii::$app->controller->route;
$user = Yii::$app->user;

// Get company information from session (most reliable)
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

// Helper function for permissions
function canAccess($permission, $isSuperAdmin) {
    return $isSuperAdmin || Yii::$app->user->can($permission);
}

// Helper function to check if user has any permission from an array
function canAccessAny($permissions, $isSuperAdmin) {
    if ($isSuperAdmin) return true;
    foreach ($permissions as $permission) {
        if (Yii::$app->user->can($permission)) {
            return true;
        }
    }
    return false;
}
?>

<style>
/* Sidebar menu text → White */
.sidebar .nav .nav-item .nav-link,
.sidebar .nav .nav-item .menu-title,
.sidebar .nav .nav-item .nav-link.active,
.sidebar .nav .nav-item .nav-link:hover {
    color: #ffffff !important;
}

/* Icons → White */
.sidebar .nav .nav-item .menu-icon,
.sidebar .nav .nav-item .nav-link .menu-icon {
    color: #ffffff !important;
}

/* Collapse arrows → White for both states */
.sidebar .nav .nav-item .menu-arrow,
.sidebar .nav .nav-item .nav-link .menu-arrow,
.sidebar .nav .nav-item .nav-link[aria-expanded="true"] .menu-arrow,
.sidebar .nav .nav-item .menu-arrow:before {
    color: #ffffff !important;
}

/* Rotate arrow smoothly when expanding */
.sidebar .nav .nav-link[aria-expanded="true"] .menu-arrow {
    transform: rotate(90deg);
    transition: transform 0.3s ease;
}

.sidebar .nav .nav-link[aria-expanded="false"] .menu-arrow {
    transform: rotate(0deg);
    transition: transform 0.3s ease;
}

/* Category title → White */
.sidebar .nav .nav-item.nav-category {
    color: #ffffff !important;
}

/* Remove green left bar indicators */
.sidebar .nav .nav-item::before,
.sidebar .nav .nav-link::before {
    display: none !important;
    background: none !important;
    border: none !important;
}

/* Blue hover background for links */
.sidebar .nav .nav-item .nav-link:hover {
    background-color: #0033cc !important;
    border-radius: 6px;
    transition: background-color 0.3s ease;
}

/* Company info styling */
.company-info {
    padding: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.2);
    margin-bottom: 10px;
    background: rgba(255,255,255,0.1);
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
    color: rgba(255,255,255,0.8);
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
</style>

<nav class="sidebar sidebar-offcanvas" id="sidebar" style="background: #01177cff;">
    <ul class="nav">
        <li class="nav-item nav-category">Board System Portal</li>
        
        <!-- Company Information Display -->
        <?php if (!$user->isGuest && $companyName): ?>
        <li class="nav-item">
            <div class="company-info">
                <div class="company-name">
                    <i class="mdi mdi-office-building" style="margin-right: 8px;"></i>
                    <?= htmlspecialchars($companyName) ?>
                </div>
                <div class="company-label">Active Company</div>
            </div>
        </li>
        <?php elseif (!$user->isGuest && $isSuperAdmin): ?>
        <li class="nav-item">
            <div class="company-info">
                <div class="company-name">
                    <i class="mdi mdi-shield-account" style="margin-right: 8px;"></i>
                    Super Administrator
                </div>
                <div class="company-label">System Access</div>
            </div>
        </li>
        <?php endif; ?>

        <!-- Main Dashboard - Dynamic based on user type -->
        <?php if (canAccess('dashboard.view', $isSuperAdmin)): ?>
        <li class="nav-item">
            <?php if ($isSuperAdmin): ?>
                <!-- Super Admin sees System Dashboard -->
                <a class="nav-link <?= $currentRoute == 'site/dashboard' ? 'active' : '' ?>" href="<?= Url::to(['/site/dashboard']) ?>">
                    <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                    <span class="menu-title">System Dashboard</span>
                </a>
            <?php else: ?>
                <!-- Regular users see their Company Dashboard -->
                <a class="nav-link <?= $currentRoute == 'company/dashboard' ? 'active' : '' ?>" href="<?= Url::to(['/company/dashboard', 'id' => $companyId]) ?>">
                    <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                    <span class="menu-title"><?= $companyName ? htmlspecialchars($companyName . ' Dashboard') : 'Company Dashboard' ?></span>
                </a>
            <?php endif; ?>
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
                    <?php if (canAccess('board.create', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'boards/add' ? 'active' : '' ?>" href="<?= Url::to(['/boards/add']) ?>">Add Board</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (canAccess('board.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'boards/index' ? 'active' : '' ?>" href="<?= Url::to(['/boards/index']) ?>">All Boards</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (canAccess('board-member.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'board-members/index' ? 'active' : '' ?>" href="<?= Url::to(['/board-members/index']) ?>">Board Members</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (canAccess('committee.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'committees/index' ? 'active' : '' ?>" href="<?= Url::to(['/committees/index']) ?>">Committees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'committee-members/index' ? 'active' : '' ?>" href="<?= Url::to(['/committee-members/index']) ?>">Committee Members</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>
        <?php endif; ?>

        <!-- Meeting Management -->
        <?php if (canAccess('meeting.view', $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $committeeOpen ? '' : 'collapsed' ?>" 
               data-toggle="collapse" 
               href="#committee-mgmt-collapse" 
               aria-expanded="<?= $committeeOpen ? 'true' : 'false' ?>" 
               aria-controls="committee-mgmt-collapse">
                <span class="icon-bg"><i class="mdi mdi-account-group menu-icon"></i></span>
                <span class="menu-title">Meeting Management</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse <?= $committeeOpen ?>" id="committee-mgmt-collapse">
                <ul class="nav flex-column sub-menu">
                    <?php if (canAccess('meeting.create', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'meetings/create' ? 'active' : '' ?>" href="<?= Url::to(['/meetings/create']) ?>">Schedule Meeting</a>
                    </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'meetings/index' ? 'active' : '' ?>" href="<?= Url::to(['/meetings/index']) ?>">All Meetings</a>
                    </li>
                    
                    <?php if (canAccess('reports.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'committee/reports' ? 'active' : '' ?>" href="<?= Url::to(['/committee/reports']) ?>">Committee Reports</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>
        <?php endif; ?>

        <!-- Action Items -->
        <?php if (canAccess('action.view', $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $currentRoute == 'actions/index' ? 'active' : '' ?>" href="<?= Url::to(['/actions/index']) ?>">
                <span class="icon-bg"><i class="mdi mdi-checkbox-marked-circle-outline menu-icon"></i></span>
                <span class="menu-title">Action Items</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Reports & Analytics -->
        <?php if (canAccess('reports.view', $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $reportsOpen ? '' : 'collapsed' ?>" 
               data-toggle="collapse" 
               href="#reports-collapse" 
               aria-expanded="<?= $reportsOpen ? 'true' : 'false' ?>" 
               aria-controls="reports-collapse">
                <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
                <span class="menu-title">Reports & Analytics</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse <?= $reportsOpen ?>" id="reports-collapse">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'reports/attendance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/attendance']) ?>">Attendance Reports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'reports/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/reports/resolutions']) ?>">Resolution Tracking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'reports/performance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/performance']) ?>">Committee Performance</a>
                    </li>
                    <?php if (canAccess('reports.graphical', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'reports/analytics' ? 'active' : '' ?>" href="<?= Url::to(['/reports/analytics']) ?>">Analytics Dashboard</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>
        <?php endif; ?>

        <!-- Documents Management -->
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
                    <?php if (canAccess('documents.create', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'documents/create' ? 'active' : '' ?>" href="<?= Url::to(['/documents/create']) ?>">Upload Document</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (canAccess('documents.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'documents/index' ? 'active' : '' ?>" href="<?= Url::to(['/documents/index']) ?>">View Documents</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>
        <?php endif; ?>

        <!-- User Management -->
        <?php if (canAccessAny(['user.view', 'user.create', 'role.view'], $isSuperAdmin)): ?>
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
                    <?php if (canAccess('user.create', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'users/add-user' ? 'active' : '' ?>" href="<?= Url::to(['/users/add-user']) ?>">Add User</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (canAccess('role.create', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'roles/create' ? 'active' : '' ?>" href="<?= Url::to(['/roles/create']) ?>">Create Role</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (canAccess('user.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'users/view' ? 'active' : '' ?>" href="<?= Url::to(['/users/view']) ?>">Manage Users</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if (canAccess('role.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'roles/index' ? 'active' : '' ?>" href="<?= Url::to(['/roles/index']) ?>">Manage Roles</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>
        <?php endif; ?>

        <!-- Roles & Permissions Management -->
        <?php if (canAccessAny(['role.view', 'permission.manage'], $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $currentRoute == 'rbac-web/index' ? 'active' : '' ?>" href="<?= Url::to(['/rbac-web/index']) ?>">
                <span class="icon-bg"><i class="mdi mdi-shield-key menu-icon"></i></span>
                <span class="menu-title">Roles & Permissions</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Audit Logs -->
        <?php if (canAccess('audit.view', $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $currentRoute == 'audit/index' ? 'active' : '' ?>" href="<?= Url::to(['/audit/index']) ?>">
                <span class="icon-bg"><i class="mdi mdi-history menu-icon"></i></span>
                <span class="menu-title">Audit Logs</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Settings -->
        <?php if (canAccess('settings.view', $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $currentRoute == 'settings/index' ? 'active' : '' ?>" href="<?= Url::to(['/settings/index']) ?>">
                <span class="icon-bg"><i class="mdi mdi-cog-outline"></i></span>
                <span class="menu-title">Settings</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Calendar - Always visible -->
        <?php if (canAccess('calendar.view', $isSuperAdmin)): ?>
        <li class="nav-item">
            <a class="nav-link <?= $currentRoute == 'calendar/index' ? 'active' : '' ?>" href="<?= Url::to(['/calendar/index']) ?>">
                <span class="icon-bg"><i class="mdi mdi-calendar menu-icon"></i></span>
                <span class="menu-title">Calendar</span>
            </a>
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