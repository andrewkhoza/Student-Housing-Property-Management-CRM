<?php
// Register body class
$this->registerJs("$('body').addClass('auth-page-body');");

use yii\helpers\Html;
use kartik\form\ActiveForm;
use frontend\widgets\Alert;

$this->title = 'Create Account | ' . Yii::$app->params['siteName'];
?>

<div class="auth-bg">
    <div class="auth-card">
        <div class="auth-header">
            <a href="<?= \Yii::$app->request->baseUrl ?>/">
                <img src="<?= \Yii::$app->request->baseUrl ?>/images/rtech-logo-1.png" alt="Indalo Logo"
                    class="auth-logo">
            </a>
            <h3 class="auth-title">Begin Your Journey</h3>
            <p class="auth-subtitle">Join the Indalo Tribe and find your home away from home.</p>
        </div>

        <div class="auth-body">
            <?= Alert::widget() ?>

            <?php $form = ActiveForm::begin([
                'id' => 'signup-form',
                'options' => ['class' => 'form-horizontal', 'autocomplete' => 'off']
            ]); ?>
            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <?= $form->field($model, 'email')->textInput(['class' => 'form-control', 'placeholder' => 'Email Address'])->label(false) ?>
                </div>
            </div>

            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                    <?= $form->field($model2, 'phone')->textInput(['type' => 'number', 'class' => 'form-control', 'placeholder' => 'Phone Number'])->label(false) ?>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <?= $form->field($model, 'password')->passwordInput([
                            'class' => 'form-control', 
                            'placeholder' => 'Password', 
                            'id' => 'signup_password'
                        ])->label(false) ?>
                        <span class="input-group-text border-left-0" style="cursor: pointer;"
                            onclick="togglePass('signup_password', this)">
                            <i class="fas fa-eye text-muted"></i>
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <?= $form->field($model, 'password2')->passwordInput([
                            'class' => 'form-control', 
                            'placeholder' => 'Confirm', 
                            'id' => 'signup_confirm'
                        ])->label(false) ?>
                        <span class="input-group-text border-left-0" style="cursor: pointer;"
                            onclick="togglePass('signup_confirm', this)">
                            <i class="fas fa-eye text-muted"></i>

                        </span>
                    </div>
                </div>
            </div>

            <div class="text-center mb-4">
                <small class="text-muted fst-italic">
                    Use 6+ characters with a mix of uppercase, numbers, and symbols.
                </small>
            </div>

            <?= Html::submitButton('Create Indalo Account', ['class' => 'btn-auth', 'name' => 'signup-button']) ?>

            <?php ActiveForm::end(); ?>

            <div class="text-center mt-4">
                <p class="text-muted mb-0">Already a member?
                    <a href="<?= \Yii::$app->request->baseUrl ?>/site/login" class="signin-link">Sign In</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
/** * Password Visibility Toggle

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