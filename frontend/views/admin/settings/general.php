<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;

$this->title = 'General Configuration | ' . Yii::$app->params['siteName'];
?>

<div class="general-config-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">System Configuration
            </h2>
            <p class="text-muted">Global settings that control the portal's behavior and financial logic.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-soft-purple text-indalo-purple p-2 px-3 rounded-pill">
                <i class="fas fa-shield-alt me-1"></i> Secure Environment
            </span>
        </div>
    </div>

    <?php $form = ActiveForm::begin(['id' => 'general-config-form']); ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Intake & Applications</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="fw-bold small text-muted mb-2">Application Status</label>
                            <select class="form-select bg-light border-0 py-2 rounded-3">
                                <option value="open">Open (Accepting New Tribe)</option>
                                <option value="closed" selected>Closed (Intake Paused)</option>
                                <option value="maintenance">Maintenance Mode</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold small text-muted mb-2">Current Academic Year</label>
                            <input type="number" class="form-control bg-light border-0 py-2 rounded-3" value="2026">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="waitlistToggle" checked>
                                <label class="form-check-label small fw-bold" for="waitlistToggle">Enable Waitlist when
                                    capacity is reached</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Financial Defaults</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="fw-bold small text-muted mb-2">Default Deposit (ZAR)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">R</span>
                                <input type="text" class="form-control bg-light border-0 py-2" value="2500.00">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold small text-muted mb-2">Lease Admin Fee</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">R</span>
                                <input type="text" class="form-control bg-light border-0 py-2" value="150.00">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="fw-bold small text-muted mb-2">NSFAS Cap (Monthly)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">R</span>
                                <input type="text" class="form-control bg-light border-0 py-2" value="4500.00">
                            </div>
                            <small class="text-muted">Maximum monthly allowance permitted by NSFAS for this
                                region.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Tribe Contact Identity</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="fw-bold small text-muted mb-2">Official Support Email</label>
                        <input type="email" class="form-control bg-light border-0 py-2 rounded-3"
                            value="support@indalotribe.co.za">
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold small text-muted mb-2">Emergency Contact No.</label>
                        <input type="text" class="form-control bg-light border-0 py-2 rounded-3"
                            value="+27 13 123 4567">
                    </div>
                    <div class="mb-0">
                        <label class="fw-bold small text-muted mb-2">VAT Registration No.</label>
                        <input type="text" class="form-control bg-light border-0 py-2 rounded-3" value="4420123456">
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-lg rounded-4 bg-indalo-gradient text-white">
                <div class="card-body p-4 text-center">
                    <i class="fas fa-save fa-3x mb-3 opacity-50"></i>
                    <h5 class="fw-bold">Ready to sync?</h5>
                    <p class="small opacity-75">Saving these changes will immediately update the logic across the
                        Student and Manager portals.</p>
                    <button type="submit"
                        class="btn btn-light w-100 rounded-pill py-2 fw-bold text-indalo-purple">Update
                        Configuration</button>
                </div>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>