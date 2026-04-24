<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Room Availability | ' . Yii::$app->params['siteName'];
?>

<div class="availability-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Room Availability
            </h2>
            <p class="text-muted">Live inventory of vacant and partially occupied units in Nelspruit Central.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="p-3 bg-white rounded-4 shadow-sm d-inline-block border-start border-indalo-rose border-4">
                <span class="small text-muted d-block fw-bold text-uppercase">Total Vacant Beds</span>
                <span class="h4 fw-bold text-indalo-purple mb-0">14 <small class="text-muted fw-normal"
                        style="font-size: 0.9rem;">/ 180</small></span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light p-3">
        <div class="row g-2">
            <div class="col-md-3">
                <select class="form-select border-0 rounded-pill px-3">
                    <option selected>All Room Types</option>
                    <option>Single Suite (Private)</option>
                    <option>Double Shared (NSFAS)</option>
                    <option>4-Sleeper Cluster</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select border-0 rounded-pill px-3">
                    <option>Show: Fully Vacant Only</option>
                    <option>Show: Partially Occupied</option>
                    <option selected>Show: All Available</option>
                </select>
            </div>
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-0 ps-3 rounded-pill-start"><i
                            class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-0 rounded-pill-end"
                        placeholder="Search specific room #...">
                </div>
            </div>
            <div class="col-md-2">
                <button class="btn btn-indalo-purple w-100 rounded-pill fw-bold shadow-sm">Update View</button>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 room-avail-card border-top border-success border-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <h4 class="fw-bold mb-0">Room 105</h4>
                            <span class="badge bg-soft-purple text-indalo-purple mt-1">Single Suite</span>
                        </div>
                        <div class="text-end">
                            <span class="text-success fw-bold d-block">Fully Vacant</span>
                            <span class="small text-muted">R 4,800 /mo</span>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-4 mb-3">
                        <div class="d-flex align-items-center text-success">
                            <i class="fas fa-bed me-2"></i>
                            <span class="small fw-bold">Bed 1 Available</span>
                        </div>
                    </div>

                    <div class="d-grid">
                        <a href="<?= Url::to(['/applications/process', 'room' => 105]) ?>"
                            class="btn btn-indalo rounded-pill py-2 fw-bold">Assign Student</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 room-avail-card border-top border-warning border-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <h4 class="fw-bold mb-0">Room 202</h4>
                            <span class="badge bg-soft-rose text-indalo-rose mt-1">Double Shared</span>
                        </div>
                        <div class="text-end">
                            <span class="text-warning fw-bold d-block">1 Bed Left</span>
                            <span class="small text-muted">R 3,950 /mo</span>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-4 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <span class="small text-muted">Bed A:</span>
                            <span class="small fw-bold text-dark">Occupied (Male)</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center text-success">
                            <span class="small text-muted">Bed B:</span>
                            <span class="small fw-bold">Available</span>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-soft-purple rounded-pill py-2 fw-bold">Match Student</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-light opacity-75">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <h4 class="fw-bold mb-0 text-muted">Room 304</h4>
                            <span class="badge bg-secondary text-white mt-1">Double Shared</span>
                        </div>
                        <div class="text-end">
                            <span class="text-muted fw-bold d-block">On Hold</span>
                            <i class="fas fa-tools text-warning"></i>
                        </div>
                    </div>

                    <p class="small text-muted mb-4">Under maintenance for painting. Estimated completion: <strong>28
                            Dec 2025</strong>.</p>

                    <div class="d-grid">
                        <button
                            class="btn btn-outline-secondary rounded-pill py-2 fw-bold disabled">Unavailable</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>