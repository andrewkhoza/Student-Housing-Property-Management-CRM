<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Documents;

/* @var $this yii\web\View */
/* @var $model app\models\Applications */
/* @var $student app\models\StudentInfo */
/* @var $documents app\models\Documents[] */
/* @var $isAdmin bool */

$this->title = 'Application #' . $model->id;

// 1. DATA PREPARATION
$name = $student->name ?? 'Student';
$lastname = $student->lastname ?? 'Name';
$initials = strtoupper(substr($name, 0, 1) . substr($lastname, 0, 1));

// Map existing documents by type for easy lookup
$docsByType = [];
foreach ($documents as $doc) {
    $docsByType[$doc->type] = $doc;
}

// Define ALL required document types to ensure missing ones are listed
$requiredTypes = [
    Documents::TYPE_ID => 'ID / Passport Copy',
    Documents::TYPE_RESIDENCE => 'Proof of Residence',
    Documents::TYPE_FUNDING => 'Proof of Funding',
    'proof_registration' => 'Proof of Registration', // Ensure this matches your model const
];

// Status Colors
$statusClass = match($model->status) {
    'approved' => 'bg-success-soft text-success',
    'rejected' => 'bg-danger-soft text-danger',
    'waitlist' => 'bg-warning-soft text-warning',
    default => 'bg-info-soft text-info'
};
?>

<style>
/* Indalo Styles */
.bg-soft-purple {
    background-color: rgba(75, 44, 96, 0.1);
}

.text-indalo-purple {
    color: #4B2C60;
}

.bg-success-soft {
    background-color: rgba(25, 135, 84, 0.1);
}

.bg-danger-soft {
    background-color: rgba(220, 53, 69, 0.1);
}

.bg-warning-soft {
    background-color: rgba(255, 193, 7, 0.1);
}

.bg-info-soft {
    background-color: rgba(13, 202, 240, 0.1);
}

