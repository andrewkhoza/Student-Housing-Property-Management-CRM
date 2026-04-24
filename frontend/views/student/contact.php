<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\captcha\Captcha;
use app\models\UserInfo;

/* @var $this yii\web\View */
/* @var $model app\models\Enquiries */

// Pre-fetching student info for the ticket
$this->title = 'Create Support Ticket | ' . Yii::$app->params['siteName'];
?>

<div class="create-ticket-page pb-5">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= \yii\helpers\Url::to(['/enquiries/index-pending']) ?>"
                        class="text-indalo-purple">My Tickets</a></li>
                <li class="breadcrumb-item active" aria-current="page">New Ticket</li>
            </ol>
        </nav>
        <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">New Support Request</h2>
        <p class="text-muted">Fill in the details below. A Tribe manager will review your request shortly.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4" style="color: var(--indalo-purple);">Ticket Details</h4>

                    <?php $form = ActiveForm::begin(['id' => 'create-ticket-form']); ?>

                    <div class="row g-3">
                        <div class="col-md-12 mb-2">
                            <label class="fw-bold small text-muted mb-2">Issue Category</label>
                            <?= $form->field($model, 'category')->dropDownList([
                                'Finance' => 'Finance & NSFAS Queries',
                                'Room' => 'Room Assignment / Roommates',
                                'Lease' => 'Lease & Documentation',
                                'Maintenance' => 'Maintenance Follow-up',
                                'General' => 'General Enquiry',
                                'Emergency' => 'Safety & Security'
                            ], [
                                'class' => 'form-select bg-light border-0 py-3 rounded-3',
                                'prompt' => 'What does this relate to?'
                            ])->label(false) ?>
                        </div>

                        <div class="col-md-12">
                            <?= $form->field($model, 'subject')->textInput([
                                    'class' => 'form-control bg-light border-0 py-3 rounded-3',
                                    'placeholder' => 'e.g., Question regarding my July statement'
                                ])->label('Short Summary', ['class' => 'fw-bold small text-muted']) ?>
                        </div>

                        <div class="col-md-12">
                            <?= $form->field($model, 'body')->textarea([
                                    'rows' => 6, 
                                    'class' => 'form-control bg-light border-0 rounded-3',
                                    'placeholder' => 'Please provide as much detail as possible so we can help you faster...'
                                ])->label('Detailed Description', ['class' => 'fw-bold small text-muted']) ?>
                        </div>

                        <div class="col-md-6 d-none">
                            <?= $form->field($model, 'name')->hiddenInput(['value' => $userinfo->name])->label(false) ?>
                            <?= $form->field($model, 'email')->hiddenInput(['value' => Yii::$app->user->identity->email])->label(false) ?>
                        </div>

                        <div class="col-md-12 mb-3">
                            <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
                                'template' => '<div class="row align-items-center"><div class="col-lg-4 col-md-5 mb-2">{image}</div><div class="col-lg-8 col-md-7">{input}</div></div>',
                                'options' => ['class' => 'form-control bg-light border-0 py-3 rounded-3', 'placeholder' => 'Enter security code']
                            ])->label('Verify you are part of the Tribe', ['class' => 'fw-bold small text-muted']) ?>
                        </div>

                        <div class="d-grid mt-4">
                            <?= Html::submitButton('<i class="fas fa-paper-plane me-2"></i> Open Support Ticket', [
                                'class' => 'btn btn-indalo rounded-pill py-3 fw-bold shadow-sm',
                                'name' => 'create-ticket-button'
                            ]) ?>
                        </div>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 mb-4"
                style="background: linear-gradient(135deg, var(--indalo-rose) 0%, var(--indalo-purple) 100%);">
                <div class="card-body p-4 text-white">
                    <h5 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif;">Tribe Support Tips</h5>
                    <ul class="list-unstyled small opacity-90">
                        <li class="mb-3"><i class="fas fa-check-circle me-2"></i> <strong>Be Specific:</strong> Include
                            dates or room numbers if applicable.</li>
                        <li class="mb-3"><i class="fas fa-check-circle me-2"></i> <strong>One Issue Per Ticket:</strong>
                            This helps us assign the right person.</li>
                        <li class="mb-0"><i class="fas fa-check-circle me-2"></i> <strong>Response Time:</strong> We
                            usually reply within 24 business hours.</li>
                    </ul>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-soft-peach">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-indalo-text mb-2"><i
                            class="fas fa-exclamation-triangle me-2 text-indalo-peach"></i> Urgent Issue?</h6>
                    <p class="small text-muted mb-0">For immediate safety concerns or lockouts, please contact the
                        Resident Manager on duty directly at <strong>+27 13 123 4567</strong>.</p>
                </div>
            </div>
        </div>
    </div>
</div>