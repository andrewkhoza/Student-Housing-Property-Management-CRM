<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Tribe Directory | ' . Yii::$app->params['siteName'];
?>

<div class="students-index-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">The Tribe Directory
            </h2>
            <p class="text-muted">Complete records for all active, pending, and archived residents.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex gap-2">
                <button class="btn btn-outline-secondary rounded-pill px-3 shadow-sm bg-white border-light">
                    <i class="fas fa-envelope-open-text me-2"></i> Bulk SMS/Email
                </button>
                <a href="<?= Url::to(['/student/export']) ?>" class="btn btn-indalo rounded-pill px-4 shadow-sm">
                    <i class="fas fa-file-csv me-2"></i> Export Directory
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Total Tribe</h6>
                <span class="h4 fw-bold text-indalo-purple mb-0">1,152</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">NSFAS Students</h6>
                <span class="h4 fw-bold text-indalo-rose mb-0">692</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">In Arrears</h6>
                <span class="h4 fw-bold text-danger mb-0">45</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">New Sign-ups</h6>
                <span class="h4 fw-bold text-success mb-0">12</span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-0 ps-3 rounded-pill-start"><i
                            class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-0 rounded-pill-end"
                        placeholder="Search by name, ID number, or room...">
                </div>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>All Residences</option>
                    <option>Nelspruit Central</option>
                    <option>Kanyamazane A</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>Funding: All</option>
                    <option>NSFAS</option>
                    <option>Private</option>
                    <option>Bursary</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>Status: All</option>
                    <option>Active</option>
                    <option>Evicted/Left</option>
                    <option>Pending Intake</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-white border rounded-pill w-100 fw-bold">Apply Filter</button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-uppercase">
                        <tr>
                            <th class="ps-4 py-3 text-muted small">Student Profile</th>
                            <th class="py-3 text-muted small">Residence / Room</th>
                            <th class="py-3 text-muted small">Funding Type</th>
                            <th class="py-3 text-muted small">Account Balance</th>
                            <th class="py-3 text-muted small">Status</th>
                            <th class="pe-4 py-3 text-end text-muted small">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-md bg-soft-purple text-indalo-purple rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 45px; height: 45px; font-weight: bold;">NM</div>
                                    <div>
                                        <div class="fw-bold text-dark">Nomvula Mabaso</div>
                                        <span class="small text-muted">University of Mpumalanga</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold small">Nelspruit Central</div>
                                <span class="text-muted small">Room 302-B</span>
                            </td>
                            <td><span class="badge bg-soft-purple text-indalo-purple rounded-pill px-3">NSFAS</span>
                            </td>
                            <td><span class="fw-bold text-success">R 0.00</span></td>
                            <td><span class="badge bg-success-soft text-success rounded-pill px-3">Active</span></td>
                            <td class="pe-4 text-end">
                                <a href="<?= Url::to(['/student/view', 'id' => 101]) ?>"
                                    class="btn btn-sm btn-light rounded-pill px-3 border shadow-sm">View Profile</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-md bg-soft-rose text-indalo-rose rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 45px; height: 45px; font-weight: bold;">JD</div>
                                    <div>
                                        <div class="fw-bold text-dark">John Dube</div>
                                        <span class="small text-muted">Tshwane Univ. of Tech</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold small">Kanyamazane A</div>
                                <span class="text-muted small">Room 104</span>
                            </td>
                            <td><span class="badge bg-soft-rose text-indalo-rose rounded-pill px-3">Private</span></td>
                            <td><span class="fw-bold text-danger">R 4,250.00</span></td>
                            <td><span class="badge bg-success-soft text-success rounded-pill px-3">Active</span></td>
                            <td class="pe-4 text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-light rounded-pill px-3 border shadow-sm"
                                        data-bs-toggle="dropdown">Manage</button>
                                    <ul class="dropdown-menu shadow border-0 rounded-4">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-wallet me-2"></i>
                                                Statement</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-file-contract me-2"></i>
                                                Lease Details</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-exchange-alt me-2"></i>
                                                Transfer Room</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="#"><i
                                                    class="fas fa-user-slash me-2"></i> Deactivate</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>