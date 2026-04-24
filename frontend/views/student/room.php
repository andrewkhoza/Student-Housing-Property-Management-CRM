<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'My Room Details | ' . Yii::$app->params['siteName'];
?>

<div class="room-details-page pb-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">My Living Space</h2>
            <p class="text-muted">Detailed information about your home at Indalo.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-soft-purple text-indalo-purple p-2 px-3 rounded-pill">
                <i class="fas fa-check-circle me-1"></i> Currently Occupied
            </span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="room-icon-large me-3">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">Room 302 - Wing B</h4>
                            <p class="text-muted mb-0">Indalo Nelspruit Central • 2nd Floor</p>
                        </div>
                    </div>

                    <div class="row pt-2 border-top">
                        <div class="col-6 mb-3">
                            <label class="small text-muted d-block">Room Type</label>
                            <span class="fw-semibold">Double Shared Suite</span>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="small text-muted d-block">Monthly Rent</label>
                            <span class="fw-semibold text-indalo-rose">R 4,250.00</span>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block">Move-in Date</label>
                            <span class="fw-semibold">15 Jan 2025</span>
                        </div>
                        <div class="col-6">
                            <label class="small text-muted d-block">Wifi Password</label>
                            <span class="fw-semibold text-indalo-purple">IndaloTribe_2025</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Room Inventory</h5>
                    <p class="small text-muted">Items assigned to your care.</p>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Item</th>
                                    <th>Condition</th>
                                    <th class="text-end pe-4">Asset ID</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4 fw-medium">Single Bed & Mattress</td>
                                    <td><span class="badge bg-success-soft text-success">Good</span></td>
                                    <td class="text-end pe-4 text-muted small">IND-BED-302B</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 fw-medium">Study Desk & Lamp</td>
                                    <td><span class="badge bg-success-soft text-success">New</span></td>
                                    <td class="text-end pe-4 text-muted small">IND-DSK-0921</td>
                                </tr>
                                <tr>
                                    <td class="ps-4 fw-medium">Bar Fridge (Shared)</td>
                                    <td><span class="badge bg-warning-soft text-warning">Minor Scratches</span></td>
                                    <td class="text-end pe-4 text-muted small">IND-FRG-442</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">My Tribe (Roommates)</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-sm me-3">
                            <img src="<?= Url::to(['/images/avatar-1.png']) ?>" class="rounded-circle border" width="45"
                                height="45">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold">Thabo Mdluli</h6>
                            <span class="small text-muted">2nd Year Engineering</span>
                        </div>
                        <a href="mailto:thabo@example.com" class="btn btn-icon-soft"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-soft-peach">
                <div class="card-body p-4 text-center">
                    <div class="mb-3 text-indalo-peach">
                        <i class="fas fa-shield-alt fa-3x"></i>
                    </div>
                    <h5 class="fw-bold text-indalo-text">Residence Handbook</h5>
                    <p class="small text-muted mb-4">Stay updated with our community rules and safety guidelines.</p>
                    <a href="<?= Url::to(['/site/handbook']) ?>" class="btn btn-indalo-purple w-100 rounded-pill">
                        Download PDF Handbook
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>