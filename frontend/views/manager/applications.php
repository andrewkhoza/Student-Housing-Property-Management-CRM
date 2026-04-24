<?php
use yii\helpers\Html;
use kartik\form\ActiveForm;
use yii\helpers\Url;

/* @var $model app\models\Applications */

$this->title = 'Review Application: ' . $model->first_name . ' ' . $model->last_name;
?>

<div class="review-application-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="<?= Url::to(['/applications/index']) ?>"
                            class="text-indalo-purple">Applications</a></li>
                    <li class="breadcrumb-item active">Review Student</li>
                </ol>
            </nav>
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                <?= Html::encode($model->first_name . ' ' . $model->last_name) ?>
            </h2>
            <span class="badge bg-soft-rose text-indalo-rose rounded-pill px-3">Pending Manager Review</span>
        </div>
        <div class="col-md-4 text-md-end">
            <p class="small text-muted mb-1">Application ID: <strong>#APP-<?= $model->id ?></strong></p>
            <p class="small text-muted">Submitted: <?= Yii::$app->formatter->asDatetime($model->created_at) ?></p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">Student Profile</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small text-muted d-block">ID Number</label>
                            <span class="fw-bold"><?= $model->id_number ?></span>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block">University / Institution</label>
                            <span class="fw-bold"><?= $model->university_name ?></span>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block">Funding Source</label>
                            <span
                                class="badge bg-soft-purple text-indalo-purple rounded-pill px-3"><?= $model->funding_type ?></span>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block">Email Address</label>
                            <span class="fw-bold"><?= $model->email ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Vetting Documents</h5>
                </div>
                <div class="card-body p-4">
                    <div class="list-group list-group-flush">
                        <div
                            class="list-group-item border-0 px-0 d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-light rounded-3 p-2 me-3">
                                    <i class="fas fa-id-card text-indalo-purple"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Certified ID Copy</h6>
                                    <small class="text-muted">Uploaded: 22 Dec 2025</small>
                                </div>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-dark rounded-pill px-3">View PDF</a>
                        </div>
                        <div class="list-group-item border-0 px-0 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-light rounded-3 p-2 me-3">
                                    <i class="fas fa-file-invoice-dollar text-indalo-rose"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">NSFAS / Bursary Proof</h6>
                                    <small class="text-muted">Uploaded: 22 Dec 2025</small>
                                </div>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-dark rounded-pill px-3">View PDF</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Room Assignment</h5>
                    <p class="small text-muted">Requested: <strong><?= $model->preferred_room_type ?></strong></p>

                    <?php $form = ActiveForm::begin(['id' => 'approval-form']); ?>

                    <?= $form->field($model, 'room_id')->dropDownList([
                        '101' => 'Room 101 (Single - Vacant)',
                        '102A' => 'Room 102A (Shared - 1 Spot)',
                        '204B' => 'Room 204B (Shared - Vacant)',
                    ], [
                        'class' => 'form-select bg-light border-0 py-2 rounded-3',
                        'prompt' => 'Assign a Room Bed...'
                    ])->label('Allocate Bed', ['class' => 'fw-bold small text-muted']) ?>

                    <div class="mt-4">
                        <label class="fw-bold small text-muted mb-2">Internal Admin Notes</label>
                        <?= $form->field($model, 'admin_notes')->textarea(['rows' => 3, 'class' => 'form-control bg-light border-0 rounded-3', 'placeholder' => 'Add notes about document verification...'])->label(false) ?>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <?= Html::submitButton('<i class="fas fa-check-circle me-2"></i> Approve & Issue Lease', [
                            'class' => 'btn btn-indalo rounded-pill py-3 fw-bold shadow-sm',
                            'name' => 'action',
                            'value' => 'approve'
                        ]) ?>

                        <button type="submit" name="action" value="decline"
                            class="btn btn-outline-danger border-0 rounded-pill py-2 small fw-bold">
                            Decline Application
                        </button>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>

            <div class="p-3 bg-soft-peach rounded-4 border-start border-indalo-peach border-4">
                <h6 class="fw-bold small mb-1">What happens next?</h6>
                <p class="small text-muted mb-0">Upon approval, the system will automatically generate a digital lease
                    and email it to the student for signature.</p>
            </div>
        </div>
    </div>
</div>