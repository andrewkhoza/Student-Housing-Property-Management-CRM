<?php
use yii\helpers\Html;
use yii\helpers\Url;
use frontend\widgets\Alert;

/* @var $this yii\web\View */
/* @var $model app\models\Applications */

$this->title = 'Application Status | ' . Yii::$app->params['siteName'];

// 1. Updated Status Weights (Including "Offer Sent")
$statusWeights = [
    'pending' => 1,
    'under_review' => 2,
    'waitlisted' => 2,
    'offer_sent' => 3,
    'approved' => 4,
    'rejected' => 4,
    'cancelled' => 4,
];

$currentWeight = $statusWeights[$model->status] ?? 1;

// 2. Helper for CSS Classes
$getStepClass = function($stepWeight) use ($currentWeight) {
    if ($currentWeight > $stepWeight) return 'completed';
    if ($currentWeight == $stepWeight) return 'active';
    return '';
};

// 3. Header Color Logic
$statusBadge = 'bg-warning text-dark';
if ($model->status === 'offer_sent') $statusBadge = 'bg-primary text-white';
if ($model->status === 'approved') $statusBadge = 'bg-success text-white';
if ($model->status === 'rejected') $statusBadge = 'bg-danger text-white';
if ($model->status === 'cancelled') $statusBadge = 'bg-secondary text-white';
?>

<div class="container mt-4 mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
            Application Status
        </h2>
        <p class="text-muted">Tracking your application for the <strong><?= $model->academic_year ?></strong> academic
            year.</p>
    </div>
    <div class="col-12" style="padding:0 20px;">
        <?= Alert::widget() ?>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                <div class="card-header bg-white p-4 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold text-dark mb-1">
                                <?= $model->property1 ? Html::encode($model->property1->name) : 'Primary Choice' ?>
                            </h5>
                            <div class="small text-muted">
                                <i class="fas fa-calendar-alt me-1"></i>
                                Applied on <?= Yii::$app->formatter->asDate($model->date_created, 'long') ?>
                            </div>
                        </div>
                        <span class="badge rounded-pill <?= $statusBadge ?> px-3 py-2 text-uppercase shadow-sm">
                            <?= str_replace('_', ' ', $model->status) ?>
                        </span>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="timeline-wrapper">

                        <div class="timeline-item <?= $getStepClass(1) ?>">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold mb-1">Application Submitted</h6>
                                <p class="text-muted small mb-2">
                                    We have received your application with the following preferences:
                                </p>
                                <div class="bg-light p-3 rounded-3 small border-start border-indalo-purple border-4">
                                    <div class="fw-bold text-dark">1. <?= $model->property1->name ?? 'Not Selected' ?>
                                    </div>
                                    <?php if($model->choice_2){ ?>
                                    <div class="text-muted">2. <?= $model->property2->name ?? 'Unknown' ?> (Backup)
                                    </div>
                                    <?php }if($model->choice_3){ ?>
                                    <div class="text-muted">3. <?= $model->property3->name ?? 'Unknown' ?> (Backup)
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>

                        <div class="timeline-item <?= $getStepClass(2) ?>">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold mb-1">Under Assessment</h6>
                                <p class="text-muted small mb-0">
                                    <?php if ($model->status === 'waitlisted'){ ?>
                                    <span class="text-warning fw-bold">You are currently on the waitlist. We will
                                        contact you if a spot opens.</span>
                                    <?php }else{ ?>
                                    Our team is verifying your documents and checking availability.
                                    <?php } ?>
                                </p>
                            </div>
                        </div>

                        <div class="timeline-item <?= $currentWeight >= 3 ? 'active' : '' ?>">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold mb-1">Outcome</h6>

                                <?php if ($model->status === 'offer_sent'){ ?>
                                <div class="alert alert-info border-0 bg-info bg-opacity-10 mt-3 rounded-3">
                                    <div class="d-flex">
                                        <i class="fas fa-envelope-open-text fa-2x me-3 text-primary"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Offer Received!</h6>
                                            <p class="small mb-2">We have allocated you a room at
                                                <strong><?= $model->allocatedProperty->name ?? 'Indalo Living' ?></strong>.
                                            </p>
                                            <?= Html::a('View Offer & Sign Lease', ['view', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm rounded-pill px-4']) ?>
                                        </div>
                                    </div>
                                </div>

                                <?php }elseif ($model->status === 'approved'){ ?>
                                <div class="alert alert-success border-0 bg-success bg-opacity-10 mt-3 rounded-3">
                                    <div class="d-flex">
                                        <i class="fas fa-check-circle fa-2x me-3 text-success"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Application Successful</h6>
                                            <p class="small mb-0">Welcome home! Your lease is signed and active.</p>
                                        </div>
                                    </div>
                                </div>

                                <?php }elseif ($model->status === 'rejected'){ ?>
                                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 mt-3 rounded-3">
                                    <h6 class="fw-bold mb-1 text-danger">Unsuccessful</h6>
                                    <p class="small mb-0">Unfortunately, we could not assist you at this time.</p>
                                </div>

                                <?php }else{ ?>
                                <p class="text-muted small mt-2 fst-italic">Awaiting final decision...</p>
                                <?php } ?>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-light p-3 text-center border-top">
                    <?= Html::a('<i class="fas fa-arrow-left me-2"></i> Back to Dashboard', ['index'], ['class' => 'btn btn-link text-decoration-none text-muted btn-sm']) ?>
                </div>

            </div>
        </div>
    </div>
</div>