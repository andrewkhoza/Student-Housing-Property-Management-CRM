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
/* Page-specific icon styling */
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
            <div class="success-icon-wrapper">
                <i class="fas fa-check"></i>
            </div>

            <h3 class="auth-title">Welcome Home!</h3>

            <div class="auth-text mb-4">
                <p class="text-muted">Your email has been successfully verified. You are now a full member of the
                    <strong>Indalo Tribe</strong> and your account is ready to use.</p>
            </div>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <a href="<?= \Yii::$app->request->baseurl ?>/site/login" class="btn-auth text-decoration-none">
                Sign In to the Portal
            </a>
        </div>
    </div>
</div>