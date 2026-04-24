<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Room Management Matrix | ' . Yii::$app->params['siteName'];
?>

<div class="room-matrix-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-5">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Room Matrix</h2>
            <p class="text-muted">Live availability and occupancy tracking per floor.</p>
        </div>
        <div class="col-md-7 d-flex justify-content-md-end gap-2">
            <select class="form-select border-0 shadow-sm rounded-pill px-4" style="width: auto;">
                <option selected>Nelspruit Central</option>
                <option>Kanyamazane Block A</option>
                <option>Kanyamazane Block B</option>
            </select>
            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                <button class="btn btn-white active border-0">All</button>
                <button class="btn btn-white border-0 text-success">Vacant</button>
                <button class="btn btn-white border-0 text-danger">Occupied</button>
                <button class="btn btn-white border-0 text-warning">Maint.</button>
            </div>
        </div>
    </div>

    <div class="d-flex gap-4 mb-4 p-3 bg-white rounded-4 shadow-sm">
        <div class="small fw-bold text-muted text-uppercase">Legend:</div>
        <div class="small"><span class="badge rounded-circle bg-success p-1 me-1"> </span> Vacant Bed</div>
        <div class="small"><span class="badge rounded-circle bg-danger p-1 me-1"> </span> Occupied Bed</div>
        <div class="small"><span class="badge rounded-circle bg-warning p-1 me-1"> </span> Under Maintenance</div>
        <div class="small ms-auto"><i class="fas fa-user-friends text-muted me-1"></i> Shared Unit</div>
    </div>

    <div class="floor-section mb-5">
        <h5 class="fw-bold text-indalo-purple border-bottom pb-2 mb-3">Floor 1 <span
                class="fw-normal text-muted small">(First Floor)</span></h5>

        <div class="row g-3">
            <div class="col-6 col-md-3 col-lg-2">
                <div class="card room-card border-0 shadow-sm rounded-4 h-100 border-top border-danger border-4">
                    <div class="card-body p-3 text-center">
                        <h6 class="fw-bold mb-1">Room 101</h6>
                        <p class="small text-muted mb-2">Single Suite</p>
                        <div class="bed-indicators d-flex justify-content-center">
                            <i class="fas fa-bed text-danger" title="Occupied by Lerato K."></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <div class="card room-card border-0 shadow-sm rounded-4 h-100 border-top border-warning border-4">
                    <div class="card-body p-3 text-center">
                        <h6 class="fw-bold mb-1">Room 102</h6>
                        <p class="small text-muted mb-2">Double Shared</p>
                        <div class="bed-indicators d-flex justify-content-center gap-2">
                            <i class="fas fa-bed text-danger" title="Occupied by Sipho M."></i>
                            <i class="fas fa-bed text-success" title="Vacant Bed"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <div class="card room-card border-0 shadow-sm rounded-4 h-100 bg-light opacity-75">
                    <div class="card-body p-3 text-center">
                        <h6 class="fw-bold mb-1">Room 103</h6>
                        <p class="small text-muted mb-2">Single Suite</p>
                        <i class="fas fa-tools text-warning mb-1"></i>
                        <span class="d-block small fw-bold text-warning">Maintenance</span>
                    </div>
                </div>
            </div>

            <?php for($i=104; $i<=108; $i++){ ?>
            <div class="col-6 col-md-3 col-lg-2">
                <div class="card room-card border-0 shadow-sm rounded-4 h-100 border-top border-success border-4">
                    <div class="card-body p-3 text-center">
                        <h6 class="fw-bold mb-1">Room <?= $i ?></h6>
                        <p class="small text-muted mb-2">Double Shared</p>
                        <div class="bed-indicators d-flex justify-content-center gap-2 text-success">
                            <i class="fas fa-bed"></i>
                            <i class="fas fa-bed"></i>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <div class="floor-section">
        <h5 class="fw-bold text-indalo-purple border-bottom pb-2 mb-3">Floor 2 <span
                class="fw-normal text-muted small">(Second Floor)</span></h5>
        <div class="row g-3">
            <div class="col-12 text-center py-4 bg-white rounded-4 border-dashed border-2">
                <p class="text-muted mb-0">Floor 2 contains 24 Double Shared units. <a href="#"
                        class="text-indalo-purple fw-bold">Expand Floor Map</a></p>
            </div>
        </div>
    </div>
</div>