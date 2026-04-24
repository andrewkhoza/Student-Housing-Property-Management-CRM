<?php
// Apply the body class to remove scrolling and the top white bar
$this->registerJs("$('body').addClass('auth-page-body');");

use yii\helpers\Html;
use frontend\widgets\Alert;

$this->title = 'Confirmation Successful | ' . Yii::$app->params['siteName'];
$this->params['topmenu'] = 'Confirmation Successful';
?>

<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap"
    rel="stylesheet">

<style>
/* Page-specific success icon styling */
.success-icon-wrapper {
    width: 90px;
    height: 90px;
    background: rgba(157, 133, 168, 0.1);
    /* Soft Indalo Purple */
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: var(--indalo-purple);
    font-size: 3rem;
    animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes popIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }

    70% {
        transform: scale(1.1);
        opacity: 1;
    }

    100% {
        transform: scale(1);
        opacity: 1;
    }
}
</style>

<div class="auth-bg"
    style="background: url('<?= \Yii::$app->request->baseUrl ?>/images/rtech-background.jpg') no-repeat center center; background-size: cover;">

    <ul class="bg-circles">
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
    </ul>

    <div class="auth-card text-center">

        <div class="auth-header">
            <a href="<?= \Yii::$app->request->baseUrl ?>/">
                <img src="<?= \Yii::$app->request->baseUrl ?>/images/rtech-logo-1.png" alt="Indalo Logo"
                    class="auth-logo">
            </a>

            <div class="success-icon-wrapper">
                <i class="fas fa-check"></i>
            </div>

            <h3 class="auth-title">Welcome Home!</h3>
            <p class="auth-subtitle">Your journey with the Indalo Tribe begins here.</p>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <div class="auth-text mb-4">
                <p class="text-muted">
                    Your email address has been successfully confirmed.
                    Your account is now fully active and ready for use.
                </p>
            </div>

            <a href="<?= \Yii::$app->request->baseurl ?>/site/login" class="btn-auth text-decoration-none">
                <b>SIGN IN TO PORTAL</b>
            </a>
        </div>
    </div>
</div>