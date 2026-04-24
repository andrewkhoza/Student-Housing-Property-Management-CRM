<?php
// Apply the body class to remove scrolling and the top white bar
$this->registerJs("$('body').addClass('auth-page-body');");

use yii\helpers\Html;
use frontend\widgets\Alert;

$this->title = 'Verify Your Identity | ' . Yii::$app->params['siteName'];
$this->params['topmenu'] = 'Confirmation Needed';
?>

<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap"
    rel="stylesheet">

<style>
/* Page-specific pulse animation in Indalo Purple */
.icon-wrapper {
    width: 85px;
    height: 85px;
    background: rgba(157, 133, 168, 0.1);
    /* Soft Indalo Purple */
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    color: var(--indalo-purple);
    font-size: 2.5rem;
    position: relative;
}

.icon-wrapper::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    border: 2px solid var(--indalo-rose);
    /* Pulse in Rose */
    opacity: 0;
    animation: pulse-ring 2s infinite;
}

@keyframes pulse-ring {
    0% {
        transform: scale(0.8);
        opacity: 0.5;
    }

    100% {
        transform: scale(1.4);
        opacity: 0;
    }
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
            <div class="icon-wrapper">
                <i class="fas fa-envelope-open-text"></i>
            </div>

            <h3 class="auth-title">Almost Home</h3>

            <div class="auth-text">
                <p class="text-muted">We've sent a confirmation link to your email address. Please click the link to
                    activate your account and join the Tribe.</p>
                <p class="small text-muted mb-0">Can't find it? Check your spam folder or click below to resend.</p>
            </div>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <?php 
                // Preserve your original logic for the Resend URL
                if (isset($user)) {
                    $resendUrl = \Yii::$app->request->baseurl . '/site/resend-email2?di=5' . $user->id . '&token=' . md5($user->id) . '&mdf=' . $user->email;
                } else {
                    $resendUrl = '#'; 
                }
            ?>

            <a href="<?= $resendUrl ?>" class="btn-auth text-decoration-none">
                <i class="fas fa-paper-plane me-2"></i> Resend Verification
            </a>

            <div class="mt-4">
                <a href="<?= \Yii::$app->request->baseurl ?>/site/login" class="signin-link small">
                    <i class="fas fa-arrow-left me-1"></i> Back to Sign In
                </a>
            </div>
        </div>
    </div>
</div>