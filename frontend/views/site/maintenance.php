<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm; // Using Bootstrap 5 Form

$this->title = 'Report Maintenance | Indalo';
?>

<div class="maintenance-create bg-light min-vh-100 pb-5">

    <div class="bg-white border-bottom py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <span class="badge bg-warning text-dark mb-2 rounded-pill px-3">Student Support</span>
                    <h1 class="display-5 fw-bold mb-3"
                        style="font-family: 'Playfair Display', serif; color: var(--indalo-purple);">
                        Something Broken?
                    </h1>
                    <p class="text-muted lead">
                        Don't worry, we'll fix it. Please provide as much detail as possible so our team can bring the
                        right tools.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-n5" style="margin-top: -30px;">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-5">

                        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

                        <h5 class="fw-bold mb-4 text-dark border-bottom pb-2">1. What's the issue?</h5>

                        <div class="row g-3 mb-4">
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="Maintenance[category]" id="cat1"
                                    value="Plumbing" autocomplete="off" checked>
                                <label class="btn btn-outline-light text-dark w-100 p-3 border h-100" for="cat1">
                                    <i class="fas fa-faucet fa-2x mb-2 text-primary"></i><br>
                                    <span class="small fw-bold">Plumbing</span>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="Maintenance[category]" id="cat2"
                                    value="Electrical" autocomplete="off">
                                <label class="btn btn-outline-light text-dark w-100 p-3 border h-100" for="cat2">
                                    <i class="fas fa-bolt fa-2x mb-2 text-warning"></i><br>
                                    <span class="small fw-bold">Electrical</span>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="Maintenance[category]" id="cat3"
                                    value="Furniture" autocomplete="off">
                                <label class="btn btn-outline-light text-dark w-100 p-3 border h-100" for="cat3">
                                    <i class="fas fa-couch fa-2x mb-2" style="color: var(--indalo-rose)"></i><br>
                                    <span class="small fw-bold">Furniture</span>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="Maintenance[category]" id="cat4"
                                    value="Other" autocomplete="off">
                                <label class="btn btn-outline-light text-dark w-100 p-3 border h-100" for="cat4">
                                    <i class="fas fa-question-circle fa-2x mb-2 text-secondary"></i><br>
                                    <span class="small fw-bold">Other</span>
                                </label>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-4 text-dark border-bottom pb-2 pt-3">2. Description</h5>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <?= $form->field($model, 'subject')->textInput([
                                    'class' => 'form-control form-control-lg bg-light border-0 rounded-3',
                                    'placeholder' => 'e.g. Leaking tap in Room 104'
                                ])->label('Short Subject', ['class' => 'fw-bold small text-muted']) ?>
                            </div>

                            <div class="col-md-12">
                                <?= $form->field($model, 'description')->textarea([
                                    'rows' => 5, 
                                    'class' => 'form-control bg-light border-0 rounded-3',
                                    'placeholder' => 'Please describe the problem...'
                                ])->label('Detailed Description', ['class' => 'fw-bold small text-muted']) ?>
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold small text-muted mb-2">Priority Level</label>
                                <select name="Maintenance[priority]"
                                    class="form-select form-select-lg bg-light border-0 rounded-3">
                                    <option value="Low">Low (It can wait)</option>
                                    <option value="Medium" selected>Medium (Annoying)</option>
                                    <option value="High">High (Urgent)</option>
                                    <option value="Emergency">Emergency (Safety Risk)</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold small text-muted mb-2">Best time to fix?</label>
                                <select name="Maintenance[preferred_time]"
                                    class="form-select form-select-lg bg-light border-0 rounded-3">
                                    <option value="Morning">Morning (8am - 12pm)</option>
                                    <option value="Afternoon">Afternoon (12pm - 4pm)</option>
                                    <option value="Anytime" selected>Anytime (I have a spare key)</option>
                                </select>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-4 text-dark border-bottom pb-2 pt-4">3. Evidence (Optional)</h5>

                        <div class="mb-4">
                            <label for="formFile" class="form-label text-muted small">Upload a photo/video so we know
                                what tools to bring.</label>
                            <input class="form-control form-control-lg" type="file" id="formFile"
                                name="Maintenance[file]">
                        </div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-indalo btn-lg rounded-pill fw-bold shadow-sm py-3">
                                <i class="fas fa-paper-plane me-2"></i> Submit Request
                            </button>
                        </div>

                        <?php ActiveForm::end(); ?>

                    </div>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted small">
                        Is it an emergency? (e.g. Burst pipe, Fire, Gas leak)<br>
                        <span class="fw-bold text-danger"><i class="fas fa-phone-alt me-1"></i> Call Emergency Line: 082
                            123 4567</span>
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
/* Custom radio button styling to look like selected cards */
.btn-check:checked+.btn-outline-light {
    background-color: rgba(157, 133, 168, 0.1);
    /* Light Purple bg */
    border-color: var(--indalo-purple) !important;
    color: var(--indalo-purple) !important;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}
</style>