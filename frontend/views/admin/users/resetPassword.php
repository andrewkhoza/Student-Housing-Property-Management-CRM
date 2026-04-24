<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;
use frontend\widgets\Alert;

/* @var $this yii\web\View */
/* @var $model \frontend\models\ResetPasswordForm */

$this->title = 'Secure Your Account';
?>

<div class="reset-password-container pb-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                <?= Html::encode($this->title) ?>
            </h2>
            <p class="text-muted">Create a strong password to keep your Tribe account safe.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="col-12 px-0">
                <?= Alert::widget() ?>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="bg-indalo-gradient" style="height: 5px; width: 100%;"></div>

                <div class="card-body p-4 p-md-5">
                    <p class="small text-muted mb-4">
                        <i class="fas fa-info-circle me-2 text-indalo-rose"></i>
                        Your password must be at least <strong>6 characters</strong> and include an <strong>uppercase
                            letter</strong> and a <strong>number</strong>.
                    </p>

                    <?php $form = ActiveForm::begin([
                        'id' => 'reset-password-form',
                    ]); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'password', [
                            'enableAjaxValidation' => true,
                            'addon' => [
                                'append' => ['content' => '<i class="fa fa-eye-slash text-muted cursor-pointer toggle-password" data-target="password-input"></i>']
                            ]
                        ])->passwordInput([
                            'id' => 'password-input',
                            'class' => 'form-control form-control-lg bg-light border-0 rounded-3', 
                            'placeholder' => 'New Password'
                        ])->label('New Password', ['class' => 'fw-bold small text-muted']) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'password2', [
                            'enableAjaxValidation' => true,
                            'addon' => [
                                'append' => ['content' => '<i class="fa fa-eye-slash text-muted cursor-pointer toggle-password" data-target="confirm-input"></i>']
                            ]
                        ])->passwordInput([
                            'id' => 'confirm-input',
                            'class' => 'form-control form-control-lg bg-light border-0 rounded-3', 
                            'placeholder' => 'Confirm New Password'
                        ])->label('Confirm Password', ['class' => 'fw-bold small text-muted']) ?>
                    </div>

                    <div class="d-flex flex-column gap-3 mt-4">
                        <?= Html::submitButton('Save New Password', [
                            'class' => 'btn btn-indalo-purple btn-lg rounded-pill fw-bold shadow-sm'
                        ]) ?>

                        <button type="button" class="btn btn-soft-peach btn-sm rounded-pill createrandompass">
                            <i class="fas fa-magic me-2"></i> Suggest Strong Password
                        </button>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// Modern Password Toggle & Generator Script
$this->registerJs("
    // Toggle Password Visibility
    $('.toggle-password').click(function() {
        let targetId = $(this).data('target');
        let input = $('#' + targetId);
        let icon = $(this);
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        }
    });

    // Branded Password Generator
    function generateTribePassword(length = 12) {
        const charset = \"abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*\";
        let retVal = \"\";
        for (let i = 0, n = charset.length; i < length; ++i) {
            retVal += charset.charAt(Math.floor(Math.random() * n));
        }
        return retVal;
    }

    $('.createrandompass').click(function() {
        const newPass = generateTribePassword();
        $('#password-input, #confirm-input').val(newPass).attr('type', 'text');
        $('.toggle-password').removeClass('fa-eye-slash').addClass('fa-eye');
        
        // Visual feedback
        $(this).text('Password Generated!').addClass('text-success');
        setTimeout(() => { $(this).html('<i class=\"fas fa-magic me-2\"></i> Suggest Strong Password').removeClass('text-success'); }, 2000);
    });
"); 
?>