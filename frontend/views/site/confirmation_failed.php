<?php
// Apply the body class to remove scrolling and the top white bar
$this->registerJs("$('body').addClass('auth-page-body');");

use yii\helpers\Html;
use frontend\widgets\Alert;

/* @var $user common\models\User */
/* @var $contact app\models\ContactInfo */

$this->title = 'Confirmation Failed | ' . Yii::$app->params['siteName'];
$this->params['topmenu'] = 'Confirmation Failed';
?>

<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap"
    rel="stylesheet">

<style>
/* Page-specific warning icon styling in Indalo Rose */
.error-icon-wrapper {
    width: 85px;
    height: 85px;
    background: rgba(172, 134, 142, 0.1);
    /* Soft Indalo Rose */
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: var(--indalo-rose);
    font-size: 2.5rem;
    animation: shake 0.5s cubic-bezier(.36, .07, .19, .97) both;
}

/* Shake animation for error attention */
@keyframes shake {

    10%,
    90% {
        transform: translate3d(-1px, 0, 0);
    }

    20%,
    80% {
        transform: translate3d(2px, 0, 0);
    }

    30%,
    50%,
    70% {
        transform: translate3d(-4px, 0, 0);
    }

    40%,
    60% {
        transform: translate3d(4px, 0, 0);
    }
}

/* Secondary Button for Support */
.btn-indalo-rose {
    background-color: var(--indalo-rose);
    color: white !important;
    border-radius: 50px;
    padding: 12px 20px;
    font-weight: 600;
    transition: 0.3s;
    border: none;
    width: 100%;
    display: block;
    margin-top: 10px;
}

.btn-indalo-rose:hover {
    background-color: #8e6d74;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(172, 134, 142, 0.3);
}
</style>

<div class="auth-bg"
    style="background: url('<?= \Yii::$app->request->baseUrl ?>/images/IMG_2001.jpeg') no-repeat center center; background-size: cover;">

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

            <div class="error-icon-wrapper">
                <i class="fas fa-exclamation-triangle"></i>
            </div>

            <h3 class="auth-title">Connection Issue</h3>
            <p class="auth-subtitle">We couldn't verify your email address.</p>
        </div>

        <div class="auth-body text-center">
            <?= Alert::widget() ?>

            <div class="auth-text mb-4">
                <p class="text-muted">
                    There was a problem confirming your identity. The link may have expired or is no longer valid.
                </p>
                <p class="small text-muted">
                    Don't worry, you can request a new link or talk to our tribe support team.
                </p>
            </div>

            <div class="auth-actions">
                <a href="<?= \Yii::$app->request->baseurl ?>/site/confirmation-resend?di=5<?= $user->id ?>&cmdV=<?= md5($user->id) ?>&mdf=<?= $user->email ?>"
                    class="btn-auth text-decoration-none mb-2">
                    <b>RESEND CONFIRMATION</b>
                </a>

                <a href="mailto:<?= $contact->email ?>" class="btn-indalo-rose text-decoration-none">
                    <b>CONTACT SUPPORT</b>
                </a>
            </div>

            <div class="mt-4">
                <a href="<?= \Yii::$app->request->baseurl ?>/site/login" class="signin-link small">
                    Back to Sign In
                </a>
            </div>
        </div>
    </div>
</div>