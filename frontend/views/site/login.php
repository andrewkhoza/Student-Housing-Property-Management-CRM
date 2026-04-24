<?php
// Apply the body class to remove scrolling and the top white bar
$this->registerJs("$('body').addClass('auth-page-body');");

use yii\helpers\Html;
use kartik\form\ActiveForm;
use frontend\widgets\Alert;

$this->title = 'Log In | ' . Yii::$app->params['siteName'];
?>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<div class="auth-bg">
    <ul class="bg-circles">
        <li></li><li></li><li></li><li></li><li></li>
    </ul>

    <div class="auth-card">
        <div class="auth-header">
            <a href="<?= \Yii::$app->request->baseUrl ?>/">
                <img src="<?= \Yii::$app->request->baseUrl ?>/images/rtech-logo-1.png" alt="Indalo Logo" class="auth-logo">
            </a>
            <h3 class="auth-title">Welcome Back</h3>
            <p class="auth-subtitle">Sign in to your Indalo home account.</p>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <?php $form = ActiveForm::begin([
                'id' => 'loginform',
                'validateOnSubmit' => false,
                'options' => ['class' => 'form-horizontal', 'autocomplete' => 'off']
            ]); ?>

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <?= $form->field($model, 'username')->textInput(['class' => 'form-control', 'placeholder' => 'Email Address'])->label(false) ?>
                </div>
            </div>

            <div class="mb-2">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <?= $form->field($model, 'password')->passwordInput([
                        'class' => 'form-control', 
                        'placeholder' => 'Password',
                        'id' => 'login_password'
                    ])->label(false) ?>
                    <span class="input-group-text border-left-0" style="cursor: pointer;" onclick="toggleLoginPass()">
                        <i class="fas fa-eye text-muted" id="eyeIcon"></i>
                    </span>
                </div>
            </div>

            <div class="text-end mb-4">
                <a href="<?= \Yii::$app->request->baseUrl ?>/site/request-password-reset" class="text-muted small text-decoration-none">
                    Forgot Password?
                </a>
            </div>

            <?= Html::submitButton('Sign In', ['class' => 'btn-auth', 'name' => 'login-btn']) ?>

            <?php ActiveForm::end(); ?>

            <div class="text-center mt-4">
                <p class="text-muted mb-0">Don't have an account?
                    <a href="<?= \Yii::$app->request->baseUrl ?>/site/signup" class="signin-link">Create One</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * Password Visibility Toggle for Login
 */
function toggleLoginPass() {
    const input = document.getElementById('login_password');
    const icon = document.getElementById('eyeIcon');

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