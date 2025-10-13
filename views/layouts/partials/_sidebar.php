<?php
use yii\helpers\Url;

// Get current route for active menu detection
$currentRoute = Yii::$app->controller->route;

// Define collapse states for each module with proper detection
$companyOpen = (strpos($currentRoute, 'company/') === 0 
             || strpos($currentRoute, 'department/') === 0
             || strpos($currentRoute, 'branch/') === 0) ? 'show' : '';

$boardOpen = (strpos($currentRoute, 'boards/') === 0 
           || strpos($currentRoute, 'board-members/') === 0
           || strpos($currentRoute, 'committees/') === 0
           || strpos($currentRoute, 'committee-members/') === 0
           || strpos($currentRoute, 'board/') === 0) ? 'show' : '';

$committeeOpen = (strpos($currentRoute, 'committee/') === 0) ? 'show' : '';

$documentsOpen = (strpos($currentRoute, 'documents/') === 0) ? 'show' : '';

$reportsOpen = (strpos($currentRoute, 'reports/') === 0) ? 'show' : '';
?>


<style>
  /* Sidebar menu text → White */
.sidebar .nav .nav-item .nav-link,
.sidebar .nav .nav-item .menu-title,
.sidebar .nav .nav-item .nav-link.active,
.sidebar .nav .nav-item .nav-link:hover {
  color: #ffffff !important; /* White text */
}

/* Icons → White */
.sidebar .nav .nav-item .menu-icon,
.sidebar .nav .nav-item .nav-link .menu-icon {
  color: #ffffff !important; /* White icons */
}

/* Collapse arrows → White */
.sidebar .nav .nav-item .menu-arrow,
.sidebar .nav .nav-item .nav-link .menu-arrow,
.sidebar .nav .nav-item .nav-link[aria-expanded="true"] .menu-arrow,
.sidebar .nav .nav-item .menu-arrow:before {
  color: #ffffff !important; /* White arrows */
}

/* Category title → White */
.sidebar .nav .nav-item.nav-category {
  color: #ffffff !important;
}

</style>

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
      <a class="nav-link <?= $companyOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#company-mgmt-collapse" aria-expanded="<?= $companyOpen ? 'true' : 'false' ?>" aria-controls="company-mgmt-collapse">
        <span class="icon-bg"><i class="mdi mdi-office-building menu-icon"></i></span>
        <span class="menu-title">Company Management</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?= $companyOpen ?>" id="company-mgmt-collapse">
        <ul class="nav flex-column sub-menu">
          <!-- Companies -->
         <li class="nav-item"><a class="nav-link <?= $currentRoute == 'company/index' ? 'active' : '' ?>" href="<?=Url::to(['/company/index']) ?>"> All Companies </a></li>

          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'company/add' ? 'active' : '' ?>" href="<?= Url::to(['/company/add']) ?>">Add Company</a></li>

          <!-- < ?php if (Yii::$app->user->can('company.create')): ?>
    <li class="nav-item">
        <a class="nav-link < ?= $currentRoute == 'company/add' ? 'active' : '' ?>" href="<?= Url::to(['/company/add']) ?>">Add Company</a>
    </li>
