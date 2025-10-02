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
                    <input type="text" class="form-control bg-transparent border-0" placeholder="Search Board Portal">
                </div>
            </form>
        </div>

        <ul class="navbar-nav navbar-nav-right">
            
            <!-- Boards -->
            <li class="nav-item dropdown d-none d-md-block">
                <a class="nav-link dropdown-toggle" id="boardDropdown" href="#" data-toggle="dropdown" aria-expanded="false"> Boards </a>
                <div class="dropdown-menu navbar-dropdown" aria-labelledby="boardDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['/board/index']) ?>">
                        <i class="mdi mdi-domain mr-2"></i>Manage Boards</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/board-meeting/index']) ?>">
                        <i class="mdi mdi-calendar mr-2"></i>Board Meetings</a>
                </div>
            </li>

            <!-- Committees -->
            <li class="nav-item dropdown d-none d-md-block">
                <a class="nav-link dropdown-toggle" id="committeeDropdown" href="#" data-toggle="dropdown" aria-expanded="false"> Committees </a>
                <div class="dropdown-menu navbar-dropdown" aria-labelledby="committeeDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['/committee/index']) ?>">
                        <i class="mdi mdi-account-multiple mr-2"></i>Manage Committees</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/committee-meeting/index']) ?>">
                        <i class="mdi mdi-calendar-check mr-2"></i>Committee Meetings</a>
                </div>
            </li>

            <!-- Actions & Resolutions -->
            <li class="nav-item dropdown d-none d-md-block">
                <a class="nav-link dropdown-toggle" id="resDropdown" href="#" data-toggle="dropdown" aria-expanded="false"> Resolutions </a>
                <div class="dropdown-menu navbar-dropdown" aria-labelledby="resDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['/resolution/index']) ?>">
                        <i class="mdi mdi-playlist-check mr-2"></i>View Resolutions</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/action/index']) ?>">
                        <i class="mdi mdi-playlist-edit mr-2"></i>Manage Actions</a>
                </div>
            </li>

            <!-- Reports -->
            <li class="nav-item dropdown d-none d-md-block">
                <a class="nav-link dropdown-toggle" id="reportDropdown" href="#" data-toggle="dropdown" aria-expanded="false"> Reports </a>
                <div class="dropdown-menu navbar-dropdown" aria-labelledby="reportDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['/report/attendance']) ?>">
                        <i class="mdi mdi-account-check mr-2"></i>Attendance</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/report/actions']) ?>">
                        <i class="mdi mdi-progress-check mr-2"></i>Action Status</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/report/committee']) ?>">
                        <i class="mdi mdi-chart-bar mr-2"></i>Committee Activity</a>
                </div>
            </li>

            <!-- User Management -->
            <li class="nav-item dropdown d-none d-md-block">
                <a class="nav-link dropdown-toggle" id="userDropdown" href="#" data-toggle="dropdown" aria-expanded="false"> Users </a>
                <div class="dropdown-menu navbar-dropdown" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="<?= Url::to(['/user/create']) ?>">
                        <i class="mdi mdi-account-plus mr-2"></i>Add User</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/role/create']) ?>">
                        <i class="mdi mdi-account-key mr-2"></i>Add Role</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/user/index']) ?>">
                        <i class="mdi mdi-account-settings mr-2"></i>Manage Users</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="<?= Url::to(['/role/index']) ?>">
                        <i class="mdi mdi-shield-account mr-2"></i>Manage Roles</a>
                </div>
            </li>

            <!-- Profile / Notifications -->
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                    <div class="nav-profile-img">
                        <img src="<?= Yii::getAlias('@web') ?>/assets/images/faces/face28.png" alt="image">
                    </div>
                    <div class="nav-profile-text">
                        <p class="mb-1 text-black"><?= Yii::$app->user->identity->username ?? 'Guest' ?></p>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-right p-0 border-0 font-size-sm" aria-labelledby="profileDropdown">
                    <div class="p-3 text-center bg-primary">
                        <img class="img-avatar img-avatar48 img-avatar-thumb" src="<?= Yii::getAlias('@web') ?>/assets/images/faces/face28.png" alt="">
                    </div>
                    <div class="p-2">
                        <h5 class="dropdown-header text-uppercase pl-2 text-dark">User Options</h5>
                        <a class="dropdown-item d-flex justify-content-between" href="<?= Url::to(['/site/profile']) ?>">
                            <span>Profile</span><i class="mdi mdi-account-outline ml-1"></i>
                        </a>
                        <a class="dropdown-item d-flex justify-content-between" href="<?= Url::to(['/settings/index']) ?>">
                            <span>Settings</span><i class="mdi mdi-settings"></i>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item d-flex justify-content-between" href="<?= Url::to(['/site/logout']) ?>" data-method="post">
                            <span>Log Out</span><i class="mdi mdi-logout ml-1"></i>
                        </a>
                    </div>
                </div>
            </li>
        </ul>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
        </button>
    </div>
</nav>
