<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap5\ActiveForm */
/* @var $model \frontend\models\ContactForm */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;
use yii\captcha\Captcha;

$this->title = 'Contact Us | Indalo';
?>

<div class="site-contact bg-light min-vh-100 pb-5">

    <div class="position-relative py-5 bg-white border-bottom">
        <div class="container text-center">
            <span class="text-uppercase fw-bold text-warning small tracking-wider" style="letter-spacing: 2px;">
                We're Here To Help
            </span>
            <h1 class="display-4 fw-bold mb-3"
                style="font-family: 'Playfair Display', serif; color: var(--indalo-purple);">
                Get in Touch
            </h1>
            <p class="lead text-muted mx-auto" style="max-width: 600px;">
                Have questions about availability, NSFAS accreditation, or just want to see the place? Drop us a
                message.
            </p>
        </div>
    </div>

    <div class="container py-5 mt-n5" style="margin-top: -30px;">
        <div class="row g-5">

            <div class="col-lg-7">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden h-100">
                    <div class="card-body p-5">
                        <h4 class="fw-bold mb-4" style="color: var(--indalo-purple);">Send us a Message</h4>

                        <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <?= $form->field($model, 'name')->textInput([
                                        'class' => 'form-control bg-light border-0 py-3 rounded-3',
                                        'placeholder' => 'Your Name'
                                    ])->label('Full Name', ['class' => 'fw-bold small text-muted']) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, 'email')->textInput([
                                        'class' => 'form-control bg-light border-0 py-3 rounded-3',
                                        'placeholder' => 'name@example.com'
                                    ])->label('Email Address', ['class' => 'fw-bold small text-muted']) ?>
                            </div>
                        </div>

                        <?= $form->field($model, 'subject')->textInput([
                                'class' => 'form-control bg-light border-0 py-3 rounded-3',
                                'placeholder' => 'e.g. Availability for 2025'
                            ])->label('Subject', ['class' => 'fw-bold small text-muted']) ?>

                        <?= $form->field($model, 'body')->textarea([
                                'rows' => 5, 
                                'class' => 'form-control bg-light border-0 rounded-3',
                                'placeholder' => 'How can we help you?'
                            ])->label('Message', ['class' => 'fw-bold small text-muted']) ?>

                        <div class="mb-4">
                            <?= $form->field($model, 'verify')->widget(Captcha::class, [
                                    'template' => '<div class="row"><div class="col-lg-4">{image}</div><div class="col-lg-8">{input}</div></div>',
                                    'options' => ['class' => 'form-control bg-light border-0 py-3 rounded-3', 'placeholder' => 'Enter code']
                                ])->label('Security Check', ['class' => 'fw-bold small text-muted']) ?>
                        </div>

                        <div class="d-grid">
                            <?= Html::submitButton('Send Message', ['class' => 'btn btn-indalo rounded-pill py-3 fw-bold shadow-sm', 'name' => 'contact-button']) ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">

                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h5 class="fw-bold mb-4">Contact Details</h5>

                    <div class="d-flex align-items-start mb-4">
                        <div class="p-3 rounded-circle bg-light me-3 text-warning">
                            <i class="fas fa-phone-alt fa-lg"></i>
                        </div>
                        <div>
                            <span class="d-block fw-bold text-dark">Call Us</span>
                            <a href="tel:0137418338" class="text-muted text-decoration-none">(013) 741 8338</a>
                            <div class="small text-muted mt-1">Mon-Fri: 08:00 - 17:00</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="p-3 rounded-circle bg-light me-3" style="color: var(--indalo-rose);">
                            <i class="fas fa-envelope fa-lg"></i>
                        </div>
                        <div>
                            <span class="d-block fw-bold text-dark">Email Us</span>
                            <a href="mailto:info@indalo.co.za"
                                class="text-muted text-decoration-none">info@indalo.co.za</a>
                            <div class="small text-muted mt-1">Applications & Enquiries</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start">
                        <div class="p-3 rounded-circle bg-light me-3" style="color: var(--indalo-purple);">
                            <i class="fas fa-map-marker-alt fa-lg"></i>
                        </div>
                        <div>
                            <span class="d-block fw-bold text-dark">Visit Head Office</span>
                            <p class="text-muted mb-0 small">
                                ERF 241 Sonheuwel Township<br>
                                P.O Box 1873<br>
                                Kanyamazane, 1214
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5 mt-4 text-center">
        <h4 class="fw-bold mb-3">Common Questions</h4>
        <p class="text-muted mb-4">Before you send an email, check if we've already answered your question.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="#" class="btn btn-outline-dark rounded-pill px-4">How do I apply?</a>
            <a href="#" class="btn btn-outline-dark rounded-pill px-4">Is electricity included?</a>
            <a href="#" class="btn btn-outline-dark rounded-pill px-4">Guest Policy</a>
        </div>
    </div>

</div>