.bg-secondary-soft {
    background-color: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.rounded-4 {
    border-radius: 1rem !important;
}
</style>

<div class="container-fluid pb-5">

    <div class="mb-4">
        <a href="<?= $isAdmin ? Url::to(['student/student-applications']) : Url::to(['index']) ?>"
            class="text-muted small text-decoration-none mb-1 d-block">
            <i class="fas fa-arrow-left me-1"></i> Back to Applications
        </a>
        <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
            Application Review
        </h2>
    </div>

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 text-center h-100">
                <div class="card-body p-4">
                    <div class="mb-3 d-flex justify-content-center">
                        <div class="rounded-circle bg-soft-purple text-indalo-purple d-flex align-items-center justify-content-center shadow-sm"
                            style="width: 100px; height: 100px; font-size: 2.5rem; font-weight: bold;">
                            <?= $initials ?>
                        </div>
                    </div>

                    <h4 class="fw-bold mb-1"><?= Html::encode($name . ' ' . $lastname) ?></h4>
                    <p class="text-muted small mb-3">
                        <i class="fas fa-id-card me-1"></i> <?= Html::encode($student->id_number) ?>
                    </p>

                    <span class="badge <?= $statusClass ?> px-3 py-2 rounded-pill text-uppercase mb-4">
                        <?= ucfirst(str_replace('_', ' ', $model->status)) ?>
                    </span>

                    <hr class="opacity-10 my-4">

                    <div class="text-start">
                        <h6 class="text-uppercase text-muted small fw-bold mb-3">Contact Details</h6>
                        <div class="mb-3">
                            <label class="small text-muted d-block">Phone</label>
                            <span class="fw-medium"><a href="tel:<?= $student->phone ?>"
                                    class="text-dark text-decoration-none"><?= Html::encode($student->phone) ?></a></span>
                        </div>
                        <div class="mb-3">
                            <label class="small text-muted d-block">Email</label>
                            <span class="fw-medium"><?= Html::encode($model->user->email) ?></span>
                        </div>
                        <div class="mb-0">
                            <label class="small text-muted d-block">Next of Kin</label>
                            <span class="fw-medium"><?= Html::encode($student->next_of_kin_name) ?></span>
                            <br><small class="text-muted"><?= Html::encode($student->next_of_kin_cell) ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">

            <?php if ($isAdmin && $model->status !== 'approved' && $model->status !== 'rejected'){ ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h5 class="fw-bold text-indalo-purple mb-1">Process Application</h5>
                        <p class="text-muted small mb-0">Select an action to change the status of this application.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= Url::to(['approve', 'id' => $model->id]) ?>"
                            class="btn btn-success rounded-pill px-4" data-method="post">
                            <i class="fas fa-check me-2"></i> Approve
                        </a>
                        <a href="<?= Url::to(['waitlist', 'id' => $model->id]) ?>"
                            class="btn btn-warning text-white rounded-pill px-4" data-method="post">
                            <i class="fas fa-clock me-2"></i> Waitlist
                        </a>
                        <a href="<?= Url::to(['reject', 'id' => $model->id]) ?>"
                            class="btn btn-outline-danger rounded-pill px-4" data-method="post"
                            data-confirm="Are you sure you want to reject this application?">
                            Decline
                        </a>
                    </div>
                </div>
            </div>
            <?php } ?>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold text-indalo-purple mb-0">Application Details</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small text-muted text-uppercase fw-bold">Academic Year</label>
                            <p class="fs-5 fw-bold text-dark mb-0"><?= Html::encode($model->academic_year) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted text-uppercase fw-bold">Funding Method</label>
                            <p class="fs-5 fw-bold text-dark mb-0"><?= Html::encode($student->funding_type) ?></p>
                        </div>
                        <div class="col-12">
                            <hr class="opacity-10 my-0">
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted text-uppercase fw-bold mb-1">Residence Selection</label>
                            <div class="d-flex align-items-center mb-1">
                                <span class="badge bg-light text-dark border me-2">1st</span>
                                <?= $model->property1 ? Html::encode($model->property1->name) : 'Not Selected' ?>
                            </div>
                            <?php if($model->choice_2){ ?>
                            <div class="d-flex align-items-center opacity-75">
                                <span class="badge bg-light text-dark border me-2">2nd</span>
                                <?= $model->property2 ? Html::encode($model->property2->name) : 'None' ?>
                            </div>
                            <?php } ?>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted text-uppercase fw-bold mb-1">Allocation Status</label>
                            <?php if ($model->allocatedProperty){ ?>
                            <div class="alert alert-success border-0 d-flex align-items-center mb-0 p-3">
                                <i class="fas fa-home fs-4 me-3"></i>
                                <div>
                                    <h6 class="fw-bold mb-0"><?= Html::encode($model->allocatedProperty->name) ?></h6>
                                    <small>Room: <?= $model->room ? $model->room->room_number : 'Assigned' ?></small>
                                </div>
                            </div>
                            <?php }else{ ?>
                            <div class="alert alert-light border border-dashed mb-0 text-center text-muted">
                                <small>No residence allocated yet.</small>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div
                    class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-indalo-purple mb-0">Document Checklist</h5>
                    <?php if(!$isAdmin){ ?>
                    <a href="<?= Url::to(['upload', 'id' => $model->id]) ?>"
                        class="btn btn-sm btn-outline-primary rounded-pill">
                        <i class="fas fa-upload me-1"></i> Upload Missing
                    </a>
                    <?php } ?>
                </div>
                <div class="card-body p-4 pt-0">
                    <div class="list-group list-group-flush">

                        <?php foreach ($requiredTypes as $typeKey => $typeLabel){ 
                            $doc = $docsByType[$typeKey] ?? null; // Check if uploaded
                            $isUploaded = ($doc !== null);
                        ?>

                        <div class="list-group-item px-0 py-3 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div
                                    class="rounded p-2 me-3 <?= $isUploaded ? 'bg-light text-danger' : 'bg-secondary-soft' ?>">
                                    <i class="fas <?= $isUploaded ? 'fa-file-pdf' : 'fa-file' ?> fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold <?= $isUploaded ? 'text-dark' : 'text-muted' ?>">
                                        <?= Html::encode($typeLabel) ?>
                                    </h6>
                                    <small class="text-muted">
                                        <?= $isUploaded ? 'Uploaded: ' . Yii::$app->formatter->asDate($doc->date_created) : 'Status: Not Submitted' ?>
                                    </small>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2">

                                <?php if ($isUploaded){ ?>
                                <?php if ($doc->status == 'verified'){ ?>
                                <span class="badge bg-success-soft text-success rounded-pill">Verified</span>
                                <?php }elseif($doc->status == 'rejected'){ ?>
                                <span class="badge bg-danger-soft text-danger rounded-pill">Rejected</span>
                                <?php }else{ ?>
                                <span class="badge bg-warning-soft text-warning rounded-pill">Pending</span>
                                <?php } ?>

                                <a href="<?= Url::to(['applications/view-doc', 'id' => $doc->id]) ?>" target="_blank"
                                    class="btn btn-light btn-sm rounded-circle shadow-sm" title="View Document">
                                    <i class="fas fa-eye text-indalo-purple"></i>
                                </a>

                                <?php if ($isAdmin && $doc->status == 'pending'){ ?>
                                <div class="vr mx-2"></div>
                                <a href="<?= Url::to(['verify-doc', 'id' => $doc->id, 'status' => 'verified']) ?>"
                                    class="btn btn-sm btn-outline-success rounded-circle" data-method="post">
                                    <i class="fas fa-check"></i>
                                </a>
                                <a href="<?= Url::to(['verify-doc', 'id' => $doc->id, 'status' => 'rejected']) ?>"
                                    class="btn btn-sm btn-outline-danger rounded-circle" data-method="post">
                                    <i class="fas fa-times"></i>
                                </a>
                                <?php } ?>

                                <?php }else{ ?>
                                <span class="badge bg-secondary-soft rounded-pill">Missing</span>
                                <?php if(!$isAdmin){ ?>
                                <a href="<?= Url::to(['upload', 'id' => $model->id]) ?>"
                                    class="btn btn-sm btn-light rounded-circle">
                                    <i class="fas fa-plus text-muted"></i>
                                </a>
                                <?php }} ?>
                            </div>
                        </div>
                        <?php } ?>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>