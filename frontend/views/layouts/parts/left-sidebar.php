<?php
use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Applications;

$user = User::findOne(['id' => Yii::$app->user->id]);
$currentYear = Yii::$app->params['current_intake_year'] ?? date('Y');
$myApp = Applications::find()
    ->where(['user_id' => $user->id])
    ->orderBy(['id' => SORT_DESC]) // Get the latest one
    ->one();

$hasApp = ($myApp !== null);
?>

<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap"
    rel="stylesheet">

<style>
:root {
    /* INDALO BRAND COLORS */
    --indalo-purple: #9d85a8;
    --indalo-rose: #ac868e;
    --indalo-peach: #fdbf86;
    --indalo-text: #6b5b72;
    --indalo-bg: #fafafa;

    /* SIDEBAR MAPPINGS */
    --sidebar-bg: #ffffff;
    --sidebar-width: 260px;
    --text-main: var(--indalo-text);
    --text-active: var(--indalo-purple);
    --bg-active: rgba(157, 133, 168, 0.08);
    /* Soft Purple Background */
    --hover-bg: rgba(172, 134, 142, 0.05);
    /* Soft Rose Background */
    --border-color: rgba(157, 133, 168, 0.1);
}

/* MAIN CONTAINER */
.vertical-menu {
    width: var(--sidebar-width);
    z-index: 1001;
    background: var(--sidebar-bg);
    bottom: 0;
    margin-top: 0;
    position: fixed;
    top: 70px;
    /* Aligns with your Indalo topbar height */
    box-shadow: 1px 0 0 var(--border-color);
    font-family: 'Inter', sans-serif;
}

/* MENU LIST */
#sidebar-menu {
    padding: 20px 15px;
}

#sidebar-menu ul.metismenu {
    list-style: none;
    padding: 0;
}

/* SECTION TITLES */
.menu-title {
    padding: 12px 20px;
    letter-spacing: 0.05em;
    pointer-events: none;
    cursor: default;
    font-size: 11px;
    text-transform: uppercase;
    color: var(--indalo-rose);
    /* Brand Rose */
    font-weight: 700;
    margin-top: 10px;
    opacity: 0.8;
}

/* MAIN LINKS */
#sidebar-menu>ul>li>a {
    color: var(--text-main);
    display: flex;
    align-items: center;
    padding: 12px 20px;
    font-size: 0.92rem;
    font-weight: 500;
    transition: all 0.3s;
    border-radius: 10px;
    text-decoration: none;
    margin-bottom: 4px;
    border-left: 3px solid transparent;
}

/* ICONS */
#sidebar-menu>ul>li>a i,
#sidebar-menu>ul>li>a svg {
    min-width: 1.7rem;
    font-size: 1.1rem;
    color: var(--indalo-text);
    transition: all 0.3s;
    opacity: 0.7;
}

/* HOVER STATE */
#sidebar-menu>ul>li>a:hover {
    color: var(--indalo-purple);
    background-color: var(--hover-bg);
}

#sidebar-menu>ul>li>a:hover i {
    color: var(--indalo-purple);
    opacity: 1;
}

/* ACTIVE STATE */
#sidebar-menu>ul>li.mm-active>a {
    color: var(--indalo-purple);
    background-color: var(--bg-active);
    font-weight: 600;
    border-left-color: var(--indalo-purple);
}

#sidebar-menu>ul>li.mm-active>a i {
    color: var(--indalo-purple);
    opacity: 1;
}

/* SUB MENUS */
#sidebar-menu ul.sub-menu {
    padding-left: 0;
    list-style: none;
    background-color: transparent;
    display: none;
    padding-bottom: 10px;
}

#sidebar-menu li.mm-active>ul.sub-menu {
    display: block;
}

#sidebar-menu ul.sub-menu li a {
    padding: 8px 20px 8px 54px;
    color: var(--indalo-text);
    font-size: 0.88rem;
    display: block;
    transition: all 0.3s;
    text-decoration: none;
    position: relative;
    opacity: 0.8;
}

