<?php
use yii\helpers\Url;

// Get current route for active menu detection
$currentRoute = Yii::$app->controller->route; // e.g., 'site/index'

// Define collapse states for each module
$companyOpen = strpos($currentRoute, 'company/') === 0 
             || strpos($currentRoute, 'department/') === 0
             || strpos($currentRoute, 'branch/') === 0
             ? 'show' : '';

$boardOpen = strpos($currentRoute, 'board/') === 0 ? 'show' : '';
$committeeOpen = strpos($currentRoute, 'committee/') === 0 ? 'show' : '';
$documentsOpen = strpos($currentRoute, 'documents/') === 0 ? 'show' : '';
$reportsOpen = strpos($currentRoute, 'reports/') === 0 ? 'show' : '';
$usersOpen = strpos($currentRoute, 'users/') === 0 ? 'show' : '';

$currentRoute = Yii::$app->controller->route;
$boardOpen = strpos($currentRoute, 'board/') === 0 ? 'show' : '';
?>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item nav-category">Board System Portal</li>

    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link <?= $currentRoute == 'site/index' ? 'active' : '' ?>" href="<?= Url::to(['/site/index']) ?>">
        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>

    <!-- Company Management -->
    <li class="nav-item">
      <a class="nav-link <?= $companyOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#company-management" aria-expanded="<?= $companyOpen ? 'true' : 'false' ?>" aria-controls="company-management">
        <span class="icon-bg"><i class="mdi mdi-office-building menu-icon"></i></span>
        <span class="menu-title">Company Management</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?= $companyOpen ?>" id="company-management">
        <ul class="nav flex-column sub-menu">
          <!-- Companies -->
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'company/list' ? 'active' : '' ?>" href="<?= Url::to(['/company/list']) ?>">All Companies</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'company/add' ? 'active' : '' ?>" href="<?= Url::to(['/company/add']) ?>">Add Company</a></li>

          <!-- Departments -->
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'departments/all-departmets' ? 'active' : '' ?>" href="<?= Url::to(['departments/all-departments']) ?>">All Departments</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'departments/add-department' ? 'active' : '' ?>" href="<?= Url::to(['departments/add-department']) ?>">Add Department</a></li>

          <!-- Branches -->
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'branch/list' ? 'active' : '' ?>" href="<?= Url::to(['/branch/list']) ?>">All Branches</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'branch/add' ? 'active' : '' ?>" href="<?= Url::to(['/branch/add']) ?>">Add Branch</a></li>
        </ul>
      </div>
    </li>
    <!-- Board management -->

   <li class="nav-item">
  <a class="nav-link <?= $boardOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#board-management" aria-expanded="<?= $boardOpen ? 'true' : 'false' ?>" aria-controls="board-management">
    <span class="icon-bg"><i class="mdi mdi-domain menu-icon"></i></span>
    <span class="menu-title">Board Management</span>
    <i class="menu-arrow"></i>
  </a>

  <div class="collapse <?= $boardOpen ?>" id="board-management">
    <ul class="nav flex-column sub-menu">
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/list' ? 'active' : '' ?>" href="<?= Url::to(['/board/list']) ?>">Boards</a></li>
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/members' ? 'active' : '' ?>" href="<?= Url::to(['/board/members']) ?>">Board Members</a></li>
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/committees' ? 'active' : '' ?>" href="<?= Url::to(['/board/committees']) ?>">Committees</a></li>
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/meetings' ? 'active' : '' ?>" href="<?= Url::to(['/board/meetings']) ?>">Meetings</a></li>
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/agendas' ? 'active' : '' ?>" href="<?= Url::to(['/board/agendas']) ?>">Agendas</a></li>
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/minutes' ? 'active' : '' ?>" href="<?= Url::to(['/board/minutes']) ?>">Minutes</a></li>
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/board/resolutions']) ?>">Resolutions</a></li>
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/actions' ? 'active' : '' ?>" href="<?= Url::to(['/board/actions']) ?>">Actions / Tasks</a></li>
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/action-tracking' ? 'active' : '' ?>" href="<?= Url::to(['/board/action-tracking']) ?>">Action Tracking</a></li>
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/calendar' ? 'active' : '' ?>" href="<?= Url::to(['/board/calendar']) ?>">Board Calendar</a></li>
      <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/reports' ? 'active' : '' ?>" href="<?= Url::to(['/board/reports']) ?>">Reports & Analytics</a></li>
    </ul>
  </div>
