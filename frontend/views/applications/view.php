<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Applications */
/* @var $studentInfo app\models\StudentInfo */

// Logic: Show Allocated Property if assigned, otherwise show First Choice
$displayProperty = $model->allocatedProperty ?? $model->property1;
$propertyName = $displayProperty ? $displayProperty->name : 'Unknown Residence';

$this->title = $model->academic_year . ' Application: ' . $propertyName;
?>

<div class="container mt-4 mb-5">

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div
                    class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-center bg-white">
                    <div class="mb-3 mb-md-0">
                        <h4 class="fw-bold text-indalo-purple mb-1">
                            <?= Html::encode($propertyName) ?>
                        </h4>
                        <p class="text-muted mb-0">
                            Reference: <span class="fw-bold text-dark">#<?= $model->id ?></span>
                            <span class="mx-2">|</span>
                            Academic Year: <span class="fw-bold text-dark"><?= $model->academic_year ?></span>
                        </p>
                    </div>
                    <div class="text-end">
                        <?php 
                        $badgeClass = match($model->status) {
                            'approved' => 'bg-success',
                            'offer_sent' => 'bg-primary',
                            'rejected' => 'bg-danger',
                            'cancelled' => 'bg-secondary',
                            default => 'bg-warning text-dark'
                        };
                        ?>
                        <span class="badge rounded-pill p-3 px-4 shadow-sm <?= $badgeClass ?>">
                            <i
                                class="fas <?= $model->status === 'approved' ? 'fa-check-circle' : 'fa-clock' ?> me-2"></i>
                            <?= strtoupper(str_replace('_', ' ', $model->status)) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-indalo-purple">
                        <i class="fas fa-building me-2"></i>
                        <?= $model->allocated_id ? 'Placement Details' : 'Preferences Requested' ?>
                    </h5>
                </div>
                <div class="card-body px-4 pb-4">

                    <?php if ($model->allocated_id){ ?>
                    <div class="alert alert-success border-0 bg-success bg-opacity-10 rounded-3 mb-3">
                        <i class="fas fa-check-circle me-2"></i>
                        You have been allocated a room at
                        <strong><?= Html::encode($model->allocatedProperty->name) ?></strong>.
                    </div>
                    <?php } ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <label class="small text-muted d-block text-uppercase fw-bold">Residence</label>
                                <span class="fw-bold fs-5"><?= Html::encode($propertyName) ?></span>
                                <?php if (!$model->allocated_id){ ?>
                                <div class="badge bg-indalo-purple small mt-1">1st Choice</div>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <label class="small text-muted d-block text-uppercase fw-bold">Room Type</label>
                                <span class="fw-bold fs-5"><?= Html::encode($model->type) ?></span>
                                <div class="small text-muted"><?= $model->lease_period ?> Months Lease</div>
                            </div>
                        </div>

                        <?php if (!$model->allocated_id){ ?>
                        <div class="col-12">
                            <div class="p-3 border rounded-3 bg-white">
                                <label class="small text-muted d-block mb-2 text-uppercase fw-bold">Backup
                                    Preferences</label>
                                <ul class="list-unstyled mb-0 text-muted small">
                                    <?php if ($model->choice_2){ ?>
                                    <li class="mb-1"><i class="fas fa-chevron-right me-2 text-warning"></i> 2nd Choice:
                                        <strong><?= Html::encode($model->property2->name) ?></strong>
                                    </li>
                                    <?php }if ($model->choice_3){ ?>
                                    <li><i class="fas fa-chevron-right me-2 text-warning"></i> 3rd Choice:
                                        <strong><?= Html::encode($model->property3->name) ?></strong>
                                    </li>
                                    <?php }if (!$model->choice_2 && !$model->choice_3){ ?>
                                    <li class="fst-italic text-muted">No backup choices selected.</li>
                                    <?php } ?>
                                </ul>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if ($model->room_id){ ?>
                        <div class="col-12 mt-3">
                            <div
                                class="p-3 border border-success border-2 bg-success bg-opacity-10 rounded-3 text-center">
                                <label class="small text-success d-block fw-bold text-uppercase">Allocated Room
                                    Number</label>
                                <span class="text-success fw-bold display-6">
                                    <?= $model->room->room_number ?? 'TBA' ?>
                                </span>
                                <?php if ($model->unitCluster){ ?>
                                <div class="small text-success"><?= $model->unitCluster->name ?></div>
                                <?php } ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Lease Agreement</h5>

                    <?php if ($model->status === 'approved' || $model->status === 'offer_sent'){ ?>
                    <div class="d-flex align-items-center p-3 border rounded-4 bg-light">
                        <i class="fas fa-file-contract fa-2x text-indalo-purple me-3"></i>
                        <div class="flex-grow-1">
                            <div class="fw-bold">Lease_Agreement_<?= $model->id ?>.pdf</div>
                            <div class="small text-muted">Generated on <?= date('Y-m-d') ?></div>
                        </div>
                        <?= Html::a('<i class="fas fa-download me-1"></i> Download', ['download-lease', 'id' => $model->id], ['class' => 'btn btn-indalo btn-sm rounded-pill px-4']) ?>
                    </div>
                    <?php if ($model->status === 'offer_sent'){ ?>
                    <div class="mt-3 text-center">
                        <p class="small text-danger fw-bold mb-2">Please download, sign, and upload this document to
                            finalize your booking.</p>
                        <?= Html::a('Upload Signed Lease', ['upload', 'id' => $model->id], ['class' => 'btn btn-outline-danger btn-sm rounded-pill w-100']) ?>
                    </div>

                    <?php }}else{ ?>
                    <div class="text-center py-4 bg-light rounded-3 border border-dashed">
                        <i class="fas fa-file-signature fa-2x text-muted mb-2 opacity-50"></i>
                        <p class="text-muted small mb-0">Lease document will be available once an offer is made.</p>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">

            <div class="card border-0 shadow-sm rounded-4 mb-4" style="background-color: #4B2C60; color: #ffffff;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3 border-bottom border-white border-opacity-25 pb-2 text-white">
                        Student Profile
                    </h5>

                    <div class="mb-3">
                        <label class="small text-white-50 d-block">Full Name</label>
                        <div class="fw-bold text-white fs-5">
                            <?= Html::encode($studentInfo->name) ?> <?= Html::encode($studentInfo->lastname) ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="small text-white-50 d-block">ID / Passport</label>
                            <div class="fw-bold text-white">
                                <?= Html::encode($studentInfo->id_number) ?>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="small text-white-50 d-block">Phone</label>
                            <div class="fw-bold text-white">
                                <?= Html::encode($studentInfo->phone) ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="small text-white-50 d-block mb-1">Funding Source</label>
                        <div>
                            <span class="badge bg-white text-indalo-purple fw-bold px-3 py-2 shadow-sm">
                                <?= Html::encode($studentInfo->funding_type) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Application Timeline</h5>
                    <ul class="list-unstyled small mb-0">

                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-check-circle text-success fa-lg me-3"></i>
                            <div>
                                <div class="fw-bold text-dark">Application Received</div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <?= Yii::$app->formatter->asDate($model->date_created) ?></div>
                            </div>
                        </li>

                        <li class="mb-3 d-flex align-items-center">
                            <?php if($model->status === 'pending'){ ?>
                            <i class="fas fa-circle text-warning fa-lg me-3"></i>
                            <div>
                                <div class="fw-bold text-dark">Under Review</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Current Stage</div>
                            </div>
                            <?php }else{ ?>
                            <i class="fas fa-check-circle text-success fa-lg me-3"></i>
                            <div class="text-muted text-decoration-line-through">Under Review</div>
                            <?php } ?>
                        </li>

                        <li class="mb-3 d-flex align-items-center">
                            <?php if($model->status === 'offer_sent'){ ?>
                            <i class="fas fa-circle text-primary fa-lg me-3"></i>
                            <div>
                                <div class="fw-bold text-primary">Offer Sent</div>
                                <div class="text-primary small">Action Required: Check Email</div>
                            </div>
                            <?php }elseif($model->status === 'approved'){ ?>
                            <i class="fas fa-check-circle text-success fa-lg me-3"></i>
                            <div class="fw-bold text-dark">Offer Accepted</div>
                            <?php }else{ ?>
                            <i class="fas fa-circle text-muted opacity-25 fa-lg me-3"></i>
                            <div class="text-muted">Offer / Outcome</div>
                            <?php } ?>
                        </li>

                        <li class="d-flex align-items-center">
                            <?php if($model->status === 'approved'){ ?>
                            <i class="fas fa-check-circle text-success fa-lg me-3"></i>
                            <div class="fw-bold text-success">Lease Active</div>
                            <?php }else{ ?>
                            <i class="fas fa-circle text-muted opacity-25 fa-lg me-3"></i>
                            <div class="text-muted">Lease Generation</div>
                            <?php } ?>
                        </li>

                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>