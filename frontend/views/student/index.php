<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $userinfo app\models\StudentInfo */
/* @var $application app\models\Applications|null */
/* @var $currentYear string */

$this->title = 'My Home | ' . Yii::$app->params['siteName'];

// --- PRESENTATION LOGIC ---
$displayName = $userinfo ? ($userinfo->name ?? Yii::$app->user->identity->username) : Yii::$app->user->identity->username;

// Determine Logic States based on the passed $application model
$hasApplied = ($application !== null);
$isApproved = ($hasApplied && $application->status === 'approved');
// You can add '&& $application->lease_status == "signed"' later if needed
$isResident = $isApproved; 

// Determine Residence Name
$residenceName = 'Not Assigned';
if ($hasApplied) {
    if ($application->allocatedProperty) {
        $residenceName = $application->allocatedProperty->name;
    } elseif ($application->property1) {
        $residenceName = $application->property1->name . ' (Requested)';
    }
}

// --- DYNAMIC STYLES ---
$this->registerCss("
    .stat-card { transition: transform 0.2s; }
    .stat-card:hover { transform: translateY(-5px); }
    
    /* Soft backgrounds */
    .bg-soft-purple { background-color: rgba(75, 44, 96, 0.1); }
    .bg-soft-rose { background-color: rgba(214, 51, 132, 0.1); }
    .bg-soft-peach { background-color: rgba(253, 126, 20, 0.1); }
    
    .text-indalo-purple { color: #4B2C60; }
    .text-indalo-rose { color: #d63384; }
    .text-indalo-peach { color: #fd7e14; }
");
?>

<div class="student-dashboard pb-5 container-fluid">

    <div class="row mb-4 align-items-end">
        <div class="col-md-8">
            <h2 class="display-6 fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                Welcome Home, <?= Html::encode($displayName) ?>
            </h2>
            <p class="text-muted mb-0">
                <?php if (!$hasApplied): ?>
                Ready for <?= $currentYear ?>? Start your application today.
                <?php elseif ($isResident): ?>
                Here is what’s happening at <strong><?= Html::encode($residenceName) ?></strong> today.
                <?php else: ?>
                We are currently reviewing your application for the <?= $currentYear ?> intake.
                <?php endif; ?>
            </p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <?php if (!$hasApplied): ?>
            <?= Html::a('<i class="fas fa-paper-plane me-2"></i> Apply for ' . $currentYear, ['create'], [
                    'class' => 'btn btn-indalo rounded-pill px-4 shadow-sm position-relative',
                ]) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="card stat-card shadow-sm border-0 h-100 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-soft-purple text-indalo-purple me-3 p-3 rounded-circle">
                        <i class="fas fa-key fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Accommodation</h6>
                        <?php if ($isResident){ ?>
                        <h4 class="mb-0 fw-bold text-dark">
                            <?= $application->room ? $application->room->room_number : 'Assigned' ?>
                        </h4>
                        <small class="text-success"><i class="fas fa-check-circle"></i> Active Resident</small>
                        <?php }elseif ($hasApplied){ ?>
                        <h4 class="mb-0 fw-bold text-dark">
                            <?= ucfirst(str_replace('_', ' ', $application->status)) ?>
                        </h4>
                        <a href="<?= Url::to(['status']) ?>"
                            class="small text-indalo-rose text-decoration-none fw-bold">
                            View Timeline &rarr;
                        </a>
                        <?php }else{ ?>
                        <h4 class="mb-0 fw-bold text-muted">No Room</h4>
                        <a href="<?= Url::to(['create']) ?>" class="small text-indalo-purple fw-bold">
                            Start Application &rarr;
                        </a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm border-0 h-100 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-soft-rose text-indalo-rose me-3 p-3 rounded-circle">
                        <i class="fas fa-wallet fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Current Balance</h6>
                        <?php if ($isResident){ ?>
                        <h4 class="mb-0 fw-bold text-danger">R 0.00</h4>
                        <small class="text-muted">Next payment due: 1st Month</small>
                        <?php }else{ ?>
                        <h4 class="mb-0 fw-bold text-muted">--</h4>
                        <small class="text-muted">Available after placement</small>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm border-0 h-100 rounded-4">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-soft-peach text-indalo-peach me-3 p-3 rounded-circle">
                        <i class="fas fa-tools fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small text-uppercase fw-bold">Maintenance</h6>
                        <?php if ($isResident){ ?>
                        <h4 class="mb-0 fw-bold text-dark">0 Active</h4>
                        <a href="<?= Url::to(['maintenance/create']) ?>" class="small text-muted">Log a new fault</a>
                        <?php }else{ ?>
                        <h4 class="mb-0 fw-bold text-dark">Support</h4>
                        <a href="mailto:support@indalo.com" class="small text-muted">Contact Admin</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-8">

            <?php if ($isResident){ ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0 text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                        My Residence Details
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted d-block text-uppercase fw-bold">Residence Name</label>
                            <span class="fw-medium fs-5"><?= Html::encode($residenceName) ?></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small text-muted d-block text-uppercase fw-bold">Lease Period</label>
                            <span class="fw-medium fs-5"><?= $application->lease_period ?> Months</span>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted d-block text-uppercase fw-bold">Unit Type</label>
                            <span class="fw-medium">
                                <?= $application->room ? 'Room ' . $application->room->room_number : 'Standard Unit' ?>
                            </span>
                        </div>
                        <div class="col-md-6 text-end align-self-end">
                            <a href="<?= Url::to(['leases']) ?>"
                                class="btn btn-sm btn-outline-indalo rounded-pill px-3">
                                <i class="fas fa-file-pdf me-1"></i> Lease Agreement
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 text-white"
                style="background: linear-gradient(90deg, #4B2C60 0%, #6a4c7d 100%);">
                <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5 class="fw-bold mb-1">Need something fixed?</h5>
                        <p class="mb-0 opacity-75">Log a maintenance request and our team will handle it.</p>
                    </div>
                    <a href="<?= Url::to(['maintenance/create']) ?>"
                        class="btn btn-light rounded-pill px-4 fw-bold text-indalo-purple shadow-sm">
                        Report Fault
                    </a>
                </div>
            </div>

            <?php }elseif ($hasApplied){ ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-5 text-center">
                    <div class="mb-3 text-warning">
                        <i class="fas fa-hourglass-half fa-4x opacity-50"></i>
                    </div>
                    <h3 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Application
                        Under Review</h3>
                    <p class="text-muted col-md-8 mx-auto">
                        We have received your preferences for <strong><?= Html::encode($residenceName) ?></strong>.
                        Our team is currently assessing availability for the <?= $currentYear ?> intake.
                    </p>

                    <?php if($application->status === 'new' || $application->status === 'processing'){ ?>
                    <div class="alert alert-light border mt-3 d-inline-block text-start">
                        <i class="fas fa-info-circle text-info me-2"></i>
                        Remember to upload your ID and Proof of Residence.
                        <br>
                        <a href="<?= Url::to(['upload', 'id' => $application->id]) ?>"
                            class="fw-bold text-indalo-purple mt-1 d-block">Go to Document Center &rarr;</a>
                    </div>
                    <?php } ?>

                    <div class="mt-4">
                        <a href="<?= Url::to(['applications/status']) ?>"
                            class="btn btn-indalo rounded-pill px-5 shadow-sm">
                            Track Progress
                        </a>
                    </div>
                </div>
            </div>

            <?php }else{ ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-8 p-4 d-flex flex-column justify-content-center">
                        <h4 class="fw-bold text-indalo-purple mb-2" style="font-family: 'Playfair Display', serif;">
                            Find your home away from home
                        </h4>
                        <p class="text-muted">
                            Browse our premium residences, check availability, and secure your spot for the
                            <?= $currentYear ?> academic year.
                        </p>
                        <div class="mt-2">
                            <a href="<?= Url::to(['create']) ?>" class="btn btn-indalo rounded-pill px-4">
                                Start Application
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 bg-soft-purple d-flex align-items-center justify-content-center">
                        <i class="fas fa-home fa-5x text-indalo-purple opacity-25"></i>
                    </div>
                </div>
            </div>
            <?php } ?>

        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0 text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                        Tribe Calendar
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex mb-4">
                        <div class="text-center me-3 p-2 rounded bg-light" style="min-width: 60px;">
                            <span class="d-block fw-bold text-indalo-rose h4 mb-0">28</span>
                            <span class="small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Feb</span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Welcome Braai</h6>
                            <p class="small text-muted mb-0"><i class="far fa-clock me-1"></i> Courtyard • 18:00</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="text-center me-3 p-2 rounded bg-light" style="min-width: 60px;">
                            <span class="d-block fw-bold text-indalo-rose h4 mb-0">05</span>
                            <span class="small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Mar</span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Study Workshop</h6>
                            <p class="small text-muted mb-0"><i class="far fa-clock me-1"></i> Common Room • 15:00</p>
                        </div>
                    </div>

                    <a href="#" class="btn w-100 btn-outline-indalo rounded-pill mt-2">
                        View All Events
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>