</li>

    <!-- Committee Management -->
    <li class="nav-item">
      <a class="nav-link <?= $committeeOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#committee-management" aria-expanded="<?= $committeeOpen ? 'true' : 'false' ?>" aria-controls="committee-management">
        <span class="icon-bg"><i class="mdi mdi-account-group menu-icon"></i></span>
        <span class="menu-title">Committees</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?= $committeeOpen ?>" id="committee-management">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'committee/list' ? 'active' : '' ?>" href="<?= Url::to(['/committee/list']) ?>">All Committees</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'committee/meetings' ? 'active' : '' ?>" href="<?= Url::to(['/committee/meetings']) ?>">Committee Meetings</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'committee/members' ? 'active' : '' ?>" href="<?= Url::to(['/committee/members']) ?>">Committee Members</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'committee/reports' ? 'active' : '' ?>" href="<?= Url::to(['/committee/reports']) ?>">Committee Reports</a></li>
        </ul>
      </div>
    </li>

    <!-- Resolutions -->
    <li class="nav-item">
      <a class="nav-link <?= $currentRoute == 'resolutions/index' ? 'active' : '' ?>" href="<?= Url::to(['/resolutions/index']) ?>">
        <span class="icon-bg"><i class="mdi mdi-file-document-box menu-icon"></i></span>
        <span class="menu-title">Resolutions</span>
      </a>
    </li>

    <!-- Action Items -->
    <li class="nav-item">
      <a class="nav-link <?= $currentRoute == 'actions/index' ? 'active' : '' ?>" href="<?= Url::to(['/actions/index']) ?>">
        <span class="icon-bg"><i class="mdi mdi-checkbox-marked-circle-outline menu-icon"></i></span>
        <span class="menu-title">Action Items</span>
      </a>
    </li>

    <!-- Documents -->
    <li class="nav-item">
      <a class="nav-link <?= $documentsOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#documents" aria-expanded="<?= $documentsOpen ? 'true' : 'false' ?>" aria-controls="documents">
        <span class="icon-bg"><i class="mdi mdi-folder-multiple menu-icon"></i></span>
        <span class="menu-title">Documents</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?= $documentsOpen ?>" id="documents">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'documents/board-papers' ? 'active' : '' ?>" href="<?= Url::to(['/documents/board-papers']) ?>">Board Papers</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'documents/agendas' ? 'active' : '' ?>" href="<?= Url::to(['/documents/agendas']) ?>">Meeting Agendas</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'documents/minutes' ? 'active' : '' ?>" href="<?= Url::to(['/documents/minutes']) ?>">Meeting Minutes</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'documents/reports' ? 'active' : '' ?>" href="<?= Url::to(['/documents/reports']) ?>">Committee Reports</a></li>
        </ul>
      </div>
    </li>

    <!-- Calendar -->
    <li class="nav-item">
      <a class="nav-link <?= $currentRoute == 'calendar/index' ? 'active' : '' ?>" href="<?= Url::to(['/calendar/index']) ?>">
        <span class="icon-bg"><i class="mdi mdi-calendar menu-icon"></i></span>
        <span class="menu-title">Calendar</span>
      </a>
    </li>

    <!-- Reports & Analytics -->
    <li class="nav-item">
      <a class="nav-link <?= $reportsOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#reports" aria-expanded="<?= $reportsOpen ? 'true' : 'false' ?>" aria-controls="reports">
        <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
        <span class="menu-title">Reports</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?= $reportsOpen ?>" id="reports">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'reports/attendance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/attendance']) ?>">Attendance Reports</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'reports/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/reports/resolutions']) ?>">Resolution Tracking</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'reports/performance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/performance']) ?>">Committee Performance</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'reports/analytics' ? 'active' : '' ?>" href="<?= Url::to(['/reports/analytics']) ?>">Analytics Dashboard</a></li>
        </ul>
      </div>
    </li>

    <!-- User Management -->
    <li class="nav-item">
      <a class="nav-link <?= $usersOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#user-management" aria-expanded="<?= $usersOpen ? 'true' : 'false' ?>" aria-controls="user-management">
        <span class="icon-bg"><i class="mdi mdi-account-settings menu-icon"></i></span>
        <span class="menu-title">User Management</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?= $usersOpen ?>" id="user-management">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'users/list' ? 'active' : '' ?>" href="<?= Url::to(['/users/list']) ?>">All Users</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'users/roles' ? 'active' : '' ?>" href="<?= Url::to(['/users/roles']) ?>">User Roles</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'users/permissions' ? 'active' : '' ?>" href="<?= Url::to(['/users/permissions']) ?>">Permissions</a></li>
        </ul>
      </div>
    </li>

    <!-- User Actions -->
    <li class="nav-item sidebar-user-actions">
      <div class="sidebar-user-menu">
        <a href="#" class="nav-link">
          <i class="mdi mdi-settings menu-icon"></i>
          <span class="menu-title">System Settings</span>
        </a>
      </div>
    </li>
    
    <li class="nav-item sidebar-user-actions">
      <div class="sidebar-user-menu">
        <a href="#" class="nav-link">
          <i class="mdi mdi-help-circle menu-icon"></i>
          <span class="menu-title">Help & Support</span>
        </a>
      </div>
    </li>
    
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