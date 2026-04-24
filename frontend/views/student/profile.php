<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use kartik\date\DatePicker;
use frontend\widgets\Alert;


/* @var $this yii\web\View */
/* @var $user common\models\User */
/* @var $userinfo app\models\StudentInfo */

$this->title = 'My Profile';
?>
<div class="col-12" style="padding:0 20px;">
    <?= Alert::widget() ?>
</div>
<div class="container mt-4 mb-5">

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 text-center h-100">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center text-indalo-purple"
                            style="width: 120px; height: 120px; font-size: 3rem;">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>

                    <h4 class="fw-bold text-indalo-purple mb-1">
                        <?= Html::encode($userinfo->name . ' ' . $userinfo->lastname) ?>
                    </h4>
                    <p class="text-muted mb-3"><?= Html::encode($user->email) ?></p>

                    <div class="badge bg-indalo-purple px-3 py-2 rounded-pill mb-4">
                        Student
                    </div>

                    <div class="text-start border-top pt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Student No:</span>
                            <span
                                class="fw-bold small"><?= Html::encode($userinfo->student_number ?? 'Not Set') ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">ID Number:</span>
                            <span class="fw-bold small"><?= Html::encode($userinfo->id_number ?? 'Not Set') ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Phone:</span>
                            <span class="fw-bold small"><?= Html::encode($userinfo->phone ?? 'Not Set') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                        <i class="fas fa-edit me-2"></i> Update Personal Details
                    </h5>
                    <p class="text-muted small">Manage your account information and contact details.</p>
                </div>

                <div class="card-body p-4">
                    <?php $form = ActiveForm::begin([
                        'id' => 'profile-form',
                        'options' => ['class' => 'needs-validation'],
                        'fieldConfig' => [
                            'template' => "{label}\n{input}\n{error}",
                            'labelOptions' => ['class' => 'form-label small text-muted fw-bold text-uppercase'],
                            'inputOptions' => ['class' => 'form-control rounded-3'],
                        ],
                    ]); ?>

                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Login Details</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <?= $form->field($user, 'email')->textInput([
                                'maxlength' => true, 
                                'placeholder' => 'name@example.com'
                            ])->label('Email Address (Username)') ?>
                            <div class="form-text small"><i class="fas fa-info-circle me-1"></i> Your email is used to
                                log in.</div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Personal Information</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <?= $form->field($userinfo, 'name')->textInput(['maxlength' => true]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($userinfo, 'lastname')->textInput(['maxlength' => true]) ?>
                        </div>

                        <div class="col-md-6">
                            <?= $form->field($userinfo, 'id_number')->textInput(['maxlength' => 15]) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($userinfo, 'phone')->textInput(['maxlength' => true]) ?>
                        </div>

                        <div class="col-md-6">
                            <?= $form->field($userinfo, 'gender')->dropDownList([
                                'Female' => 'Female',
                                'Male' => 'Male',
                            ], ['prompt' => 'Select Gender']) ?>
                        </div>

                        <div class="col-md-6">
                            <?= $form->field($userinfo, 'dob')->widget(DatePicker::classname(), [
                                'options' => ['placeholder' => 'YYYY-MM-DD'],
                                'pluginOptions' => [
                                    'autoclose' => true,
                                    'format' => 'yyyy-mm-dd',
                                    'endDate' => '-16y', // Validate age logic if needed
                                    'orientation' => 'bottom left'
                                ]
                            ])->label('Date of Birth') ?>
                        </div>

                        <div class="col-12">
                            <?= $form->field($userinfo, 'address')->textarea(['rows' => 2]) ?>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Next of Kin / Emergency Contact</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <?= $form->field($userinfo, 'next_of_kin_name')->textInput(['placeholder' => 'Parent or Guardian Name']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($userinfo, 'next_of_kin_cell')->textInput(['placeholder' => 'Contact Number']) ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end pt-3 border-top">
                        <?= Html::submitButton('<i class="fas fa-save me-2"></i> Save Changes', [
                            'class' => 'btn btn-indalo rounded-pill px-5 shadow-sm'
                        ]) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>