<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;

$this->title = 'Log a Maintenance Fault | ' . Yii::$app->params['siteName'];
?>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600&display=swap"
    rel="stylesheet">

<div class="maintenance-container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">

            <div class="text-center mb-4">
                <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Report a Fault
                </h2>
                <p class="text-muted">Is something not quite right? Let our Tribe technicians know.</p>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">

                    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

                    <h5 class="fw-bold mb-4 text-indalo-purple border-bottom pb-2"
                        style="font-family: 'Playfair Display', serif;">
                        1. What's the issue?
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <input type="radio" class="btn-check" name="Maintenance[category]" id="cat1"
                                value="Plumbing" autocomplete="off" checked>
                            <label class="btn btn-outline-light text-dark w-100 p-3 border h-100 category-selector"
                                for="cat1">
                                <i class="fas fa-faucet fa-2x mb-2 text-indalo-purple"></i><br>
                                <span class="small fw-bold">Plumbing</span>
                            </label>
                        </div>
                        <div class="col-6 col-md-3">
                            <input type="radio" class="btn-check" name="Maintenance[category]" id="cat2"
                                value="Electrical" autocomplete="off">
                            <label class="btn btn-outline-light text-dark w-100 p-3 border h-100 category-selector"
                                for="cat2">
                                <i class="fas fa-bolt fa-2x mb-2 text-indalo-peach"></i><br>
                                <span class="small fw-bold">Electrical</span>
                            </label>
                        </div>
                        <div class="col-6 col-md-3">
                            <input type="radio" class="btn-check" name="Maintenance[category]" id="cat3"
                                value="Furniture" autocomplete="off">
                            <label class="btn btn-outline-light text-dark w-100 p-3 border h-100 category-selector"
                                for="cat3">
                                <i class="fas fa-couch fa-2x mb-2" style="color: var(--indalo-rose)"></i><br>
                                <span class="small fw-bold">Furniture</span>
                            </label>
                        </div>
                        <div class="col-6 col-md-3">
                            <input type="radio" class="btn-check" name="Maintenance[category]" id="cat4" value="Other"
                                autocomplete="off">
                            <label class="btn btn-outline-light text-dark w-100 p-3 border h-100 category-selector"
                                for="cat4">
                                <i class="fas fa-question-circle fa-2x mb-2 text-secondary"></i><br>
                                <span class="small fw-bold">Other</span>
                            </label>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-4 text-indalo-purple border-bottom pb-2 pt-3"
                        style="font-family: 'Playfair Display', serif;">
                        2. Description
                    </h5>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <?= $form->field($model, 'subject')->textInput([
                                'class' => 'form-control form-control-lg bg-light border-0 rounded-3',
                                'placeholder' => 'e.g. Leaking tap in Room 104'
                            ])->label('Short Subject', ['class' => 'fw-bold small text-muted']) ?>
                        </div>

                        <div class="col-md-12">
                            <?= $form->field($model, 'description')->textarea([
                                'rows' => 4, 
                                'class' => 'form-control bg-light border-0 rounded-3',
                                'placeholder' => 'Please describe the problem in more detail...'
                            ])->label('Detailed Description', ['class' => 'fw-bold small text-muted']) ?>
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold small text-muted mb-2">Priority Level</label>
                            <select name="Maintenance[priority]"
                                class="form-select form-select-lg bg-light border-0 rounded-3">
                                <option value="Low">Low (Non-urgent)</option>
                                <option value="Medium" selected>Medium (Affecting daily life)</option>
                                <option value="High">High (Urgent Repair)</option>
                                <option value="Emergency">Emergency (Safety Risk)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="fw-bold small text-muted mb-2">Best time to fix?</label>
                            <select name="Maintenance[preferred_time]"
                                class="form-select form-select-lg bg-light border-0 rounded-3">
                                <option value="Morning">Morning (8am - 12pm)</option>
                                <option value="Afternoon">Afternoon (12pm - 4pm)</option>
                                <option value="Anytime" selected>Anytime (Access permitted)</option>
                            </select>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-4 text-indalo-purple border-bottom pb-2 pt-4"
                        style="font-family: 'Playfair Display', serif;">
                        3. Evidence (Optional)
                    </h5>

                    <div class="mb-4">
                        <label for="formFile" class="form-label text-muted small">Upload a photo so our Tribe
                            technicians can bring the right tools.</label>
                        <input class="form-control form-control-lg border-2 border-dashed" type="file" id="formFile"
                            name="Maintenance[file]">
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-auth btn-lg rounded-pill fw-bold shadow-sm py-3">
                            <i class="fas fa-paper-plane me-2"></i> Submit Tribe Request
                        </button>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>
        </div>
    </div>
</div>