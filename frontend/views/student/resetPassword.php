<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;
use frontend\widgets\Alert;

/* @var $this yii\web\View */
/* @var $model \frontend\models\ResetPasswordFormAdmin */

$this->title = 'Reset Password';
?>

<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap"
    rel="stylesheet">

<style>
body {
    font-family: 'Inter', sans-serif;
    background-color: #f8f9fa;
}

h1,
h2,
h3,
h4,
h5 {
    font-family: 'Playfair Display', serif;
}

.text-indalo-purple {
    color: var(--indalo-purple);
}

.bg-soft-purple {
    background-color: rgba(75, 44, 96, 0.1);
}

.btn-indalo {
    background-color: var(--indalo-purple);
    color: #fff;
    border: none;
    transition: all 0.3s ease;
}

.btn-indalo:hover {
    background-color: #3a224b;
    color: #fff;
    transform: translateY(-2px);
}

.form-control {
    border-radius: 10px;
    padding: 12px 15px;
    border: 1px solid #eee;
    background-color: #fcfcfc;
}

.form-control:focus {
    border-color: var(--indalo-purple);
    box-shadow: 0 0 0 0.2rem rgba(75, 44, 96, 0.1);
}

.input-group-text {
    border-radius: 0 10px 10px 0;
    border: 1px solid #eee;
    background: #fff;
}
</style>

<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-indalo-purple">
                <?= Html::encode($this->title) ?>
            </h2>
            <p class="text-muted">Update security credentials for this account.</p>
        </div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Settings</a></li>
                <li class="breadcrumb-item active" aria-current="page">Reset Password</li>
            </ol>
        </nav>
    </div>

    <div class="col-12 px-0">
        <?= Alert::widget() ?>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-5">

                    <div class="text-center mb-4">
                        <div class="bg-soft-purple text-indalo-purple mx-auto p-3 rounded-circle mb-3"
                            style="width: 80px; height: 80px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-lock fa-2x"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Create New Password</h5>
                        <p class="text-muted small">
                            Password must be at least 6 characters long and include<br>
                            <strong>1 Uppercase Letter</strong> and <strong>1 Number</strong>.
                        </p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'password', [
                                'addon' => ['append' => ['content' => '<span class="input-group-text border-start-0"><i class="fas fa-eye toggle-password" style="cursor:pointer;" data-target="resetpasswordformadmin-password"></i></span>']]
                            ])->passwordInput(['class' => 'form-control border-end-0', 'placeholder' => 'New Password'])->label('New Password') ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'password2', [
                                'addon' => ['append' => ['content' => '<span class="input-group-text border-start-0"><i class="fas fa-eye toggle-password" style="cursor:pointer;" data-target="resetpasswordformadmin-password2"></i></span>']]
                            ])->passwordInput(['class' => 'form-control border-end-0', 'placeholder' => 'Confirm New Password'])->label('Confirm Password') ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm createrandompass">
                            <i class="fas fa-magic me-1"></i> Generate Random
                        </button>

                        <?= Html::submitButton('Save Password', ['class' => 'btn btn-indalo rounded-pill px-5 shadow-sm fw-bold']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>

<?php $this->registerJs("
    // 1. Random Password Generator
    function randomPassword(length) {
        var chars1 = \"abcdefghijklmnopqrstuvwxyz\";
        var chars2 = \"!@#$%^&*()-+\";
        var chars3 = \"ABCDEFGHIJKLMNOPQRSTUVWXYZ\";
        var chars4 = \"1234567890\";
        var pass = \"\";
        for (var x = 0; x < Math.ceil(length/4); x++) {
            pass += chars1.charAt(Math.floor(Math.random() * chars1.length));
            pass += chars2.charAt(Math.floor(Math.random() * chars2.length));
            pass += chars3.charAt(Math.floor(Math.random() * chars3.length));
            pass += chars4.charAt(Math.floor(Math.random() * chars4.length));
        }
        return pass;
    }

    // 2. Generate Button Click Event
    $('.createrandompass').click(function(){
        var passwordgen = randomPassword(12);
        
        // Target the specific IDs used by ResetPasswordFormAdmin
        var p1 = $('#resetpasswordformadmin-password');
        var p2 = $('#resetpasswordformadmin-password2');
        
        p1.val(passwordgen).attr('type','text');
        p2.val(passwordgen).attr('type','text');
        
        // Change icons to show unlocked state
        $('.toggle-password').removeClass('fa-eye').addClass('fa-eye-slash');
    });

    // 3. Toggle Password Visibility (Eye Icon)
    $('.toggle-password').click(function() {
        var targetId = '#' + $(this).data('target');
        var input = $(targetId);
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            $(this).removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            $(this).removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
"); ?>