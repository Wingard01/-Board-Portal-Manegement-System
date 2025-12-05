<?php
use yii\helpers\Url;

$currentRoute = Yii::$app->controller->route;
$user = Yii::$app->user;
$request = Yii::$app->request;

// Get current user's identity and organizational context
$userIdentity = !$user->isGuest ? $user->identity : null;
$isSuperAdmin = !$user->isGuest && $userIdentity->role_id == 1;

// Initialize variables
$groupId = null;
$groupName = null;
$companyId = null;
$companyName = null;
$companyType = null;
$subsidiaryId = null;
$subsidiaryName = null;
$branchId = null;
$branchName = null;

// Get organizational information from session first
$groupId = Yii::$app->session->get('group_id');
$groupName = Yii::$app->session->get('group_name');
$companyId = Yii::$app->session->get('company_id');
$companyName = Yii::$app->session->get('company_name');
$companyType = Yii::$app->session->get('company_type');
$subsidiaryId = Yii::$app->session->get('subsidiary_id');
$subsidiaryName = Yii::$app->session->get('subsidiary_name');
$branchId = Yii::$app->session->get('branch_id');
$branchName = Yii::$app->session->get('branch_name');

// Get IDs from URL parameters
$currentSubsidiaryId = $request->get('subsidiary_id') ?: ($request->get('id') && strpos($currentRoute, 'subsidiary/') === 0 ? $request->get('id') : null);
$currentBranchId = $request->get('branch_id') ?: ($request->get('id') && strpos($currentRoute, 'branch/') === 0 ? $request->get('id') : null);
$currentGroupId = $request->get('group_id') ?: ($request->get('id') && strpos($currentRoute, 'group-company/') === 0 ? $request->get('id') : null);
$currentCompanyId = $request->get('company_id') ?: ($request->get('id') && strpos($currentRoute, 'company/') === 0 ? $request->get('id') : null);

// Update IDs from URL if provided
if ($currentSubsidiaryId) {
    $subsidiaryId = $currentSubsidiaryId;
    Yii::$app->session->set('subsidiary_id', $subsidiaryId);
}

if ($currentBranchId) {
    $branchId = $currentBranchId;
    Yii::$app->session->set('branch_id', $branchId);
}

if ($currentGroupId) {
    $groupId = $currentGroupId;
    Yii::$app->session->set('group_id', $groupId);
}

if ($currentCompanyId) {
    $companyId = $currentCompanyId;
    Yii::$app->session->set('company_id', $companyId);
}

// IMPROVED DATA FETCHING: Always fetch fresh data when we have IDs but missing names
if ($groupId && !$groupName) {
    try {
        $group = \app\models\Group_Company::findOne($groupId);
        if ($group) {
            $groupName = $group->name;
            Yii::$app->session->set('group_name', $groupName);
        } else {
            Yii::$app->session->remove('group_name');
            Yii::$app->session->remove('group_id');
            $groupId = null;
        }
    } catch (\Exception $e) {
        Yii::error("Error fetching group: " . $e->getMessage());
    }
}

if ($companyId && !$companyName) {
    try {
        $company = \app\models\Company::findOne($companyId);
        if ($company) {
            $companyName = $company->name;
            $companyType = $company->type;
            Yii::$app->session->set('company_name', $companyName);
            Yii::$app->session->set('company_type', $companyType);
            
            // Also get group information from the company if not set
            if (!$groupId && $company->group_id) {
                $groupId = $company->group_id;
                $group = \app\models\Group_Company::findOne($groupId);
                $groupName = $group ? $group->name : null;
                if ($groupName) {
                    Yii::$app->session->set('group_name', $groupName);
                    Yii::$app->session->set('group_id', $groupId);
                }
            }
        } else {
            Yii::$app->session->remove('company_name');
            Yii::$app->session->remove('company_id');
            Yii::$app->session->remove('company_type');
            $companyId = null;
        }
    } catch (\Exception $e) {
        Yii::error("Error fetching company: " . $e->getMessage());
    }
}

if ($subsidiaryId && !$subsidiaryName) {
    try {
        $subsidiary = \app\models\Subsidiary::findOne($subsidiaryId);
        if ($subsidiary) {
            $subsidiaryName = $subsidiary->name;
            Yii::$app->session->set('subsidiary_name', $subsidiaryName);
            
            // Also get company and group information from the subsidiary
            if (!$companyId && $subsidiary->company_id) {
                $companyId = $subsidiary->company_id;
                $company = \app\models\Company::findOne($companyId);
                $companyName = $company ? $company->name : null;
                $companyType = $company ? $company->type : null;
                
                if ($companyName) {
                    Yii::$app->session->set('company_name', $companyName);
                    Yii::$app->session->set('company_id', $companyId);
                    Yii::$app->session->set('company_type', $companyType);
                    
                    // Get group from company
                    if (!$groupId && $company->group_id) {
                        $groupId = $company->group_id;
                        $group = \app\models\Group_Company::findOne($groupId);
                        $groupName = $group ? $group->name : null;
                        
                        if ($groupName) {
                            Yii::$app->session->set('group_name', $groupName);
                            Yii::$app->session->set('group_id', $groupId);
                        }
                    }
                }
            }
        } else {
            Yii::$app->session->remove('subsidiary_name');
            Yii::$app->session->remove('subsidiary_id');
            $subsidiaryId = null;
        }
    } catch (\Exception $e) {
        Yii::error("Error fetching subsidiary: " . $e->getMessage());
    }
}

