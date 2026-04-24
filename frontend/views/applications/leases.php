<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Applications */

$this->title = 'My Lease Agreement';
$isSigned = ($model->status === 'approved'); // Assuming 'approved' means signed
?>

<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                Lease Agreement
            </h2>
            <p class="text-muted">Review and sign your residence contract for <?= $model->academic_year ?>.</p>
        </div>
        <?= Html::a('<i class="fas fa-arrow-left me-2"></i> Back to Dashboard', ['index'], ['class' => 'btn btn-outline-secondary rounded-pill px-4']) ?>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white p-4 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-1">
                                <?= $model->allocatedProperty ? $model->allocatedProperty->name : 'Indalo Residence' ?>
                            </h5>
                            <div class="small text-muted">
                                Unit Type: <strong><?= $model->type ?></strong> | Duration:
                                <strong><?= $model->lease_period ?> Months</strong>
                            </div>
                        </div>
                        <?php if ($isSigned): ?>
                        <span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i>
                            ACTIVE LEASE</span>
                        <?php else: ?>
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i
                                class="fas fa-clock me-1"></i> PENDING SIGNATURE</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-body p-5 text-center bg-light">
                    <div class="py-4">
                        <i class="fas fa-file-contract fa-4x text-indalo-purple opacity-50 mb-3"></i>
                        <h4 class="fw-bold">2026 Student Lease Agreement</h4>
                        <p class="text-muted mb-4">
                            Reference: LEASE-<?= $model->id ?>-<?= $model->academic_year ?>
                        </p>

                        <div class="d-flex justify-content-center gap-3">
                            <?= Html::a('<i class="fas fa-eye me-2"></i> Preview Document', ['preview-lease', 'id' => $model->id], [
                                'class' => 'btn btn-outline-dark rounded-pill px-4',
                                'target' => '_blank'
                            ]) ?>

                            <?= Html::a('<i class="fas fa-download me-2"></i> Download PDF', ['download-lease', 'id' => $model->id], [
                                'class' => 'btn btn-dark rounded-pill px-4'
                            ]) ?>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white p-4 border-top">
                    <?php if ($isSigned): ?>
                    <div class="alert alert-success border-0 mb-0 d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-0">Legally Signed</h6>
                            <p class="mb-0 small">You accepted this agreement on
                                <?= Yii::$app->formatter->asDate($model->date_updated) ?>.</p>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="text-muted small">
                            <i class="fas fa-info-circle me-1"></i>
                            By signing, you agree to the <a href="#" data-bs-toggle="modal"
                                data-bs-target="#termsModal">Terms & Conditions</a>.
                        </div>
                        <button class="btn btn-indalo rounded-pill px-5 shadow-sm" data-bs-toggle="modal"
                            data-bs-target="#signModal">
                            <i class="fas fa-pen-nib me-2"></i> Sign Agreement
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold text-indalo-purple mb-0">Key Conditions & House Rules</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="fas fa-money-bill-wave text-success me-3 mt-1"></i>
                                <div>
                                    <strong>Rent Payment</strong>
                                    <p class="small text-muted mb-0">Rent is due on the 1st of every month. Late
                                        payments incur a 10% penalty.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="fas fa-volume-mute text-danger me-3 mt-1"></i>
                                <div>
                                    <strong>Noise Policy</strong>
                                    <p class="small text-muted mb-0">Quiet hours are from 22:00 to 07:00 daily. Respect
                                        your neighbors.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="fas fa-ban text-danger me-3 mt-1"></i>
                                <div>
                                    <strong>Visitors</strong>
                                    <p class="small text-muted mb-0">No overnight visitors without prior admin approval.
                                        Visitors must leave by 23:00.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="fas fa-broom text-primary me-3 mt-1"></i>
                                <div>
                                    <strong>Cleanliness</strong>
                                    <p class="small text-muted mb-0">Residents are responsible for keeping their own
                                        rooms and communal areas tidy.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="signModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Accept Lease Agreement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small">
                    I, <strong><?= Yii::$app->user->identity->username ?></strong>, hereby confirm that I have read,
                    understood, and accept the terms of the lease agreement for the
                    <strong><?= $model->academic_year ?></strong> academic year.
                </p>

                <div class="form-check bg-light p-3 rounded-3 mb-3">
                    <input class="form-check-input" type="checkbox" id="confirmTerms"
                        onchange="document.getElementById('signBtn').disabled = !this.checked">
                    <label class="form-check-label small" for="confirmTerms">
                        I acknowledge that this digital acceptance is legally binding equivalent to a physical
                        signature.
                    </label>
                </div>

                <?php $form = ActiveForm::begin(['action' => ['sign-lease', 'id' => $model->id]]); ?>
                <button type="submit" id="signBtn" class="btn btn-indalo w-100 rounded-pill" disabled>
                    Confirm & Sign
                </button>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>