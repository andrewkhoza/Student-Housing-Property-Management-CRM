<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Maintenance Portfolio Oversight | ' . Yii::$app->params['siteName'];
?>

<div class="maintenance-admin-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Maintenance
                Management</h2>
            <p class="text-muted">Overseeing repairs and contractor performance across all Tribe residences.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex gap-2">
                <button class="btn btn-outline-secondary rounded-pill px-3 shadow-sm bg-white border-light">
                    <i class="fas fa-print me-2"></i> Work Orders
                </button>
                <a href="<?= Url::to(['/maintenance/report']) ?>" class="btn btn-indalo rounded-pill px-4 shadow-sm">
                    <i class="fas fa-chart-pie me-2"></i> Cost Analysis
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Open Faults</h6>
                <span class="h4 fw-bold text-indalo-purple mb-0">34</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Critical (High)</h6>
                <span class="h4 fw-bold text-danger mb-0">6</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Avg Resolution</h6>
                <span class="h4 fw-bold text-success mb-0">1.8 Days</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">MTD Spend</h6>
                <span class="h4 fw-bold text-indalo-rose mb-0">R 12,450</span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group">
                    <span class="input-group-text bg-white border-0 ps-3 rounded-pill-start"><i
                            class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-0 rounded-pill-end"
                        placeholder="Search Fault or Room...">
                </div>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>All Properties</option>
                    <option>Nelspruit Central</option>
                    <option>Kanyamazane Block A</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>Status: All</option>
                    <option>Pending</option>
                    <option>In Progress</option>
                    <option>Resolved</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>Category: All</option>
                    <option>Plumbing</option>
                    <option>Electrical</option>
                    <option>Structural</option>
                </select>
            </div>
            <div class="col-md-3 text-end">
                <button class="btn btn-white border rounded-pill px-4">Apply Filters</button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small">Job Details</th>
                            <th class="py-3 text-muted small">Location</th>
                            <th class="py-3 text-muted small">Priority</th>
                            <th class="py-3 text-muted small">Reported</th>
                            <th class="py-3 text-muted small">Status</th>
                            <th class="pe-4 py-3 text-end text-muted small">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">Broken Window Pane</div>
                                <span class="badge bg-soft-purple text-indalo-purple small">Structural</span>
                            </td>
                            <td>
                                <div class="small fw-bold">Kanyamazane A</div>
                                <span class="text-muted small">Room 204 (Shared)</span>
                            </td>
                            <td><span class="text-danger fw-bold small"><i class="fas fa-circle me-1"
                                        style="font-size: 8px;"></i> High</span></td>
                            <td>
                                <div class="small">22 Dec 2025</div>
                                <span class="text-muted" style="font-size: 0.7rem;">3 Days Ago</span>
                            </td>
                            <td><span class="badge bg-warning-soft text-warning rounded-pill px-3">Assigned</span></td>
                            <td class="pe-4 text-end">
                                <a href="<?= Url::to(['/maintenance/view', 'id' => 1]) ?>"
                                    class="btn btn-sm btn-light rounded-pill px-3">Details</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">No Hot Water</div>
                                <span class="badge bg-soft-rose text-indalo-rose small">Plumbing</span>
                            </td>
                            <td>
                                <div class="small fw-bold">Nelspruit Central</div>
                                <span class="text-muted small">Block B, 2nd Floor</span>
                            </td>
                            <td><span class="text-danger fw-bold small"><i class="fas fa-circle me-1"
                                        style="font-size: 8px;"></i> Emergency</span></td>
                            <td>
                                <div class="small">24 Dec 2025</div>
                                <span class="text-muted" style="font-size: 0.7rem;">Today, 08:30 AM</span>
                            </td>
                            <td><span class="badge bg-soft-purple text-indalo-purple rounded-pill px-3">Pending</span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-indalo-purple rounded-pill px-3"
                                        data-bs-toggle="dropdown">Action</button>
                                    <ul class="dropdown-menu shadow border-0 rounded-4">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-user-tools me-2"></i>
                                                Assign Contractor</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-phone me-2"></i> Call
                                                Manager</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-success" href="#"><i
                                                    class="fas fa-check-circle me-2"></i> Mark as Fixed</a></li>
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