if ($branchId && !$branchName) {
    try {
        $branch = \app\models\Branch::findOne($branchId);
        if ($branch) {
            $branchName = $branch->name;
            Yii::$app->session->set('branch_name', $branchName);
            
            // Also get company and group information from the branch
            if (!$companyId && $branch->company_id) {
                $companyId = $branch->company_id;
                $company = \app\models\Company::findOne($companyId);
                $companyName = $company ? $company->name : null;
                $companyType = $company ? $company->type : null;
                
                if ($companyName) {
                    Yii::$app->session->set('company_name', $companyName);
                    Yii::$app->session->set('company_id', $companyId);
                    Yii::$app->session->set('company_type', $companyType);
                    
                    // Get group from company
                    if (!$groupId && $company->group_id) {
                        $groupId = $company->group_id;
                        $group = \app\models\Group_Company::findOne($groupId);
                        $groupName = $group ? $group->name : null;
                        
                        if ($groupName) {
                            Yii::$app->session->set('group_name', $groupName);
                            Yii::$app->session->set('group_id', $groupId);
                        }
                    }
                }
            }
        } else {
            Yii::$app->session->remove('branch_name');
            Yii::$app->session->remove('branch_id');
            $branchId = null;
        }
    } catch (\Exception $e) {
        Yii::error("Error fetching branch: " . $e->getMessage());
    }
}

// For non-superadmin users, get their organizational context from their identity as fallback
if (!$isSuperAdmin && $userIdentity && (!$companyId || !$groupId)) {
    try {
        // Get company from user identity
        if (property_exists($userIdentity, 'company_id') && $userIdentity->company_id && !$companyId) {
            $companyId = $userIdentity->company_id;
            $company = \app\models\Company::findOne($companyId);
            if ($company) {
                $companyName = $company->name;
                $companyType = $company->type;
                Yii::$app->session->set('company_id', $companyId);
                Yii::$app->session->set('company_name', $companyName);
                Yii::$app->session->set('company_type', $companyType);
                
                // Get group from company
                if (!$groupId && $company->group_id) {
                    $groupId = $company->group_id;
                    $group = \app\models\Group_Company::findOne($groupId);
                    $groupName = $group ? $group->name : null;
                    if ($groupName) {
                        Yii::$app->session->set('group_id', $groupId);
                        Yii::$app->session->set('group_name', $groupName);
                    }
                }
            }
        }
        
        // Get group directly from user identity if available
        if (property_exists($userIdentity, 'group_id') && $userIdentity->group_id && !$groupId) {
            $groupId = $userIdentity->group_id;
            $group = \app\models\Group_Company::findOne($groupId);
            $groupName = $group ? $group->name : null;
            if ($groupName) {
                Yii::$app->session->set('group_id', $groupId);
                Yii::$app->session->set('group_name', $groupName);
            }
        }
        
        // Get subsidiary from user identity if available
        if (property_exists($userIdentity, 'subsidiary_id') && $userIdentity->subsidiary_id && !$subsidiaryId) {
            $subsidiaryId = $userIdentity->subsidiary_id;
            $subsidiary = \app\models\Subsidiary::findOne($subsidiaryId);
            $subsidiaryName = $subsidiary ? $subsidiary->name : null;
            if ($subsidiaryName) {
                Yii::$app->session->set('subsidiary_id', $subsidiaryId);
                Yii::$app->session->set('subsidiary_name', $subsidiaryName);
            }
        }
        
        // Get branch from user identity if available
        if (property_exists($userIdentity, 'branch_id') && $userIdentity->branch_id && !$branchId) {
            $branchId = $userIdentity->branch_id;
            $branch = \app\models\Branch::findOne($branchId);
            $branchName = $branch ? $branch->name : null;
            if ($branchName) {
                Yii::$app->session->set('branch_id', $branchId);
                Yii::$app->session->set('branch_name', $branchName);
            }
        }
        
    } catch (\Exception $e) {
        Yii::error("Error fetching organizational context from user identity: " . $e->getMessage());
    }
}

// IMPROVED CONTEXT DETECTION
$hasGroupInUrl = $request->get('group_id') || (strpos($currentRoute, 'group-company/') === 0 && $request->get('id'));
$hasCompanyInUrl = $request->get('company_id') || (strpos($currentRoute, 'company/') === 0 && $request->get('id'));
$hasSubsidiaryInUrl = $request->get('subsidiary_id') || (strpos($currentRoute, 'subsidiary/') === 0 && $request->get('id'));
$hasBranchInUrl = $request->get('branch_id') || (strpos($currentRoute, 'branch/') === 0 && $request->get('id'));

// For superadmin, determine context based on URL and available data
if ($isSuperAdmin) {
    $isGroupContext = $hasGroupInUrl || (!empty($groupId) && (strpos($currentRoute, 'group-company/') === 0));
    $isCompanyContext = $hasCompanyInUrl || (!empty($companyId) && (strpos($currentRoute, 'company/') === 0));
    $isSubsidiaryContext = $hasSubsidiaryInUrl || (!empty($subsidiaryId) && (strpos($currentRoute, 'subsidiary/') === 0));
    $isBranchContext = $hasBranchInUrl || (!empty($branchId) && (strpos($currentRoute, 'branch/') === 0));
    
    // Superadmin can see all contexts if they have the data
    $showAllContexts = $isSuperAdmin && ($groupId || $companyId || $subsidiaryId || $branchId);
} else {
    // For non-superadmin users, determine context based on available data
    $isBranchContext = !empty($branchId);
    $isSubsidiaryContext = !empty($subsidiaryId) && !$isBranchContext;
    $isCompanyContext = !empty($companyId) && !$isSubsidiaryContext && !$isBranchContext;
    $isGroupContext = !empty($groupId) && !$isCompanyContext && !$isSubsidiaryContext && !$isBranchContext;
    $showAllContexts = false;
}

