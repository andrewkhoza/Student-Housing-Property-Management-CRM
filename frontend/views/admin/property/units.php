<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Units Overview : ' .$property->name;
?>

<div class="units-overview-page pb-5">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb" style="position: relative; z-index: 1000;">
            <li class="breadcrumb-item">
                <?= Html::a('Portfolio', ['/admin/manage-res'], [
                'class' => 'text-indalo-purple fw-bold',
                'style' => 'pointer-events: auto !important; position: relative;'
            ]) ?>
            </li>
            <li class="breadcrumb-item">
                <?= Html::a(Html::encode($property->name), ['/admin/manage-res'], [
                'class' => 'text-indalo-purple fw-bold',
                'style' => 'pointer-events: auto !important; position: relative;'
            ]) ?>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Units</li>
        </ol>
    </nav>

    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Unit Clusters</h2>
            <p class="text-muted">Total units in this residence: <span class="fw-bold text-dark">45 Clusters</span></p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                <?= Html::a('<i class="fas fa-plus me-2"></i> Add Unit Cluster', ['/admin/create-cluster', 'id' => $property->slug], ['class' => 'btn btn-indalo px-4']) ?>
                <?= Html::a('<i class="fas fa-file-export me-2"></i> Export', ['export-units', 'id' => 1/*$model->id*/], ['class' => 'btn btn-white border-start']) ?>
            </div>
        </div>
    </div>

    <div class="row mb-4 g-2">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <select class="form-select border-0 fw-bold text-muted shadow-none">
                    <option>All Floors</option>
                    <option>Floor 1</option>
                    <option>Floor 2</option>
                    <option>Floor 3</option>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <select class="form-select border-0 fw-bold text-muted shadow-none">
                    <option>Status: All</option>
                    <option>Fully Vacant</option>
                    <option>Partially Occupied</option>
                    <option>Full</option>
                </select>
            </div>
        </div>
        <div class="col-md-6 text-end">
            <div class="p-3">
                <span class="badge bg-soft-purple text-indalo-purple px-3 py-2 rounded-pill me-2">Male Only
                    Cluster</span>
                <span class="badge bg-soft-rose text-indalo-rose px-3 py-2 rounded-pill">Female Only Cluster</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach($units as $unit){ ?>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 unit-card border-start border-indalo-purple border-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold mb-0"><?= $unit->name ?></h5>
                            <small class="text-muted">3rd Floor • Cluster A</small>
                        </div>
                        <span class="badge bg-soft-rose text-indalo-rose rounded-pill px-3"><?= $unit->gender ?>
                            Cluster</span>
                    </div>

                    <div class="bg-light rounded-4 p-3 mb-4">
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Total Rooms:</span>
                            <span class="fw-bold">4 Rooms</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Bed Availability:</span>
                            <span class="fw-bold text-indalo-purple">2 / 8 Beds Free</span>
                        </div>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-indalo-purple" role="progressbar" style="width: 75%;"
                                aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <?= Html::a('Manage Rooms', ['/admin/view-rooms', 'id' => $unit->slug], ['class' => 'btn btn-sm btn-indalo-purple flex-grow-1 rounded-pill']) ?>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light rounded-pill px-3 border shadow-sm"
                                data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu border-0 shadow rounded-3">
                                <li><a class="dropdown-item small" href="#"><i class="fas fa-edit me-2"></i> Edit
                                        Cluster</a></li>
                                <li><a class="dropdown-item small" href="#"><i class="fas fa-tools me-2"></i> Log
                                        Fault</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item small text-danger" href="#"><i
                                            class="fas fa-trash me-2"></i> Remove Unit</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>

        <div class="col-lg-4 col-md-6">
            <a href="<?= Url::to(['/admin/create-cluster', 'id' => $property->slug]) ?>"
                class="text-decoration-none h-100 d-block">
                <div class="card border-0 shadow-sm rounded-4 h-100 d-flex align-items-center justify-content-center bg-light"
                    style="border: 2px dashed #e9ecef !important; min-height: 220px;">
                    <div class="text-center">
                        <i class="fas fa-plus-circle text-muted mb-2 fa-2x"></i>
                        <p class="small fw-bold text-muted mb-0">Add New Cluster</p>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>