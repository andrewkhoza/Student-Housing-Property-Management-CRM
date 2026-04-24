<?php
// Apply the body class to remove the white bar and prevent scrolling
$this->registerJs("$('body').addClass('auth-page-body');");

use yii\helpers\Html;
use kartik\form\ActiveForm;
use frontend\widgets\Alert;

/* @var $this yii\web\View */
/* @var $model \frontend\models\ResetPasswordForm */

$this->title = 'Reset Password | ' . Yii::$app->params['siteName'];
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
            <h3 class="auth-title">Reset Password</h3>
            <p class="auth-subtitle">Create a new, secure password for your account.</p>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <?php $form = ActiveForm::begin([
                'id' => 'reset-password-form',
                'options' => ['class' => 'form-horizontal'],
            ]); ?>

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <?= $form->field($model, 'password')->passwordInput([
                        'class' => 'form-control',
                        'placeholder' => 'New Password',
                        'id' => 'new_password'
                    ])->label(false) ?>
                    <span class="input-group-text border-left-0" style="cursor: pointer;"
                        onclick="togglePass('new_password', this)">
                        <i class="fas fa-eye text-muted"></i>
                    </span>
                </div>
            </div>

            <div class="mb-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                    <?= $form->field($model, 'password2')->passwordInput([
                        'class' => 'form-control',
                        'placeholder' => 'Confirm New Password',
                        'id' => 'confirm_password'
                    ])->label(false) ?>
                    <span class="input-group-text border-left-0" style="cursor: pointer;"
                        onclick="togglePass('confirm_password', this)">
                        <i class="fas fa-eye text-muted"></i>
                    </span>
                </div>
                <div class="form-text text-muted small fst-italic mt-2">
                    Password must be at least 6 characters with uppercase, number & special char.
                </div>
            </div>

            <div class="form-group">
                <?= Html::submitButton('Set New Password', ['class' => 'btn-auth']) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <div class="text-center mt-4">
                <a href="<?= \Yii::$app->request->baseUrl ?>/site/login" class="signin-link small">
                    <i class="fas fa-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * Password Visibility Toggle
 */
function togglePass(inputId, iconSpan) {
    const input = document.getElementById(inputId);
    const icon = iconSpan.querySelector('i');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>