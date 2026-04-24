<?php

use yii\helpers\Html;
use yii\helpers\Url;
use frontend\widgets\Alert;

/* @var $this yii\web\View */
/* @var $model app\models\Applications */

$this->title = 'My Application ' . $model->academic_year . ' | ' . Yii::$app->params['siteName'];

// Helper for Status Colors
$statusClasses = [
    'approved' => 'bg-success text-white',
    'rejected' => 'bg-danger text-white',
    'offer_sent' => 'bg-primary text-white',
    'under_review' => 'bg-info text-dark',
    'pending' => 'bg-warning text-dark',
    'cancelled' => 'bg-secondary text-white',
];
$statusClass = $statusClasses[$model->status] ?? 'bg-light text-muted';
$statusLabel = ucfirst(str_replace('_', ' ', $model->status));
?>

<div class="col-12" style="padding:0 20px;">
    <?= Alert::widget() ?>
</div>

<div class="container mt-4 mb-5">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                <?= $model->academic_year ?> Application
            </h2>
            <p class="text-muted">Manage your residence preferences and track your status.</p>
        </div>
        <div>
            <?php if ($model->status === 'pending'){ ?>
            <?= Html::a('<i class="fas fa-edit me-2"></i> Edit Preferences', ['update', 'id' => $model->id],
                [
                    'class' => 'btn btn-outline-indalo rounded-pill px-4 shadow-sm position-relative me-2',
                    // 'class' => 'btn btn-indalo rounded-pill px-4 shadow-sm position-relative',
                    'style' => 'z-index: 1020;'
                ])
            ?>
            <?php } ?>

            <?= Html::a('<i class="fas fa-upload me-2"></i> Documents', ['upload', 'id' => $model->id],
                [
                    'class' => 'btn btn-indalo rounded-pill px-4 shadow-sm position-relative',
                    'style' => 'z-index: 1020;'
                ])
            ?>
        </div>
    </div>

    <div class="row">

        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-body p-4 text-center">
                    <h6 class="text-muted text-uppercase small fw-bold mb-3">Current Status</h6>
                    <div class="badge rounded-pill <?= $statusClass ?> px-4 py-3 fs-6 mb-3 shadow-sm">
                        <?= $statusLabel ?>
                    </div>

                    <?php if ($model->status === 'offer_sent'){ ?>
                    <div class="alert alert-light border mt-3 small text-start">
                        <i class="fas fa-clock text-warning me-1"></i>
                        <strong>Action Required:</strong> An offer has been sent. Please check your email to sign the
                        lease.
                    </div>
                    <?php }elseif ($model->status === 'under_review'){ ?>
                    <p class="small text-muted mb-0">Our team is currently verifying your documents and checking
                        availability.</p>
                    <?php }else{ ?>
                    <p class="small text-muted mb-0">Reference #<?= $model->id ?></p>
                    <?php } ?>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="text-indalo-purple fw-bold mb-3 border-bottom pb-2">Application Details</h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Academic Year</span>
                        <span class="fw-bold"><?= $model->academic_year ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Room Type</span>
                        <span><?= Html::encode($model->type) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Lease Period</span>
                        <span><?= $model->lease_period ?> Months</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Applied On</span>
                        <span><?= Yii::$app->formatter->asDate($model->date_created) ?></span>
                    </div>
                </div>
            </div>

            <?php if ($model->status === 'pending'){ ?>
            <div class="text-center mt-4">
                <?= Html::a('<i class="fas fa-trash-alt me-2"></i> Cancel Application', ['delete', 'id' => $model->id], [
                        'class' => 'text-danger small text-decoration-none opacity-75 hover-opacity-100',
                        'data' => [
                            'confirm' => 'Are you sure you want to cancel your application? This will remove you from the queue.',
                            'method' => 'post',
                        ],
                    ]) ?>
            </div>
            <?php } ?>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Residence Choices</h5>
                    <p class="text-muted small">Your selected preferences in order of priority.</p>
                </div>
                <div class="card-body p-4">

                    <div
                        class="d-flex align-items-center p-3 bg-light rounded-3 mb-3 border-start border-indalo-purple border-4">
                        <div class="me-3">
                            <span class="badge bg-indalo rounded-circle py-2 px-3 fw-bold">1</span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold text-dark">
                                <?= $model->property1 ? Html::encode($model->property1->name) : 'Not Selected' ?>
                            </h6>
                            <small class="text-muted">Primary Choice</small>
                        </div>
                        <?php if ($model->allocated_id == $model->choice_1){ ?>
                        <span class="badge bg-success"><i class="fas fa-check me-1"></i> Allocated</span>
                        <?php } ?>
                    </div>

                    <?php if ($model->choice_2){ ?>
                    <div class="d-flex align-items-center p-3 bg-white border rounded-3 mb-3">
                        <div class="me-3">
                            <span class="badge bg-secondary rounded-circle py-2 px-3 fw-bold">2</span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold text-dark">
                                <?= $model->property2 ? Html::encode($model->property2->name) : 'Unknown' ?>
                            </h6>
                            <small class="text-muted">Backup Option 1</small>
                        </div>
                        <?php if ($model->allocated_id == $model->choice_2){ ?>
                        <span class="badge bg-success"><i class="fas fa-check me-1"></i> Allocated</span>
                        <?php }} ?>
                    </div>

                    <?php if ($model->choice_3){ ?>
                    <div class="d-flex align-items-center p-3 bg-white border rounded-3 mb-3">
                        <div class="me-3">
                            <span class="badge bg-secondary rounded-circle py-2 px-3 fw-bold">3</span>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold text-dark">
                                <?= $model->property3 ? Html::encode($model->property3->name) : 'Unknown' ?>
                            </h6>
                            <small class="text-muted">Backup Option 2</small>
                        </div>
                        <?php if ($model->allocated_id == $model->choice_3){ ?>
                        <span class="badge bg-success"><i class="fas fa-check me-1"></i> Allocated</span>
                        <?php }} ?>
                    </div>

                    <?php if ($model->allocated_id && !in_array($model->allocated_id, [$model->choice_1, $model->choice_2, $model->choice_3])){ ?>
                    <div class="alert alert-success mt-4">
                        <h6 class="fw-bold"><i class="fas fa-check-circle me-2"></i> Allocation Update</h6>
                        <p class="small mb-0">
                            Due to availability, you have been allocated to
                            <strong><?= $model->allocatedProperty ? Html::encode($model->allocatedProperty->name) : 'a residence' ?></strong>.
                        </p>
                    </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</div>