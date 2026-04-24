<?php
// Apply the body class to remove scrolling and the top white bar
$this->registerJs("$('body').addClass('auth-page-body');");

use yii\helpers\Html;
use kartik\form\ActiveForm;
use frontend\widgets\Alert;

/* @var $this yii\web\View */
/* @var $model \frontend\models\PasswordResetRequestForm */

$this->title = 'Forgot Password | ' . Yii::$app->params['siteName'];
?>

<link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap"
    rel="stylesheet">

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
                <img src="<?= \Yii::$app->request->baseUrl ?>/images/rtech-logo-1.png"
                    alt="Indalo Student Accommodation" class="auth-logo">
            </a>
            <h3 class="auth-title">Forgot Password</h3>
            <p class="auth-subtitle">Enter your email to receive a reset link.</p>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <?php $form = ActiveForm::begin([
                'id' => 'request-password-reset-form',
                'options' => ['class' => 'form-horizontal'],
            ]); ?>

            <div class="mb-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <?= $form->field($model, 'email')->textInput([
                        'class' => 'form-control', 
                        'placeholder' => 'Email Address',
                        'autofocus' => true
                    ])->label(false) ?>
                </div>
            </div>

            <div class="form-group">
                <?= Html::submitButton('Send Reset Link', ['class' => 'btn-auth', 'id' => 'forgot-btn']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <div class="text-center mt-4">
                <a href="<?= \Yii::$app->request->baseUrl ?>/site/login" class="signin-link small">
                    <i class="fas fa-arrow-left me-1"></i> Back to Sign In
                </a>
            </div>
        </div>
    </div>
</div>

<?php 
// Ensure button is enabled after page load
$this->registerJs("
    $(window).on('load',function () {
        $('#forgot-btn').removeAttr('disabled');
    });
"); 
?>