// SESSION CLEANUP: Clear stale session data based on current route
if (strpos($currentRoute, 'group-company/') === 0 && !$hasGroupInUrl) {
    Yii::$app->session->remove('group_name');
    Yii::$app->session->remove('group_id');
    $groupId = null;
    $groupName = null;
}

if (strpos($currentRoute, 'subsidiary/') === 0 && !$hasSubsidiaryInUrl) {
    Yii::$app->session->remove('subsidiary_name');
    Yii::$app->session->remove('subsidiary_id');
    $subsidiaryId = null;
    $subsidiaryName = null;
}

if (strpos($currentRoute, 'branch/') === 0 && !$hasBranchInUrl) {
    Yii::$app->session->remove('branch_name');
    Yii::$app->session->remove('branch_id');
    $branchId = null;
    $branchName = null;
}

// Collapse states
$groupOpen = (strpos($currentRoute, 'group-company/') === 0) ? 'show' : '';
$companyOpen = (strpos($currentRoute, 'company/') === 0 || strpos($currentRoute, 'department/') === 0 || strpos($currentRoute, 'branch/') === 0) ? 'show' : '';
$subsidiaryOpen = (strpos($currentRoute, 'subsidiary/') === 0) ? 'show' : '';
$branchOpen = (strpos($currentRoute, 'branch/') === 0) ? 'show' : '';
$boardOpen = (strpos($currentRoute, 'boards/') === 0 || strpos($currentRoute, 'board-members/') === 0 || strpos($currentRoute, 'committees/') === 0 || strpos($currentRoute, 'committee-members/') === 0 || strpos($currentRoute, 'board/') === 0) ? 'show' : '';
$committeeOpen = (strpos($currentRoute, 'committee/') === 0 || strpos($currentRoute, 'meetings/') === 0) ? 'show' : '';
$meetingOpen = (strpos($currentRoute, 'meetings/') === 0) ? 'show' : '';
$documentsOpen = (strpos($currentRoute, 'documents/') === 0) ? 'show' : '';
$reportsOpen = (strpos($currentRoute, 'reports/') === 0) ? 'show' : '';
$userMgmtOpen = (strpos($currentRoute, 'users/') === 0 || strpos($currentRoute, 'roles/') === 0) ? 'show' : '';
$groupDashboardOpen = ($currentRoute == 'group-company/dashboard') ? 'show' : '';
$companyDashboardOpen = ($currentRoute == 'company/dashboard') ? 'show' : '';
$subsidiaryDashboardOpen = ($currentRoute == 'subsidiary/dashboard') ? 'show' : '';
$branchDashboardOpen = ($currentRoute == 'branch/dashboard') ? 'show' : '';
$planningToolsOpen = (strpos($currentRoute, 'planning-tools/') === 0) ? 'show' : '';

function canAccess($permission, $isSuperAdmin)
{
    return $isSuperAdmin || Yii::$app->user->can($permission);
}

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

// Get the correct ID for each context
$currentGroupId = $groupId;
$currentCompanyId = $companyId;
$currentSubsidiaryId = $subsidiaryId;
$currentBranchId = $branchId;

