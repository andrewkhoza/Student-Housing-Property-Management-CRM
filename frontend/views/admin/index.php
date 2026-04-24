<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Super Admin Portal | ' . Yii::$app->params['siteName'];
?>

<div class="super-admin-dashboard pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Executive Overview
            </h2>
            <p class="text-muted">Consolidated data for the entire Indalo Tribe Portfolio.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="btn-group shadow-sm rounded-pill p-1 bg-white me-2">
                <button class="btn btn-sm btn-success rounded-pill px-3">Apps: Open</button>
                <button class="btn btn-sm btn-light rounded-pill px-3">System: Live</button>
            </div>
            <button class="btn btn-indalo rounded-pill px-4 shadow-sm">
                <i class="fas fa-file-download me-2"></i> Financial Report
            </button>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-lg rounded-4 bg-indalo-gradient text-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon bg-white bg-opacity-25 text-white">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <span class="badge bg-white text-indalo-purple rounded-pill">+12.5%</span>
                    </div>
                    <h6 class="text-white text-opacity-75 small text-uppercase fw-bold">Total Portfolio Revenue</h6>
                    <h2 class="fw-bold mb-0">R 8.4M</h2>
                    <p class="small mb-0 text-white text-opacity-50">Private (40%) | NSFAS (60%)</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon bg-soft-purple text-indalo-purple">
                            <i class="fas fa-bed"></i>
                        </div>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold">Global Occupancy</h6>
                    <h2 class="fw-bold mb-0">1,152 <span class="text-muted small fw-normal">/ 1,200</span></h2>
                    <p class="small mb-0 text-muted">96% Capacity Across 3 Sites</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon bg-soft-peach text-indalo-peach">
                            <i class="fas fa-user-shield"></i>
                        </div>
                    </div>
                    <h6 class="text-muted small text-uppercase fw-bold">Active Managers</h6>
                    <h2 class="fw-bold mb-0">8</h2>
                    <p class="small mb-0 text-muted">All Managers Currently Online</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-soft-rose">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="stat-icon bg-white text-indalo-rose shadow-sm">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <h6 class="text-indalo-rose small text-uppercase fw-bold">Critical Maintenance</h6>
                    <h2 class="fw-bold mb-0">5</h2>
                    <p class="small mb-0 text-muted">Awaiting Manager Assignment</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Property Performance Matrix</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light rounded-pill dropdown-toggle" data-bs-toggle="dropdown">Last
                            30 Days</button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-muted small">Property Name</th>
                                    <th class="py-3 text-muted small">Revenue Collected</th>
                                    <th class="py-3 text-muted small">Pending Maintenance</th>
                                    <th class="pe-4 py-3 text-end text-muted small">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4">
                                        <h6 class="fw-bold mb-0">Nelspruit Central</h6>
                                        <span class="small text-muted">Admin: Sipho M.</span>
                                    </td>
                                    <td><span class="fw-bold text-success">R 450,200</span> <small
                                            class="text-muted">(98%)</small></td>
                                    <td><span class="badge bg-soft-purple text-indalo-purple rounded-pill">12
                                            Open</span></td>
                                    <td class="pe-4 text-end">
                                        <a href="#" class="btn btn-sm btn-outline-light text-dark">Manage Site</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-4">
                                        <h6 class="fw-bold mb-0">Kanyamazane Block A</h6>
                                        <span class="small text-muted">Admin: Lerato K.</span>
                                    </td>
                                    <td><span class="fw-bold text-warning">R 310,000</span> <small
                                            class="text-muted">(82%)</small></td>
                                    <td><span class="badge bg-soft-rose text-indalo-rose rounded-pill">28 Open</span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <a href="#" class="btn btn-sm btn-outline-light text-dark">Manage Site</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">System Activity</h5>
                </div>
                <div class="card-body p-4">
                    <div class="log-item d-flex mb-3 border-bottom pb-3">
                        <div class="log-icon me-3 text-indalo-purple"><i class="fas fa-shield-alt"></i></div>
                        <div>
                            <p class="small mb-0"><strong>Security Audit:</strong> Database backed up to cloud.</p>
                            <span class="text-muted" style="font-size: 0.75rem;">10 mins ago</span>
                        </div>
                    </div>
                    <div class="log-item d-flex mb-3">
                        <div class="log-icon me-3 text-indalo-rose"><i class="fas fa-user-lock"></i></div>
                        <div>
                            <p class="small mb-0"><strong>Manager Lockout:</strong> Manager 'Lerato K' password reset.
                            </p>
                            <span class="text-muted" style="font-size: 0.75rem;">2 hours ago</span>
                        </div>
                    </div>
                    <a href="<?= Url::to(['/admin/logs']) ?>" class="btn btn-light w-100 rounded-pill mt-3 small">View
                        Full System Audit</a>
                </div>
            </div>
        </div>
    </div>
</div>