#sidebar-menu ul.sub-menu li a:hover,
#sidebar-menu ul.sub-menu li a.active {
    color: var(--indalo-purple);
    opacity: 1;
}

/* Indicator dot for active submenu */
#sidebar-menu ul.sub-menu li a.active:before {
    content: '';
    position: absolute;
    left: 35px;
    top: 50%;
    transform: translateY(-50%);
    height: 6px;
    width: 6px;
    border-radius: 50%;
    background-color: var(--indalo-peach);
    /* Accent Peach dot */
}

/* BADGES */
.badge {
    margin-left: auto;
    padding: 4px 8px;
    font-size: 10px;
    border-radius: 50px;
}

.bg-indalo-gradient {
    background: linear-gradient(90deg, var(--indalo-rose), var(--indalo-purple)) !important;
    color: white;
}
</style>

<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">

                <?php if(Yii::$app->user->identity->role == 10){ ?>
                <li class="menu-title">Executive Overview</li>
                <li>
                    <a href="<?= Url::to(['/admin/dashboard']) ?>">
                        <i data-feather="pie-chart"></i>
                        <span>Admin Dashboard</span>
                    </a>
                </li>
                <!-- <li>
                    <a href="<?= Url::to(['/admin/reports']) ?>">
                        <i data-feather="trending-up"></i>
                        <span>Analytics & Reports</span>
                    </a>
                </li> -->

                <li class="menu-title">Property Management</li>
                <li>
                    <a href="<?= Url::to(['/admin/manage-res']) ?>">
                        <i data-feather="map"></i>
                        <span>Residences</span>
                    </a>
                </li>
                <li>
                    <a href="<?= Url::to(['/admin/manage-room']) ?>">
                        <i data-feather="layers"></i>
                        <span>Room Management</span>
                    </a>
                </li>

                <li class="menu-title">Admissions & Leases</li>
                <li>
                    <a href="<?= Url::to(['/admin/student-applications']) ?>">
                        <i data-feather="file-plus"></i>
                        <span>Student Applications</span>
                        <span class="badge rounded-pill bg-indalo-gradient">Pending</span>
                    </a>
                </li>
                <!-- <li>
                    <a href="<?= Url::to(['/admin/active-leases']) ?>">
                        <i data-feather="file-text"></i>
                        <span>Active Leases</span>
                    </a>
                </li> -->

                <!-- <li class="menu-title">Operations</li>
                <li>
                    <a href="<?= Url::to(['/admin/maintenance']) ?>">
                        <i data-feather="tool"></i>
                        <span>Maintenance Jobs</span>
                    </a>
                </li>
                <li>
                    <a href="<?= Url::to(['/admin/asset']) ?>">
                        <i data-feather="package"></i>
                        <span>Asset Register</span>
                    </a>
                </li> -->

                <li class="menu-title">User Management</li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="users"></i>
                        <span>Accounts</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="<?= Url::to(['/admin/managers-index']) ?>">Managers</a></li>
                        <li><a href="<?= Url::to(['/admin/students-index']) ?>">Students</a></li>
                    </ul>
                </li>
                <li>
                    <a href="<?= Url::to(['/admin/admin-create']) ?>">
                        <i data-feather="user-plus"></i>
                        <span>Add New Account</span>
                    </a>
                </li>

                <li class="menu-title">System Governance</li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="settings"></i>
                        <span>System Settings</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="<?= Url::to(['/admin/general-configurations']) ?>">General Config</a></li>
                        <li><a href="<?= Url::to(['/admin/audit']) ?>">Audit Trails</a></li>
                        <li><a href="<?= Url::to(['/admin/change-password']) ?>">Reset Password</a></li>
                    </ul>
                </li>

                <?php } elseif(Yii::$app->user->identity->role == 20){ ?>
                <li class="menu-title">Residence Management</li>
                <li>
                    <a href="<?= Url::to(['/manager/dashboard']) ?>">
                        <i data-feather="home"></i>
                        <span>Manager Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?= Url::to(['/manager/resident']) ?>">
                        <i data-feather="users"></i>
                        <span>Current Residents</span>
                    </a>
                </li>
                <li>
                    <a href="<?= Url::to(['/manager/room-availability']) ?>">
                        <i data-feather="box"></i>
                        <span>Room Availability</span>
                    </a>
                </li>

                <li class="menu-title">Tasks & Requests</li>
                <li>
                    <a href="<?= Url::to(['/manager/maintenance']) ?>">
                        <i data-feather="tool"></i>
                        <span>Maintenance Log</span>
                        <span class="badge rounded-pill bg-indalo-gradient">Active</span>
                    </a>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="message-square"></i>
                        <span>Student Enquiries</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="<?= Url::to(['/manager/pending-enquiries']) ?>">Pending</a></li>
                        <li><a href="<?= Url::to(['/manager/resolved-enquiries']) ?>">Resolved History</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="message-circle"></i>
                        <span>General Enquiries</span>
                    </a>
                    <ul class="sub-menu">
                        <li><a href="<?= Url::to(['/manager/general-pending-enquiries']) ?>">Pending</a></li>
                        <li><a href="<?= Url::to(['/manager/general-resolved-enquiries']) ?>">Resolved History</a></li>
                    </ul>
                </li>

                <li class="menu-title">Admissions</li>
                <li>
                    <a href="<?= Url::to(['/application/manager-review']) ?>">
                        <i data-feather="clipboard"></i>
                        <span>Review Applications</span>
                    </a>
                </li>

                <?php } elseif(Yii::$app->user->identity->role == 30){ ?>
                <li class="menu-title">Applications</li>

                <li>
                    <a href="<?= Url::to(['/applications/create']) ?>" class="waves-effect">
                        <i class="fas fa-plus-circle"></i>
                        <span>Apply for Room</span>
                    </a>
                </li>

                <li>
                    <a href="<?= Url::to(['/applications/index']) ?>" class="waves-effect">
                        <i class="fas fa-file-signature"></i>
                        <span>My Applications</span>
                    </a>
                </li>

                <li>
                    <a href="<?= Url::to(['/applications/status']) ?>" class="waves-effect">
                        <i class="fas fa-tasks"></i>
                        <span>Track Status</span>
                    </a>
                </li>
                <?php if($hasApp){ ?>
                <li>
                    <a href="<?= Url::to(['/applications/documents','id'=>$myApp->id]) ?>" class="waves-effect">
                        <i class="fas fa-file-upload"></i>
                        <span>Upload Documents</span>
                    </a>
                </li>
                <?php } ?>

                <li>
                    <a href="<?= Url::to(['/applications/leases']) ?>" class="waves-effect">
                        <i class="fas fa-file-contract"></i>
                        <span>Lease Agreements</span>
                    </a>
                </li>

                <li class="menu-title">My Residence</li>

                <li>
                    <a href="<?= Url::to(['/student/dashboard']) ?>">
                        <i data-feather="activity"></i>
                        <span>Student Portal</span>
                    </a>
                </li>

                <li>
                    <a href="<?= Url::to(['/student/room-info']) ?>">
                        <i data-feather="key"></i>
                        <span>My Room Details</span>
                    </a>
                </li>

                <li>
                    <a href="<?= Url::to(['/student/digital-lease']) ?>">
                        <i data-feather="file-text"></i>
                        <span>Digital Lease</span>
                    </a>
                </li>
                <li class="menu-title">Profile</li>
                <li>
                    <a href="<?= Url::to(['/student/student-profile']) ?>">
                        <i data-feather="user"></i> <!-- Replaced 'key' with 'user' for student details -->
                        <span>Student Details</span>
                    </a>
                </li>
                <li>
                    <a href="<?= Url::to(['/student/change-student-password', 'id'=> $user->id]) ?>">
                        <i data-feather="lock"></i> <!-- Replaced 'key' with 'lock' for password security -->
                        <span>Change Password</span>
                    </a>
                </li>

                <?php } ?>
                <li class="menu-title">Session</li>
                <li>
                    <a href="<?= Url::to(['/site/logout']) ?>" data-method="post">
                        <i data-feather="log-out"></i>
                        <span>Logout</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</div>