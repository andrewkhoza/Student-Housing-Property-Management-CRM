<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Current Residents | ' . Yii::$app->params['siteName'];
?>

<div class="current-residents-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Current Residents
            </h2>
            <p class="text-muted">Nelspruit Central: <span class="fw-bold text-dark">176 Active Members</span></p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex gap-2">
                <button class="btn btn-outline-secondary rounded-pill px-3 shadow-sm bg-white border-light">
                    <i class="fas fa-print me-2"></i> Room List
                </button>
                <button class="btn btn-indalo rounded-pill px-4 shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#announcementModal">
                    <i class="fas fa-bullhorn me-2"></i> Notify All
                </button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light p-3">
        <div class="row g-2">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-0 ps-3 rounded-pill-start"><i
                            class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-0 rounded-pill-end"
                        placeholder="Search by name, room, or student ID...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select border-0 rounded-pill px-3">
                    <option>All Floors</option>
                    <option>Floor 1</option>
                    <option>Floor 2</option>
                    <option>Floor 3</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select border-0 rounded-pill px-3">
                    <option>Funding Type: All</option>
                    <option>NSFAS</option>
                    <option>Private Pay</option>
                    <option>Bursary</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-white border rounded-pill w-100 fw-bold shadow-none">Filter</button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small text-uppercase">Resident</th>
                            <th class="py-3 text-muted small text-uppercase">Room Info</th>
                            <th class="py-3 text-muted small text-uppercase">University</th>
                            <th class="py-3 text-muted small text-uppercase">Checked In</th>
                            <th class="py-3 text-muted small text-uppercase">Account Status</th>
                            <th class="pe-4 py-3 text-end text-muted small text-uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-purple text-indalo-purple rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px; font-weight: bold;">SM</div>
                                    <div>
                                        <h6 class="fw-bold mb-0">Sipho Mdluli</h6>
                                        <span class="small text-muted">ID: 020115XXXXXXX</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold small">Room 102</div>
                                <span class="badge bg-light text-dark border fw-normal" style="font-size: 0.7rem;">Bed A
                                    (Shared)</span>
                            </td>
                            <td><span class="small">UMP - Nelspruit</span></td>
                            <td>
                                <div class="text-success small fw-bold"><i class="fas fa-check-circle me-1"></i> 12 Jan
                                    '25</div>
                            </td>
                            <td><span class="badge bg-success-soft text-success px-3 rounded-pill">Paid</span></td>
                            <td class="pe-4 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light rounded-pill px-3 border shadow-sm"
                                        data-bs-toggle="dropdown">Manage</button>
                                    <ul class="dropdown-menu shadow border-0 rounded-4">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-user-tag me-2"></i> View
                                                Profile</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-tools me-2"></i> Log
                                                Fault</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-key me-2"></i> Reset
                                                Keycard</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="#"><i
                                                    class="fas fa-sign-out-alt me-2"></i> Check Out</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-rose text-indalo-rose rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px; font-weight: bold;">LN</div>
                                    <div>
                                        <h6 class="fw-bold mb-0">Lerato Nxumalo</h6>
                                        <span class="small text-muted">ID: 030822XXXXXXX</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold small">Room 405</div>
                                <span class="badge bg-light text-dark border fw-normal"
                                    style="font-size: 0.7rem;">Single Suite</span>
                            </td>
                            <td><span class="small">TUT - Mbombela</span></td>
                            <td>
                                <div class="text-warning small fw-bold"><i class="fas fa-clock me-1"></i> Pending</div>
                            </td>
                            <td><span class="badge bg-warning-soft text-warning px-3 rounded-pill">Arrears</span></td>
                            <td class="pe-4 text-end">
                                <a href="#" class="btn btn-sm btn-soft-purple rounded-pill px-3">Process Entry</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>