// Check if user can manage company-specific data
$canManageCompanyData = $companyId; // Both super admin and regular users if they have a company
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

    .org-info {
        padding: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 10px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        margin: 10px 15px;
    }

    .org-name {
        color: #ffffff;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .org-label {
        color: rgba(255, 255, 255, 0.8);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .nav-link.disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .superadmin-section {
        border-left: 3px solid #ffeb3b;
        margin: 10px 0;
    }
    
    .superadmin-section-title {
        color: #ffeb3b !important;
        font-weight: bold;
    }
</style>

<nav class="sidebar sidebar-offcanvas" id="sidebar" style="background: #0953b4ff;">
    <ul class="nav">
        <!-- Header Information Display -->
        <?php if (!$user->isGuest): ?>
            <?php if ($isBranchContext && $branchName): ?>
                <!-- Branch Header -->
                <li class="nav-item">
                    <div class="org-info">
                        <div class="org-name">
                            <i class="mdi mdi-home-city-outline" style="margin-right: 8px;"></i>
                            <?= htmlspecialchars($branchName) ?>
                        </div>
                        <div class="org-label">Your Branch</div>
                    </div>
                </li>
            <?php elseif ($isSubsidiaryContext && $subsidiaryName): ?>
                <!-- Subsidiary Header -->
                <li class="nav-item">
                    <div class="org-info">
                        <div class="org-name">
                            <i class="mdi mdi-office-building-outline" style="margin-right: 8px;"></i>
                            <?= htmlspecialchars($subsidiaryName) ?>
                        </div>
                        <div class="org-label">Your Subsidiary</div>
                    </div>
                </li>
            <?php elseif ($isCompanyContext && $companyName): ?>
                <!-- Company Header -->
                <li class="nav-item">
                    <div class="org-info">
                        <div class="org-name">
                            <i class="mdi mdi-office-building" style="margin-right: 8px;"></i>
                            <?= htmlspecialchars($companyName) ?>
                        </div>
                        <div class="org-label">
                            <?= htmlspecialchars(ucfirst($companyType ?: 'Company')) ?> 
                            <?= $groupName ? ' - ' . htmlspecialchars($groupName) : '' ?>
                        </div>
                    </div>
                </li>
            <?php elseif ($isGroupContext && $groupName): ?>
                <!-- Group Company Header -->
                <li class="nav-item">
                    <div class="org-info">
                        <div class="org-name">
                            <i class="mdi mdi-office-building-multiple" style="margin-right: 8px;"></i>
                            <?= htmlspecialchars($groupName) ?>
                        </div>
                        <div class="org-label">Your Group Company</div>
                    </div>
                </li>
            <?php elseif ($isSuperAdmin): ?>
                <!-- Super Admin Header -->
                <li class="nav-item">
                    <div class="org-info">
                        <div class="org-name">
                            <i class="mdi mdi-shield-account" style="margin-right: 8px;"></i>
                            Super Administrator
                        </div>
                        <div class="org-label">Full System Access</div>
                    </div>
                </li>
            <?php else: ?>
                <!-- No Context Available -->
                <li class="nav-item">
                    <div class="org-info">
                        <div class="org-name">
                            <i class="mdi mdi-alert-circle-outline" style="margin-right: 8px;"></i>
                            No Organization Assigned
                        </div>
                        <div class="org-label">Please contact administrator</div>
                    </div>
                </li>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Main Dashboard -->
        <?php if (canAccess('dashboard.view', $isSuperAdmin)): ?>
            <li class="nav-item">
                <?php if ($isBranchContext && $branchName): ?>
                    <!-- Branch Dashboard -->
                    <a class="nav-link <?= $branchDashboardOpen ? 'active' : '' ?>"
                        href="<?= Url::to(['/branch/dashboard', 'id' => $currentBranchId]) ?>">
                        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                        <span class="menu-title"><?= htmlspecialchars($branchName . ' Dashboard') ?></span>
                    </a>
                <?php elseif ($isSubsidiaryContext && $subsidiaryName): ?>
                    <!-- Subsidiary Dashboard -->
                    <a class="nav-link <?= $subsidiaryDashboardOpen ? 'active' : '' ?>"
                        href="<?= Url::to(['/subsidiary/dashboard', 'id' => $currentSubsidiaryId]) ?>">
                        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                        <span class="menu-title"><?= htmlspecialchars($subsidiaryName . ' Dashboard') ?></span>
                    </a>
                <?php elseif ($isCompanyContext && $companyName): ?>
                    <!-- Company Dashboard -->
                    <a class="nav-link <?= $companyDashboardOpen ? 'active' : '' ?>"
                        href="<?= Url::to(['/company/dashboard', 'id' => $currentCompanyId]) ?>">
                        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                        <span class="menu-title"><?= htmlspecialchars($companyName . ' Dashboard') ?></span>
                    </a>
                <?php elseif ($isGroupContext && $groupName): ?>
                    <!-- Group Company Dashboard -->
                    <a class="nav-link <?= $groupDashboardOpen ? 'active' : '' ?>"
                        href="<?= Url::to(['/group-company/dashboard', 'id' => $currentGroupId]) ?>">
                        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                        <span class="menu-title"><?= htmlspecialchars($groupName . ' Dashboard') ?></span>
                    </a>
                <?php elseif ($isSuperAdmin): ?>
                    <!-- Super Admin Dashboard -->
                    <a class="nav-link <?= $currentRoute == 'site/dashboard' ? 'active' : '' ?>"
                        href="<?= Url::to(['/site/dashboard']) ?>">
                        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                        <span class="menu-title">System Dashboard</span>
                    </a>
                <?php else: ?>
                    <!-- No Dashboard Available -->
                    <a class="nav-link disabled" href="#">
                        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                        <span class="menu-title">No Dashboard Available</span>
                    </a>
                <?php endif; ?>
            </li>
        <?php endif; ?>

        <!-- FOR SUPER ADMIN: Global Management Views -->
        <?php if ($isSuperAdmin): ?>

            <!-- Company Management (Super Admin - All Companies) -->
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
                                <a class="nav-link <?= $currentRoute == 'company/create-by-type' ? 'active' : '' ?>" href="<?= Url::to(['/company/create-by-type']) ?>">Add Company</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $currentRoute == 'company/all-companies-menu' ? 'active' : '' ?>" href="<?= Url::to(['/company/index']) ?>">All Companies</a>
                            </li>
                        </ul>
                    </div>
                </li>
            <?php endif; ?>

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
            <?php if (canAccessAny(['branchindex', 'branchcreate'], $isSuperAdmin)): ?>
    <li class="nav-item">
        <a class="nav-link <?= $branchOpen ? '' : 'collapsed' ?>"
            data-toggle="collapse"
            href="#branch-mgmt-collapse"
            aria-expanded="<?= $branchOpen ? 'true' : 'false' ?>"
            aria-controls="branch-mgmt-collapse">
            <span class="icon-bg"><i class="mdi mdi-source-branch menu-icon"></i></span>
            <span class="menu-title">Branches</span>
            <i class="menu-arrow"></i>
        </a>
        <div class="collapse <?= $branchOpen ?>" id="branch-mgmt-collapse">
            <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'branch/create' ? 'active' : '' ?>" href="<?= Url::to(['/branch/create']) ?>">
                        Add Branch
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'branch/index' ? 'active' : '' ?>" href="<?= Url::to(['/branch/index']) ?>">
                        All Branches
                    </a>
                </li>
            </ul>
        </div>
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

        <!-- REGULAR USER SECTIONS (Non-SuperAdmin) -->
        <?php if (!$isSuperAdmin): ?>

            <!-- BRANCH MANAGEMENT SECTION -->
            <?php if ($isBranchContext): ?>
                
                <!-- Departments (Branch Specific) -->
                <?php if (canAccessAny(['department.view', 'department.create'], $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($currentRoute, 'departments/') === 0 ? 'active' : '' ?>"
                            href="<?= Url::to(['/departments/all-departments', 'branch_id' => $currentBranchId]) ?>">
                            <span class="icon-bg"><i class="mdi mdi-domain menu-icon"></i></span>
                            <span class="menu-title">Our Departments</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Board Management (Branch Specific) -->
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
                                            href="<?= Url::to(['/boards/add', 'branch_id' => $currentBranchId]) ?>">Add Board</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'boards/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/boards/index', 'branch_id' => $currentBranchId]) ?>">View Boards</a>
                                </li>

                                <?php if (canAccess('board-member.view', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'board-members/index' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/board-members/index', 'branch_id' => $currentBranchId]) ?>">Board Members</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Committee Management (Branch Specific) -->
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
                                            href="<?= Url::to(['/committees/add', 'branch_id' => $currentBranchId]) ?>">Add Committee</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'committees/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/committees/index', 'branch_id' => $currentBranchId]) ?>">View Committees</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'committee-members/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/committee-members/index', 'branch_id' => $currentBranchId]) ?>">Committee Members</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Meeting Management (Branch Specific) -->
                <?php if (canAccessAny(['meeting.view', 'meeting.create'], $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $meetingOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                            href="#meeting-mgmt-collapse" aria-expanded="<?= $meetingOpen ? 'true' : 'false' ?>"
                            aria-controls="meeting-mgmt-collapse">
                            <span class="icon-bg"><i class="mdi mdi-calendar-multiple menu-icon"></i></span>
                            <span class="menu-title">Our Meetings</span>
                            <i class="menu-arrow"></i>
                        </a>
                        <div class="collapse <?= $meetingOpen ?>" id="meeting-mgmt-collapse">
                            <ul class="nav flex-column sub-menu">
                                <?php if (canAccess('meeting.create', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'meetings/create' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/meetings/create', 'branch_id' => $currentBranchId]) ?>">Schedule Meeting</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'meetings/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/meetings/index', 'branch_id' => $currentBranchId]) ?>">View Meetings</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Action Items (Branch Specific) -->
                <?php if (canAccess('action.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'action-items/index' ? 'active' : '' ?>" href="<?= Url::to(['/action-items/index', 'branch_id' => $currentBranchId]) ?>">
                            <span class="icon-bg"><i class="mdi mdi-checkbox-marked-circle-outline menu-icon"></i></span>
                            <span class="menu-title">Action Items</span>
                        </a>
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
                                        <a class="nav-link <?= $currentRoute == 'documents/create' ? 'active' : '' ?>" href="<?= Url::to(['/documents/create', 'branch_id' => $currentBranchId]) ?>">Upload Document</a>
                                    </li>
                                <?php endif; ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'documents/index' ? 'active' : '' ?>" href="<?= Url::to(['/documents/index', 'branch_id' => $currentBranchId]) ?>">View Documents</a>
                                </li>
                            </ul>
                        </div>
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
                                    <a class="nav-link <?= $currentRoute == 'reports/attendance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/attendance', 'branch_id' => $currentBranchId]) ?>">Attendance</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'reports/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/reports/resolutions', 'branch_id' => $currentBranchId]) ?>">Resolutions</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'reports/performance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/performance', 'branch_id' => $currentBranchId]) ?>">Performance</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Calendar (Branch Specific) -->
                <?php if (canAccess('calendar.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'calendar/index' ? 'active' : '' ?>" href="<?= Url::to(['/calendar/index', 'branch_id' => $currentBranchId]) ?>">
                            <span class="icon-bg"><i class="mdi mdi-calendar menu-icon"></i></span>
                            <span class="menu-title">Our Calendar</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Planning Tools (Branch Specific) -->
                <?php if (canAccessAny(['planning-tool.view', 'planning-tool.create'], $isSuperAdmin)): ?>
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
                                        <a class="nav-link <?= $currentRoute == 'planning-tools/add' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/create', 'branch_id' => $currentBranchId]) ?>">Add Planning Tool</a>
                                    </li>
                                <?php endif; ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'planning-tools/all' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/index', 'branch_id' => $currentBranchId]) ?>">View Planning Tools</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

            <?php endif; ?> <!-- End Branch User Section -->

            <!-- SUBSIDIARY MANAGEMENT SECTION -->
            <?php if ($isSubsidiaryContext): ?>

                <!-- Departments (Subsidiary Specific) -->
                <?php if (canAccessAny(['department.view', 'department.create'], $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($currentRoute, 'departments/') === 0 ? 'active' : '' ?>"
                            href="<?= Url::to(['/departments/all-departments', 'subsidiary_id' => $currentSubsidiaryId]) ?>">
                            <span class="icon-bg"><i class="mdi mdi-domain menu-icon"></i></span>
                            <span class="menu-title">Our Departments</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Board Management (Subsidiary Specific) -->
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
                                            href="<?= Url::to(['/boards/add', 'subsidiary_id' => $currentSubsidiaryId]) ?>">Add Board</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'boards/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/boards/index', 'subsidiary_id' => $currentSubsidiaryId]) ?>">View Boards</a>
                                </li>

                                <?php if (canAccess('board-member.view', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'board-members/index' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/board-members/index', 'subsidiary_id' => $currentSubsidiaryId]) ?>">Board Members</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Committee Management (Subsidiary Specific) -->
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
                                            href="<?= Url::to(['/committees/add', 'subsidiary_id' => $currentSubsidiaryId]) ?>">Add Committee</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'committees/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/committees/index', 'subsidiary_id' => $currentSubsidiaryId]) ?>">View Committees</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'committee-members/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/committee-members/index', 'subsidiary_id' => $currentSubsidiaryId]) ?>">Committee Members</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Meeting Management (Subsidiary Specific) -->
                <?php if (canAccessAny(['meeting.view', 'meeting.create'], $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $meetingOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                            href="#meeting-mgmt-collapse" aria-expanded="<?= $meetingOpen ? 'true' : 'false' ?>"
                            aria-controls="meeting-mgmt-collapse">
                            <span class="icon-bg"><i class="mdi mdi-calendar-multiple menu-icon"></i></span>
                            <span class="menu-title">Our Meetings</span>
                            <i class="menu-arrow"></i>
                        </a>
                        <div class="collapse <?= $meetingOpen ?>" id="meeting-mgmt-collapse">
                            <ul class="nav flex-column sub-menu">
                                <?php if (canAccess('meeting.create', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'meetings/create' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/meetings/create', 'subsidiary_id' => $currentSubsidiaryId]) ?>">Schedule Meeting</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'meetings/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/meetings/index', 'subsidiary_id' => $currentSubsidiaryId]) ?>">View Meetings</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Action Items (Subsidiary Specific) -->
                <?php if (canAccess('action.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'action-items/index' ? 'active' : '' ?>" href="<?= Url::to(['/action-items/index', 'subsidiary_id' => $currentSubsidiaryId]) ?>">
                            <span class="icon-bg"><i class="mdi mdi-checkbox-marked-circle-outline menu-icon"></i></span>
                            <span class="menu-title">Action Items</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Documents (Subsidiary Specific) -->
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
                                        <a class="nav-link <?= $currentRoute == 'documents/create' ? 'active' : '' ?>" href="<?= Url::to(['/documents/create', 'subsidiary_id' => $currentSubsidiaryId]) ?>">Upload Document</a>
                                    </li>
                                <?php endif; ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'documents/index' ? 'active' : '' ?>" href="<?= Url::to(['/documents/index', 'subsidiary_id' => $currentSubsidiaryId]) ?>">View Documents</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Reports (Subsidiary Specific) -->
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
                                    <a class="nav-link <?= $currentRoute == 'reports/attendance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/attendance', 'subsidiary_id' => $currentSubsidiaryId]) ?>">Attendance</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'reports/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/reports/resolutions', 'subsidiary_id' => $currentSubsidiaryId]) ?>">Resolutions</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'reports/performance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/performance', 'subsidiary_id' => $currentSubsidiaryId]) ?>">Performance</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Calendar (Subsidiary Specific) -->
                <?php if (canAccess('calendar.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'calendar/index' ? 'active' : '' ?>" href="<?= Url::to(['/calendar/index', 'subsidiary_id' => $currentSubsidiaryId]) ?>">
                            <span class="icon-bg"><i class="mdi mdi-calendar menu-icon"></i></span>
                            <span class="menu-title">Our Calendar</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Planning Tools (Subsidiary Specific) -->
                <?php if (canAccessAny(['planning-tool.view', 'planning-tool.create'], $isSuperAdmin)): ?>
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
                                        <a class="nav-link <?= $currentRoute == 'planning-tools/add' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/create', 'subsidiary_id' => $currentSubsidiaryId]) ?>">Add Planning Tool</a>
                                    </li>
                                <?php endif; ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'planning-tools/all' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/index', 'subsidiary_id' => $currentSubsidiaryId]) ?>">View Planning Tools</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

            <?php endif; ?> <!-- End Subsidiary User Section -->

            <!-- COMPANY MANAGEMENT SECTION -->
            <?php if ($isCompanyContext): ?>
                <?php if (canAccess('action.view', $isSuperAdmin)): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'actions/index' ? 'active' : '' ?>" href="<?= Url::to(['/actions/view']) ?>">
                        <span class="icon-bg"><i class="mdi mdi-checkbox-marked-circle-outline menu-icon"></i></span>
                        <span class="menu-title">Action Items</span>
                    </a>
                </li>
            <?php endif; ?>
            <?php if (canAccessAny(['branchview', 'branchcreate'], $isSuperAdmin)): ?>
    <li class="nav-item">
        <a class="nav-link <?= $branchOpen ? '' : 'collapsed' ?>"
            data-toggle="collapse"
            href="#branch-mgmt-collapse"
            aria-expanded="<?= $branchOpen ? 'true' : 'false' ?>"
            aria-controls="branch-mgmt-collapse">
            <span class="icon-bg"><i class="mdi mdi-source-branch menu-icon"></i></span>
            <span class="menu-title">Branches</span>
            <i class="menu-arrow"></i>
        </a>
        <div class="collapse <?= $branchOpen ?>" id="branch-mgmt-collapse">
            <ul class="nav flex-column sub-menu">
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'branch/create' ? 'active' : '' ?>" href="<?= Url::to(['/branch/create']) ?>">
                        Add Branch
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentRoute == 'branch/view' ? 'active' : '' ?>" href="<?= Url::to(['/branch/view']) ?>">
                        All Branches
                    </a>
                </li>
            </ul>
        </div>
    </li>
<?php endif; ?>


                <!-- Departments (Company Specific) -->
                <?php if (canAccessAny(['department.view', 'department.create'], $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($currentRoute, 'departments/') === 0 ? 'active' : '' ?>"
                            href="<?= Url::to(['/departments/all-departments', 'company_id' => $currentCompanyId]) ?>">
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
                                            href="<?= Url::to(['/boards/add', 'company_id' => $currentCompanyId]) ?>">Add Board</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'boards/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/boards/index', 'company_id' => $currentCompanyId]) ?>">View Boards</a>
                                </li>

                                <?php if (canAccess('board-member.view', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'board-members/index' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/board-members/index', 'company_id' => $currentCompanyId]) ?>">Board Members</a>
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
                                            href="<?= Url::to(['/committees/add', 'company_id' => $currentCompanyId]) ?>">Add Committee</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'committees/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/committees/index', 'company_id' => $currentCompanyId]) ?>">View Committees</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'committee-members/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/committee-members/index', 'company_id' => $currentCompanyId]) ?>">Committee Members</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Meeting Management (Company Specific) -->
                <?php if (canAccessAny(['meeting.view', 'meeting.create'], $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $meetingOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                            href="#meeting-mgmt-collapse" aria-expanded="<?= $meetingOpen ? 'true' : 'false' ?>"
                            aria-controls="meeting-mgmt-collapse">
                            <span class="icon-bg"><i class="mdi mdi-calendar-multiple menu-icon"></i></span>
                            <span class="menu-title">Our Meetings</span>
                            <i class="menu-arrow"></i>
                        </a>
                        <div class="collapse <?= $meetingOpen ?>" id="meeting-mgmt-collapse">
                            <ul class="nav flex-column sub-menu">
                                <?php if (canAccess('meeting.create', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'meetings/create' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/meetings/create', 'company_id' => $currentCompanyId]) ?>">Schedule Meeting</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'meetings/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/meetings/index', 'company_id' => $currentCompanyId]) ?>">View Meetings</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Action Items (Company Specific) -->
                <?php if (canAccess('action.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'action-items/index' ? 'active' : '' ?>" href="<?= Url::to(['/action-items/index', 'company_id' => $currentCompanyId]) ?>">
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
                                        <a class="nav-link <?= $currentRoute == 'documents/create' ? 'active' : '' ?>" href="<?= Url::to(['/documents/create', 'company_id' => $currentCompanyId]) ?>">Upload Document</a>
                                    </li>
                                <?php endif; ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'documents/index' ? 'active' : '' ?>" href="<?= Url::to(['/documents/index', 'company_id' => $currentCompanyId]) ?>">View Documents</a>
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
                                    <a class="nav-link <?= $currentRoute == 'reports/attendance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/attendance', 'company_id' => $currentCompanyId]) ?>">Attendance</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'reports/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/reports/resolutions', 'company_id' => $currentCompanyId]) ?>">Resolutions</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'reports/performance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/performance', 'company_id' => $currentCompanyId]) ?>">Performance</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Calendar (Company Specific) -->
                <?php if (canAccess('calendar.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'calendar/index' ? 'active' : '' ?>" href="<?= Url::to(['/calendar/index', 'company_id' => $currentCompanyId]) ?>">
                            <span class="icon-bg"><i class="mdi mdi-calendar menu-icon"></i></span>
                            <span class="menu-title">Our Calendar</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Planning Tools (Company Specific) -->
                <?php if (canAccessAny(['planning-tool.view', 'planning-tool.create'], $isSuperAdmin)): ?>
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
                                        <a class="nav-link <?= $currentRoute == 'planning-tools/add' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/create', 'company_id' => $currentCompanyId]) ?>">Add Planning Tool</a>
                                    </li>
                                <?php endif; ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'planning-tools/all' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/index', 'company_id' => $currentCompanyId]) ?>">View Planning Tools</a>
                                </li>
                            </ul>
                        </div>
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
                                            href="<?= Url::to(['/users/create', 'company_id' => $currentCompanyId]) ?>">
                                            Add User
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'users/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/users/index', 'company_id' => $currentCompanyId]) ?>">
                                        View Users
                                    </a>
                                </li>

                                <?php if (canAccess('role.view', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'roles/index' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/roles/index', 'company_id' => $currentCompanyId]) ?>">
                                            Manage Roles
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if (canAccess('role.view', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'rbac-web/index' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/roles/index', 'company_id' => $currentCompanyId]) ?>">
                                            Roles & Permission
                                        </a>
                                    </li>
                                <?php endif; ?>

                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

            <?php endif; ?> <!-- End Company User Section -->

            <!-- GROUP COMPANY MANAGEMENT SECTION -->
            <?php if ($isGroupContext): ?>

                <!-- Departments (Group Specific) -->
                <?php if (canAccessAny(['department.view', 'department.create'], $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($currentRoute, 'departments/') === 0 ? 'active' : '' ?>"
                            href="<?= Url::to(['/departments/all-departments', 'group_id' => $currentGroupId]) ?>">
                            <span class="icon-bg"><i class="mdi mdi-domain menu-icon"></i></span>
                            <span class="menu-title">Our Departments</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Board Management (Group Specific) -->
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
                                            href="<?= Url::to(['/boards/add', 'group_id' => $currentGroupId]) ?>">Add Board</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'boards/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/boards/index', 'group_id' => $currentGroupId]) ?>">View Boards</a>
                                </li>

                                <?php if (canAccess('board-member.view', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'board-members/index' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/board-members/index', 'group_id' => $currentGroupId]) ?>">Board Members</a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Committee Management (Group Specific) -->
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
                                            href="<?= Url::to(['/committees/add', 'group_id' => $currentGroupId]) ?>">Add Committee</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'committees/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/committees/index', 'group_id' => $currentGroupId]) ?>">View Committees</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'committee-members/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/committee-members/index', 'group_id' => $currentGroupId]) ?>">Committee Members</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Meeting Management (Group Specific) -->
                <?php if (canAccessAny(['meeting.view', 'meeting.create'], $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $meetingOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                            href="#meeting-mgmt-collapse" aria-expanded="<?= $meetingOpen ? 'true' : 'false' ?>"
                            aria-controls="meeting-mgmt-collapse">
                            <span class="icon-bg"><i class="mdi mdi-calendar-multiple menu-icon"></i></span>
                            <span class="menu-title">Our Meetings</span>
                            <i class="menu-arrow"></i>
                        </a>
                        <div class="collapse <?= $meetingOpen ?>" id="meeting-mgmt-collapse">
                            <ul class="nav flex-column sub-menu">
                                <?php if (canAccess('meeting.create', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'meetings/create' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/meetings/create', 'group_id' => $currentGroupId]) ?>">Schedule Meeting</a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'meetings/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/meetings/index', 'group_id' => $currentGroupId]) ?>">View Meetings</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Action Items (Group Specific) -->
                <?php if (canAccess('action.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'action-items/index' ? 'active' : '' ?>" href="<?= Url::to(['/action-items/index', 'group_id' => $currentGroupId]) ?>">
                            <span class="icon-bg"><i class="mdi mdi-checkbox-marked-circle-outline menu-icon"></i></span>
                            <span class="menu-title">Action Items</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Documents (Group Specific) -->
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
                                        <a class="nav-link <?= $currentRoute == 'documents/create' ? 'active' : '' ?>" href="<?= Url::to(['/documents/create', 'group_id' => $currentGroupId]) ?>">Upload Document</a>
                                    </li>
                                <?php endif; ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'documents/index' ? 'active' : '' ?>" href="<?= Url::to(['/documents/index', 'group_id' => $currentGroupId]) ?>">View Documents</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Reports (Group Specific) -->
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
                                    <a class="nav-link <?= $currentRoute == 'reports/attendance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/attendance', 'group_id' => $currentGroupId]) ?>">Attendance</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'reports/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/reports/resolutions', 'group_id' => $currentGroupId]) ?>">Resolutions</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'reports/performance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/performance', 'group_id' => $currentGroupId]) ?>">Performance</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Calendar (Group Specific) -->
                <?php if (canAccess('calendar.view', $isSuperAdmin)): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentRoute == 'calendar/index' ? 'active' : '' ?>" href="<?= Url::to(['/calendar/index', 'group_id' => $currentGroupId]) ?>">
                            <span class="icon-bg"><i class="mdi mdi-calendar menu-icon"></i></span>
                            <span class="menu-title">Our Calendar</span>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Planning Tools (Group Specific) -->
                <?php if (canAccessAny(['planning-tool.view', 'planning-tool.create'], $isSuperAdmin)): ?>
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
                                        <a class="nav-link <?= $currentRoute == 'planning-tools/add' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/create', 'group_id' => $currentGroupId]) ?>">Add Planning Tool</a>
                                    </li>
                                <?php endif; ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'planning-tools/all' ? 'active' : '' ?>" href="<?= Url::to(['/planning-tools/index', 'group_id' => $currentGroupId]) ?>">View Planning Tools</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- User Management (Group Specific) -->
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
                                            href="<?= Url::to(['/users/create', 'group_id' => $currentGroupId]) ?>">
                                            Add User
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <li class="nav-item">
                                    <a class="nav-link <?= $currentRoute == 'users/index' ? 'active' : '' ?>"
                                        href="<?= Url::to(['/users/index', 'group_id' => $currentGroupId]) ?>">
                                        View Users
                                    </a>
                                </li>

                                <?php if (canAccess('role.view', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'roles/index' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/roles/index', 'group_id' => $currentGroupId]) ?>">
                                            Manage Roles
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php if (canAccess('role.view', $isSuperAdmin)): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= $currentRoute == 'rbac-web/index' ? 'active' : '' ?>"
                                            href="<?= Url::to(['/roles/index', 'group_id' => $currentGroupId]) ?>">
                                            Roles & Permission
                                        </a>
                                    </li>
                                <?php endif; ?>

                            </ul>
                        </div>
                    </li>
                <?php endif; ?>

            <?php endif; ?> <!-- End Group Company User Section -->

        <?php endif; ?> <!-- End Regular User Sections -->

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