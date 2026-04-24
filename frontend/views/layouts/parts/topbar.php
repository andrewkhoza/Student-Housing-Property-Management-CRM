<?php
use app\models\StudentInfo;
use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;

$user = User::findOne(\Yii::$app->user->id);
$userinfo = StudentInfo::findOne(['user_id' => \Yii::$app->user->id]);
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
    --indalo-yellow: #fde496;
    --indalo-text: #6b5b72;
    --header-bg: rgba(255, 255, 255, 0.95);
    --header-height: 70px;
    --border-color: rgba(157, 133, 168, 0.1);
    --logo-box-width: 260px;
}

body {
    font-family: 'Inter', sans-serif;
    color: var(--indalo-text);
}

/* TOPBAR GLASSMORPHISM */
#page-topbar {
    position: fixed;
    top: 0;
    right: 0;
    left: 0;
    z-index: 1002;
    background-color: var(--header-bg);
    backdrop-filter: blur(12px);
    /* Indalo Glass Effect */
    -webkit-backdrop-filter: blur(12px);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.04);
    height: var(--header-height);
    transition: all 0.3s ease;
    border-bottom: 1px solid var(--border-color);
}

.navbar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: var(--header-height);
    padding: 0 20px 0 0;
}

/* LOGO BOX */
.navbar-brand-box {
    width: var(--logo-box-width);
    text-align: center;
    padding: 0 15px;
    height: var(--header-height);
    display: flex;
    align-items: center;
    justify-content: center;
    border-right: 1px solid var(--border-color);
}

.logo img {
    height: 48px;
    /* Adjusted for Indalo logo proportions */
    width: auto;
}

/* HAMBURGER & HEADER ITEMS */
.btn-header-item {
    font-size: 20px;
    color: var(--indalo-purple);
    /* Brand Color */
    border: none;
    background: transparent;
    height: var(--header-height);
    width: 60px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-header-item:hover {
    background-color: rgba(157, 133, 168, 0.05);
    color: var(--indalo-rose);
}

/* USER PROFILE */
.header-profile-user {
    height: 38px;
    width: 38px;
    background-color: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--indalo-purple);
    border: 2px solid transparent;
    transition: 0.3s;
}

.header-profile-user:hover {
    border-color: var(--indalo-purple);
}

.user-name-text {
    font-weight: 600;
    font-size: 0.85rem;
    margin-left: 10px;
    color: var(--indalo-text);
}

/* INDALO DROPDOWN */
.dropdown-menu {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    border: none;
    border-radius: 12px;
    padding: 8px;
    min-width: 200px;
    margin-top: 15px !important;
}

.dropdown-header {
    font-family: 'Playfair Display', serif;
    /* Indalo Headings */
    color: var(--indalo-purple) !important;
    font-weight: 700;
}

.dropdown-item {
    border-radius: 8px;
    padding: 10px 15px;
    color: var(--indalo-text);
}

.dropdown-item i {
    color: var(--indalo-rose);
    /* Icon color */
}

.dropdown-item:hover {
    background-color: rgba(157, 133, 168, 0.05);
    color: var(--indalo-purple);
}

/* THE SIGNATURE GOLD BAR */
.header-gold-bar {
    height: 4px;
    width: 100%;
    background: linear-gradient(90deg, var(--indalo-yellow) 0%, var(--indalo-peach) 50%, #f8a77e 100%);
    position: absolute;
    bottom: 0;
}

@media (max-width: 991px) {
    .navbar-brand-box {
        width: 70px;
        border: none;
    }

    .logo-lg,
    .user-name-text {
        display: none !important;
    }

    .logo-sm {
        display: block !important;
    }
}
</style>

<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex align-items-center">
            <div class="navbar-brand-box">
                <a href="<?= Url::to(['/']) ?>" class="logo">
                    <span class="logo-sm">
                        <img src="<?= \Yii::$app->request->baseurl ?>/images/title-favicon.png" alt="Indalo">
                    </span>
                    <span class="logo-lg">
                        <img src="<?= \Yii::$app->request->baseurl ?>/images/rtech-logo-1.png"
                            alt="Indalo Student Accommodation">
                    </span>
                </a>
            </div>

            <button type="button" class="btn-header-item" id="vertical-menu-btn">
                <i class="fa fa-fw fa-bars"></i>
            </button>
        </div>

        <div class="d-flex align-items-center">
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item bg-transparent border-0 d-flex align-items-center"
                    id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                    <div class="header-profile-user">
                        <i class="fa fa-user"></i>
                    </div>

                    <span class="d-none d-xl-inline-block ms-2 user-name-text">
                        <?= ($userinfo)? Html::encode($userinfo->name . " " . $userinfo->lastname): 'Student' ?>
                    </span>

                    <i class="fa fa-chevron-down d-none d-xl-inline-block ms-2"
                        style="font-size: 0.7rem; color: var(--indalo-rose);"></i>
                </button>

                <div class="dropdown-menu dropdown-menu-end">
                    <h6 class="dropdown-header text-uppercase small px-3 py-2">Account Management</h6>

                    <a class="dropdown-item" href="<?= Url::to(['/user/profile']) ?>">
                        <i class="fa fa-user-circle me-2"></i> Profile
                    </a>

                    <div class="dropdown-divider"></div>

                    <a class="dropdown-item text-danger" href="<?= Url::to(['/site/logout']) ?>" data-method="post">
                        <i class="fa fa-sign-out-alt me-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="header-gold-bar"></div>
</header>