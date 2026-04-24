<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'System Managers | ' . Yii::$app->params['siteName'];
?>

<div class="managers-index-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Residence Managers
            </h2>
            <p class="text-muted">Manage administrative accounts and property assignments.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex gap-2">
                <a href="<?= Url::to(['/accounts/manager-logs']) ?>"
                    class="btn btn-outline-secondary rounded-pill px-3 shadow-sm bg-white border-light">
                    <i class="fas fa-history me-2"></i> Access Logs
                </a>
                <a href="<?= Url::to(['/accounts/create-manager']) ?>"
                    class="btn btn-indalo rounded-pill px-4 shadow-sm">
                    <i class="fas fa-user-plus me-2"></i> Add New Manager
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Total Staff</h6>
                <span class="h4 fw-bold text-indalo-purple mb-0">8 Accounts</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Currently Online</h6>
                <span class="h4 fw-bold text-success mb-0">5 Active</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Pending Actions</h6>
                <span class="h4 fw-bold text-indalo-rose mb-0">12 Tasks</span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-0 ps-3 rounded-pill-start"><i
                            class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-0 rounded-pill-end"
                        placeholder="Search by name, email or staff ID...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>Filter by Residence</option>
                    <option>Nelspruit Central</option>
                    <option>Kanyamazane A</option>
                    <option>Kanyamazane B</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>Status: All</option>
                    <option>Active</option>
                    <option>Suspended</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-white border rounded-pill w-100 fw-bold">Apply</button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-uppercase">
                        <tr>
                            <th class="ps-4 py-3 text-muted small">Manager Details</th>
                            <th class="py-3 text-muted small">Property Assignment</th>
                            <th class="py-3 text-muted small">Last Activity</th>
                            <th class="py-3 text-muted small">Account Status</th>
                            <th class="pe-4 py-3 text-end text-muted small">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-md bg-soft-purple text-indalo-purple rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 45px; height: 45px; font-weight: bold;">SM</div>
                                    <div>
                                        <div class="fw-bold text-dark">Sipho Mdluli</div>
                                        <span class="small text-muted">sipho.m@indalotribe.co.za</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold small">Nelspruit Central</div>
                                <span class="badge bg-light text-muted border py-1 px-2 mt-1"
                                    style="font-size: 0.65rem;">SENIOR MANAGER</span>
                            </td>
                            <td>
                                <div class="small fw-medium">Active Now</div>
                                <span class="text-muted" style="font-size: 0.7rem;">Dashboard: Room Matrix</span>
                            </td>
                            <td><span class="badge bg-success-soft text-success rounded-pill px-3">Active</span></td>
                            <td class="pe-4 text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-light rounded-pill px-3 border"
                                        data-bs-toggle="dropdown">Manage</button>
                                    <ul class="dropdown-menu shadow border-0 rounded-4">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-user-edit me-2"></i> Edit
                                                Profile</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-building me-2"></i>
                                                Reassign Property</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-key me-2"></i> Reset
                                                Password</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="#"><i
                                                    class="fas fa-user-lock me-2"></i> Suspend Account</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-md bg-soft-rose text-indalo-rose rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 45px; height: 45px; font-weight: bold;">LK</div>
                                    <div>
                                        <div class="fw-bold text-dark">Lerato Khoza</div>
                                        <span class="small text-muted">lerato.k@indalotribe.co.za</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold small">Kanyamazane A</div>
                                <span class="badge bg-light text-muted border py-1 px-2 mt-1"
                                    style="font-size: 0.65rem;">JUNIOR MANAGER</span>
                            </td>
                            <td>
                                <div class="small fw-medium">Yesterday, 16:45</div>
                                <span class="text-muted" style="font-size: 0.7rem;">Logged out</span>
                            </td>
                            <td><span class="badge bg-success-soft text-success rounded-pill px-3">Active</span></td>
                            <td class="pe-4 text-end">
                                <a href="<?= Url::to(['/accounts/view-manager', 'id' => 2]) ?>"
                                    class="btn btn-sm btn-light rounded-pill px-3 border">View Stats</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>