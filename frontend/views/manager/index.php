<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Residence Manager Dashboard | ' . Yii::$app->params['siteName'];
?>

<div class="manager-dashboard pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Residence Overview
            </h2>
            <p class="text-muted">Managing: <span class="fw-bold text-dark">Nelspruit Central Residence</span></p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="d-inline-flex bg-white p-2 rounded-pill shadow-sm border">
                <span class="ms-3 me-2 small fw-bold my-auto text-muted">Term:</span>
                <select class="form-select border-0 bg-transparent fw-bold text-indalo-purple shadow-none"
                    style="width: auto;">
                    <option selected>Semester 1, 2026</option>
                    <option>Semester 2, 2025</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="stat-icon bg-soft-purple text-indalo-purple">
                            <i class="fas fa-door-open"></i>
                        </div>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold">Current Occupancy</h6>
                    <h3 class="fw-bold mb-0">98.2%</h3>
                    <p class="small text-muted mb-0">176 / 180 Beds</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-top border-indalo-rose border-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="stat-icon bg-soft-rose text-indalo-rose">
                            <i class="fas fa-tools"></i>
                        </div>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold">Active Faults</h6>
                    <h3 class="fw-bold mb-0">12</h3>
                    <p class="small text-danger fw-bold mb-0"><i class="fas fa-exclamation-circle me-1"></i> 3 Critical
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="stat-icon bg-soft-peach text-indalo-peach">
                            <i class="fas fa-key"></i>
                        </div>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold">Pending Arrivals</h6>
                    <h3 class="fw-bold mb-0">8</h3>
                    <p class="small text-muted mb-0">Scheduled for today</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="stat-icon bg-light text-muted">
                            <i class="fas fa-file-signature"></i>
                        </div>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold">Unsigned Leases</h6>
                    <h3 class="fw-bold mb-0">14</h3>
                    <p class="small text-warning fw-bold mb-0">Needs Follow-up</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent Maintenance Requests</h5>
                    <a href="<?= Url::to(['/maintenance/index']) ?>"
                        class="btn btn-sm btn-soft-purple rounded-pill px-3">View Maintenance Hub</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 mt-2">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-muted small">Resident / Room</th>
                                    <th class="py-3 text-muted small">Issue Description</th>
                                    <th class="py-3 text-muted small">Priority</th>
                                    <th class="pe-4 py-3 text-end text-muted small">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold small">Thabo Mdluli</div>
                                        <span class="text-muted small">Room 102 (Unit A)</span>
                                    </td>
                                    <td class="small">Leaking shower head - water wasting.</td>
                                    <td><span class="badge bg-soft-rose text-indalo-rose rounded-pill">High</span></td>
                                    <td class="pe-4 text-end"><span
                                            class="badge bg-light text-muted border px-3">Logged</span></td>
                                </tr>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold small">Zanele Khumalo</div>
                                        <span class="text-muted small">Room 405 (Single)</span>
                                    </td>
                                    <td class="small">WiFi signal weak in far corner.</td>
                                    <td><span class="badge bg-light text-muted rounded-pill">Medium</span></td>
                                    <td class="pe-4 text-end"><span
                                            class="badge bg-soft-purple text-indalo-purple px-3">Assigned</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-lg rounded-4 bg-indalo-gradient text-white h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Today's Checklist</h5>

                    <div class="d-flex align-items-start mb-4">
                        <div class="form-check custom-check">
                            <input class="form-check-input" type="checkbox" value="" id="task1">
                        </div>
                        <div class="ms-2">
                            <label class="fw-bold mb-0 d-block" for="task1" style="font-size: 0.9rem;">Room 102
                                Inspection</label>
                            <span class="small opacity-75">Scheduled for 10:00 AM</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="form-check custom-check">
                            <input class="form-check-input" type="checkbox" value="" id="task2">
                        </div>
                        <div class="ms-2">
                            <label class="fw-bold mb-0 d-block" for="task2" style="font-size: 0.9rem;">Contractor
                                Meeting</label>
                            <span class="small opacity-75">Generator service at 2:00 PM</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="form-check custom-check">
                            <input class="form-check-input" type="checkbox" value="" id="task3">
                        </div>
                        <div class="ms-2">
                            <label class="fw-bold mb-0 d-block" for="task3" style="font-size: 0.9rem;">NSFAS
                                Verify</label>
                            <span class="small opacity-75">Vetting 12 new applicants</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-top border-white border-opacity-25 text-center">
                        <button class="btn btn-light w-100 rounded-pill fw-bold text-indalo-purple">Post Community
                            Notice</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>