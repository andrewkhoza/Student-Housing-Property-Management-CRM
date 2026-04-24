<?php
// Apply the body class to remove scrolling and the top white bar
$this->registerJs("$('body').addClass('auth-page-body');");

use yii\helpers\Html;
use frontend\widgets\Alert;

/* @var $name string */
/* @var $message string */
/* @var $exception Exception */

$this->title = $name . ' | ' . Yii::$app->params['siteName'];
$this->params['topmenu'] = 'Error';
?>

<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap"
    rel="stylesheet">

<style>
/* Page-specific error icon styling in Indalo Rose */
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
}

/* Secondary Button for Navigation */
.btn-indalo-outline {
    border: 2px solid var(--indalo-purple);
    color: var(--indalo-purple) !important;
    border-radius: 50px;
    padding: 12px 20px;
    font-weight: 600;
    transition: 0.3s;
    width: 100%;
    display: block;
    margin-bottom: 10px;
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

            <div class="error-icon-wrapper">
                <i data-feather="alert-circle"></i>
            </div>

            <h3 class="auth-title">System Notice</h3>
            <p class="auth-subtitle"><?= Html::encode($this->title) ?></p>
        </div>

        <div class="auth-body text-center">
            <?= Alert::widget() ?>

            <div class="auth-text mb-4">
                <h5 class="text-muted mb-3">
                    <?= ($exception->statusCode == 417 ? $message : nl2br(Html::encode($message))) ?>
                </h5>
                <p class="small text-muted">
                    The above error occurred while our servers were processing your request.
                    If you believe this is a technical glitch, please contact our tribe support.
                </p>
            </div>

            <div class="auth-actions">
                <?php if(!empty(Yii::$app->request->referrer)){ ?>
                <?= Html::a('<b>GO BACK</b>', Yii::$app->request->referrer, [
                        'class' => 'btn-indalo-outline text-decoration-none mb-2'
                    ]) ?>
                <?php } ?>

                <?= Html::a('<b>GO TO DASHBOARD</b>', ['dashboard'], [
                    'class' => 'btn-auth text-decoration-none'
                ]) ?>
            </div>
        </div>
    </div>
</div>