< ?php endif; ?> -->

          <!-- Departments -->
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'departments/all-departments' ? 'active' : '' ?>" href="<?= Url::to(['/departments/all-departments']) ?>">All Departments</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'departments/add-department' ? 'active' : '' ?>" href="<?= Url::to(['/departments/add-department']) ?>">Add Department</a></li>

          <!-- Department members -->
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'department-members/all-members' ? 'active' : '' ?>" href="<?= Url::to(['department-members/all-members']) ?>">All Department Members</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'department-members/add-member' ? 'active' : '' ?>" href="<?= Url::to(['department-members/add-member']) ?>">Add Department Member</a></li>
        </ul>
      </div>
    </li>

    <!-- Board Management -->
    <li class="nav-item">
      <a class="nav-link <?= $boardOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#board-mgmt-collapse" aria-expanded="<?= $boardOpen ? 'true' : 'false' ?>" aria-controls="board-mgmt-collapse">
        <span class="icon-bg"><i class="mdi mdi-domain menu-icon"></i></span>
        <span class="menu-title">Board Management</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?= $boardOpen ?>" id="board-mgmt-collapse">
        <ul class="nav flex-column sub-menu">
          <!-- Board Setup -->
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'boards/add' ? 'active' : '' ?>" href="<?= Url::to(['/boards/add']) ?>">Add Board</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'boards/index' ? 'active' : '' ?>" href="<?= Url::to(['/boards/index']) ?>">All Boards</a></li>
          
          <!-- Members Management -->
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board-members/index' ? 'active' : '' ?>" href="<?= Url::to(['/board-members/index']) ?>">Board Members</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'committees/index' ? 'active' : '' ?>" href="<?= Url::to(['/committees/index']) ?>">Committees</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'committee-members/index' ? 'active' : '' ?>" href="<?= Url::to(['/committee-members/index']) ?>">Committee Members</a></li>
          
          <!-- Meetings & Documents -->
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/meetings' ? 'active' : '' ?>" href="<?= Url::to(['/board/meetings']) ?>">Meetings</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/agendas' ? 'active' : '' ?>" href="<?= Url::to(['/board/agendas']) ?>">Agendas</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/minutes' ? 'active' : '' ?>" href="<?= Url::to(['/board/minutes']) ?>">Minutes</a></li>
          
          <!-- Governance -->
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/board/resolutions']) ?>">Resolutions</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/actions' ? 'active' : '' ?>" href="<?= Url::to(['/board/actions']) ?>">Actions / Tasks</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/action-tracking' ? 'active' : '' ?>" href="<?= Url::to(['/board/action-tracking']) ?>">Action Tracking</a></li>
          
          <!-- Tools -->
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/calendar' ? 'active' : '' ?>" href="<?= Url::to(['/board/calendar']) ?>">Board Calendar</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'board/reports' ? 'active' : '' ?>" href="<?= Url::to(['/board/reports']) ?>">Reports & Analytics</a></li>
        </ul>
      </div>
    </li>

    <!-- Meeting Management -->
    <li class="nav-item">
      <a class="nav-link <?= $committeeOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#committee-mgmt-collapse" aria-expanded="<?= $committeeOpen ? 'true' : 'false' ?>" aria-controls="committee-mgmt-collapse">
        <span class="icon-bg"><i class="mdi mdi-account-group menu-icon"></i></span>
        <span class="menu-title">Meeting management</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?= $committeeOpen ?>" id="committee-mgmt-collapse">
        <ul class="nav flex-column sub-menu">
  <li class="nav-item">
    <a class="nav-link <?= $currentRoute == 'meetings/create' ? 'active' : '' ?>" 
       href="<?= Url::to(['/meetings/create']) ?>">
       Schedule Meeting
    </a>
  </li>

  <li class="nav-item">
    <a class="nav-link <?= $currentRoute == 'meetings/index' ? 'active' : '' ?>" 
       href="<?= Url::to(['/meetings/index']) ?>">
       All Meetings
    </a>
  </li>

  <li class="nav-item">
    <a class="nav-link <?= $currentRoute == 'meetings/view' ? 'active' : '' ?>" 
       href="<?= Url::to(['/meetings/view', 'id' => 1]) ?>">
       View Latest Meeting
    </a>
  </li>

  <li class="nav-item">
    <a class="nav-link <?= $currentRoute == 'committee/reports' ? 'active' : '' ?>" 
       href="<?= Url::to(['/committee/reports']) ?>">
       Committee Reports
    </a>
  </li>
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
    
    <!-- Roles & Permissions -->
    <li class="nav-item">
      <a class="nav-link <?= $currentRoute == 'rbac-web/index' ? 'active' : '' ?>" href="<?= Url::to(['/rbac-web/index']) ?>">
        <span class="icon-bg"><i class="fa fa-sign-in" aria-hidden="true"></i></span>
        <span class="menu-title">Roles & Permissions</span>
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
      <a class="nav-link <?= $documentsOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#documents-collapse" aria-expanded="<?= $documentsOpen ? 'true' : 'false' ?>" aria-controls="documents-collapse">
        <span class="icon-bg"><i class="mdi mdi-folder-multiple menu-icon"></i></span>
        <span class="menu-title">Documents</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?= $documentsOpen ?>" id="documents-collapse">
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
      <a class="nav-link <?= $reportsOpen ? '' : 'collapsed' ?>" data-toggle="collapse" href="#reports-collapse" aria-expanded="<?= $reportsOpen ? 'true' : 'false' ?>" aria-controls="reports-collapse">
        <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
        <span class="menu-title">Reports</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?= $reportsOpen ?>" id="reports-collapse">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'reports/attendance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/attendance']) ?>">Attendance Reports</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'reports/resolutions' ? 'active' : '' ?>" href="<?= Url::to(['/reports/resolutions']) ?>">Resolution Tracking</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'reports/performance' ? 'active' : '' ?>" href="<?= Url::to(['/reports/performance']) ?>">Committee Performance</a></li>
          <li class="nav-item"><a class="nav-link <?= $currentRoute == 'reports/analytics' ? 'active' : '' ?>" href="<?= Url::to(['/reports/analytics']) ?>">Analytics Dashboard</a></li>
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