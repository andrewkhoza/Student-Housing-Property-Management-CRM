<?php
// Apply the body class to remove scrolling and the top white bar
$this->registerJs("$('body').addClass('auth-page-body');");

use yii\helpers\Html;
use frontend\widgets\Alert;

/* @var $user common\models\User */

$this->title = 'Confirmation Needed | ' . Yii::$app->params['siteName'];
$this->params['topmenu'] = 'Confirmation Needed';
?>

<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap"
    rel="stylesheet">

<style>
/* Page-specific icon styling in Indalo Purple */
.icon-wrapper {
    width: 85px;
    height: 85px;
    background: rgba(157, 133, 168, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: var(--indalo-purple);
    font-size: 2.5rem;
    position: relative;
}

/* Secondary Button for Contact/Resend */
.btn-indalo-rose {
    background-color: var(--indalo-rose);
    color: white !important;
    border-radius: 50px;
    padding: 10px 20px;
    font-weight: 600;
    transition: 0.3s;
    border: none;
    width: 100%;
    display: block;
    margin-bottom: 10px;
}

.btn-indalo-rose:hover {
    background-color: #8e6d74;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(172, 134, 142, 0.3);
}

.btn-indalo-outline {
    border: 2px solid var(--indalo-purple);
    color: var(--indalo-purple) !important;
    border-radius: 50px;
    padding: 10px 20px;
    font-weight: 600;
    transition: 0.3s;
    width: 100%;
    display: block;
}

.btn-indalo-outline:hover {
    background-color: rgba(157, 133, 168, 0.05);
    transform: translateY(-2px);
}
</style>

<div class="auth-bg">

    <ul class="bg-circles">
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
    </ul>

    <div class="auth-card">

        <div class="auth-header">
            <a href="<?= \Yii::$app->request->baseUrl ?>/">
                <img src="<?= \Yii::$app->request->baseUrl ?>/images/rtech-logo-1.png" alt="Indalo Logo"
                    class="auth-logo">
            </a>

            <div class="icon-wrapper">
                <i class="fas fa-envelope-open-text"></i>
            </div>

            <h3 class="auth-title">Almost Home</h3>
            <p class="auth-subtitle">Verify your email to join the Indalo Tribe.</p>
        </div>

        <div class="auth-body text-center">
            <?= Alert::widget() ?>

            <div class="auth-text mb-4">
                <p>A confirmation link has been sent to your email address. Please follow the link to activate your
                    account.</p>
                <p class="small text-muted">Check your <strong>spam folder</strong> if you can't find it.</p>
            </div>

            <div class="auth-actions">
                <a href="<?= \Yii::$app->request->baseurl ?>/site/resend-email?di=5<?= $user->id ?>&cmdV=<?= md5($user->id) ?>&mdf=<?= $user->email ?>"
                    class="btn-indalo-rose">
                    Resend Confirmation Email
                </a>

                <a href="<?= \Yii::$app->request->baseurl ?>/site/login" class="btn-indalo-outline mt-2">
                    Contact Assistance
                </a>

                <a href="<?= \Yii::$app->request->baseurl ?>/site/login" class="btn-auth mt-3 text-decoration-none">
                    <b>SIGN IN</b>
                </a>
            </div>
        </div>
    </div>
</div>