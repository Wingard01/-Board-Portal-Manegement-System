<?php
use yii\helpers\Url;
?>
<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo" href="<?= Url::to(['/site/index']) ?>">
            <img src="<?= Yii::getAlias('@web') ?>/assets/images/logo.svg" alt="logo" />
        </a>
        <a class="navbar-brand brand-logo-mini" href="<?= Url::to(['/site/index']) ?>">
            <img src="<?= Yii::getAlias('@web') ?>/assets/images/logo-mini.svg" alt="logo" />
        </a>
    </div>

    <div class="navbar-menu-wrapper d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
        </button>

        <!-- Search -->
        <div class="search-field d-none d-xl-block">
            <form class="d-flex align-items-center h-100" action="<?= Url::to(['/search/index']) ?>">
                <div class="input-group">
                    <div class="input-group-prepend bg-transparent">
                        <i class="input-group-text border-0 mdi mdi-magnify"></i>
                    </div>
                    <input type="text" class="form-control bg-transparent border-0" placeholder="Search meetings, documents...">
                </div>
            </form>
        </div>

        <ul class="navbar-nav navbar-nav-right ml-auto">
            
            <!-- Boards -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="boardDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                    <i class="mdi mdi-domain mr-1"></i> Boards
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="boardDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['/board/index']) ?>">
                        <i class="mdi mdi-cog mr-2"></i>Manage Boards
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/board-meeting/index']) ?>">
                        <i class="mdi mdi-calendar mr-2"></i>Board Meetings
                    </a>
                </div>
            </li>

            <!-- Committees -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="committeeDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                    <i class="mdi mdi-account-group mr-1"></i> Committees
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="committeeDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['/committee/index']) ?>">
                        <i class="mdi mdi-cog mr-2"></i>Manage Committees
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/committee-meeting/index']) ?>">
                        <i class="mdi mdi-calendar-check mr-2"></i>Committee Meetings
                    </a>
                </div>
            </li>

            <!-- Actions & Resolutions -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="resDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                    <i class="mdi mdi-playlist-check mr-1"></i> Actions
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="resDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['/resolution/index']) ?>">
                        <i class="mdi mdi-file-document mr-2"></i>View Resolutions
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/action/index']) ?>">
                        <i class="mdi mdi-playlist-edit mr-2"></i>Manage Actions
                    </a>
                </div>
            </li>

            <!-- Reports -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="reportDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                    <i class="mdi mdi-chart-bar mr-1"></i> Reports
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="reportDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['/report/attendance']) ?>">
                        <i class="mdi mdi-account-check mr-2"></i>Attendance
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/report/actions']) ?>">
                        <i class="mdi mdi-progress-check mr-2"></i>Action Status
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/report/committee']) ?>">
                        <i class="mdi mdi-chart-line mr-2"></i>Committee Activity
                    </a>
                </div>
            </li>

            <!-- User Management -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="userDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                    <i class="mdi mdi-account-settings mr-1"></i> Users
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['/users/add-user']) ?>">
                        <i class="mdi mdi-account-plus mr-2"></i>Add User
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/roles/add-role']) ?>">
                        <i class="mdi mdi-account-key mr-2"></i>Add Role
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/user/index']) ?>">
                        <i class="mdi mdi-account-multiple mr-2"></i>Manage Users
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/role/index']) ?>">
                        <i class="mdi mdi-shield-account mr-2"></i>Manage Roles
                    </a>
                </div>
            </li>

            <!-- Notifications -->
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
                    <i class="mdi mdi-bell-outline"></i>
                    <span class="count-symbol bg-danger">3</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
                    <h6 class="p-3 mb-0 bg-primary text-white py-3">Notifications</h6>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <div class="preview-icon bg-success">
                                <i class="mdi mdi-calendar"></i>
                            </div>
                        </div>
                        <div class="preview-item-content">
                            <h6 class="preview-subject font-weight-normal mb-1">Meeting Reminder</h6>
                            <p class="text-gray ellipsis mb-0">Board meeting in 1 hour</p>
                        </div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <div class="preview-icon bg-warning">
                                <i class="mdi mdi-alert-circle"></i>
                            </div>
                        </div>
                        <div class="preview-item-content">
                            <h6 class="preview-subject font-weight-normal mb-1">Action Required</h6>
                            <p class="text-gray ellipsis mb-0">2 pending resolutions need review</p>
                        </div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <h6 class="p-3 mb-0 text-center">View all notifications</h6>
                </div>
            </li>

            <!-- Profile -->
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                    <div class="nav-profile-img">
                        <img src="<?= Yii::getAlias('@web') ?>/assets/images/faces/face28.png" alt="profile">
                    </div>
                    <div class="nav-profile-text">
                        <p class="mb-1 text-dark font-weight-semibold"><?= Yii::$app->user->identity->username ?? 'Guest' ?></p>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                    <div class="dropdown-header">
                        <p class="mb-1 text-dark font-weight-semibold"><?= Yii::$app->user->identity->username ?? 'Guest' ?></p>
                        <p class="text-gray small mb-0">Board Administrator</p>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/site/profile']) ?>">
                        <i class="mdi mdi-account-outline mr-2"></i> Profile
                    </a>
                    <a class="dropdown-item" href="<?= Url::to(['/settings/index']) ?>">
                        <i class="mdi mdi-settings mr-2"></i> Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/site/logout']) ?>" data-method="post">
                        <i class="mdi mdi-logout mr-2"></i> Sign Out
                    </a>
                </div>
            </li>
        </ul>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
        </button>
    </div>
</nav>

