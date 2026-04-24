<?php
// Apply the body class to remove scrolling and the top white bar
$this->registerJs("$('body').addClass('auth-page-body');");

use yii\helpers\Html;
use frontend\widgets\Alert;

/* @var $this yii\web\View */

$this->title = 'Check Your Email | ' . Yii::$app->params['siteName'];
?>

<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap"
    rel="stylesheet">

<style>
/* Page-specific icon styling that isn't in site.css */
.success-icon-wrapper {
    width: 80px;
    height: 80px;
    background: rgba(157, 133, 168, 0.1);
    /* Soft Indalo Purple */
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: var(--indalo-purple);
    font-size: 2.5rem;
    animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes popIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }

    100% {
        transform: scale(1);
        opacity: 1;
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

    <div class="auth-card text-center">
        <div class="auth-header">
            <div class="success-icon-wrapper">
                <i class="fas fa-envelope-open-text"></i>
            </div>

            <h3 class="auth-title">Email Sent!</h3>

            <div class="auth-text mb-4">
                <p class="text-muted">We have sent a password reset link to your email address. Please check your inbox
                    (and spam folder) to proceed.</p>
            </div>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <a href="<?= \Yii::$app->request->baseurl ?>/site/login" class="btn-auth text-decoration-none">
                Return to Sign In
            </a>

            <div class="mt-4">
                <small class="text-muted">Didn't receive it?
                    <a href="<?= \Yii::$app->request->baseUrl ?>/site/request-password-reset"
                        class="signin-link fw-bold">Try again</a>
                </small>
            </div>
        </div>
    </div>
</div>