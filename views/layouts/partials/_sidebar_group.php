<?php

use yii\helpers\Url;
use app\models\Group;
use app\components\UserAccessHelper;

$currentEntity = UserAccessHelper::getCurrentEntityLabel(Yii::$app->user);
$currentRoute = Yii::$app->controller->route;
$user = Yii::$app->user;

// Fetch group info
$groupId = Yii::$app->session->get('group_id');
$groupName = Yii::$app->session->get('group_name');

if (!$groupName && !$user->isGuest) {
    $identity = $user->identity;
    if ($identity->group_id) {
        $group = Group::findOne($identity->group_id);
        if ($group) {
            $groupId = $group->id;
            $groupName = $group->name;
            Yii::$app->session->set('group_id', $groupId);
            Yii::$app->session->set('group_name', $groupName);
        }
    }
}

$isSuperAdmin = !$user->isGuest && $user->identity->role_id == 1;

// collapse sections
$membersOpen = (strpos($currentRoute, 'group-members/') === 0) ? 'show' : '';
$boardsOpen = (strpos($currentRoute, 'boards/') === 0) ? 'show' : '';
$meetingsOpen = (strpos($currentRoute, 'meetings/') === 0) ? 'show' : '';
$documentsOpen = (strpos($currentRoute, 'documents/') === 0) ? 'show' : '';
$reportsOpen = (strpos($currentRoute, 'reports/') === 0) ? 'show' : '';
$usersOpen = (strpos($currentRoute, 'users/') === 0) ? 'show' : '';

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
    .sidebar .nav .nav-item .nav-link,
    .sidebar .nav .nav-item .menu-title,
    .sidebar .nav .nav-item .nav-link.active,
    .sidebar .nav .nav-item .nav-link:hover {
        color: #ffffff !important;
    }
    .sidebar .nav .nav-item .menu-icon { color: #ffffff !important; }
    .sidebar .nav .nav-link:hover {
        background: rgba(255,255,255,0.15) !important;
        border-radius: 6px;
        transition: 0.3s;
    }
    .company-info {
        padding: 15px;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        margin: 10px 15px;
        background: rgba(255,255,255,0.1);
        border-radius: 8px;
    }
    .company-name { color: #fff; font-size: 16px; font-weight: 600; margin-bottom: 5px; }
    .company-label { color: rgba(255,255,255,0.8); font-size: 12px; text-transform: uppercase; }
</style>

<nav class="sidebar sidebar-offcanvas" id="sidebar" style="background:#0e4a86;">
    <ul class="nav">

        <!-- Group Info -->
        <?php if ($groupName): ?>
            <li class="nav-item">
                <div class="company-info">
                    <div class="company-name">
                        <i class="mdi mdi-account-group" style="margin-right:8px;"></i>
                        <?= htmlspecialchars($groupName) ?>
                    </div>
                    <div class="company-label">Group Dashboard</div>
                </div>
            </li>
        <?php endif; ?>

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link <?= $currentRoute == 'group/dashboard' ? 'active' : '' ?>"
               href="<?= Url::to(['/group/dashboard', 'group_id' => $groupId]) ?>">
                <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>

        <!-- Group Members -->
        <?php if (canAccess('group.members', $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $membersOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#group-members" aria-expanded="<?= $membersOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-account-multiple menu-icon"></i></span>
                    <span class="menu-title">Members</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $membersOpen ?>" id="group-members">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/group-members/create', 'group_id' => $groupId]) ?>">Add Member</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/group-members/index', 'group_id' => $groupId]) ?>">View Members</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- Boards -->
        <?php if (canAccess('boards.view', $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $boardsOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#group-boards" aria-expanded="<?= $boardsOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-account-tie menu-icon"></i></span>
                    <span class="menu-title">Boards</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $boardsOpen ?>" id="group-boards">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/boards/add', 'group_id' => $groupId]) ?>">Add Board</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/boards/index', 'group_id' => $groupId]) ?>">View Boards</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- Meetings -->
        <?php if (canAccessAny(['meeting.view', 'meeting.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $meetingsOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#group-meetings" aria-expanded="<?= $meetingsOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-calendar-check menu-icon"></i></span>
                    <span class="menu-title">Meetings</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $meetingsOpen ?>" id="group-meetings">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/meetings/create', 'group_id' => $groupId]) ?>">Schedule Meeting</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/meetings/index', 'group_id' => $groupId]) ?>">View Meetings</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- Documents -->
        <?php if (canAccessAny(['documents.view', 'documents.create'], $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $documentsOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#group-documents" aria-expanded="<?= $documentsOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-folder menu-icon"></i></span>
                    <span class="menu-title">Documents</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $documentsOpen ?>" id="group-documents">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/documents/create', 'group_id' => $groupId]) ?>">Upload Document</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/documents/index', 'group_id' => $groupId]) ?>">View Documents</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

        <!-- Reports -->
        <?php if (canAccess('reports.view', $isSuperAdmin)): ?>
            <li class="nav-item">
                <a class="nav-link <?= $reportsOpen ? '' : 'collapsed' ?>" data-toggle="collapse"
                   href="#group-reports" aria-expanded="<?= $reportsOpen ? 'true' : 'false' ?>">
                    <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
                    <span class="menu-title">Reports</span><i class="menu-arrow"></i>
                </a>
                <div class="collapse <?= $reportsOpen ?>" id="group-reports">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/reports/attendance', 'group_id' => $groupId]) ?>">Attendance</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= Url::to(['/reports/resolutions', 'group_id' => $groupId]) ?>">Resolutions</a></li>
                    </ul>
                </div>
            </li>
        <?php endif; ?>

    </ul>
</nav>
