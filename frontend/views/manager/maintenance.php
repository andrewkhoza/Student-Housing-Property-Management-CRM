<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Maintenance Log | ' . Yii::$app->params['siteName'];
?>

<div class="maintenance-log-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Residence Maintenance
                Log</h2>
            <p class="text-muted">Track and resolve facility issues for <span class="fw-bold">Nelspruit Central</span>.
            </p>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="<?= Url::to(['/maintenance/create']) ?>" class="btn btn-indalo rounded-pill px-4 shadow-sm">
                <i class="fas fa-tools me-2"></i> Log New Fault
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">New Requests</h6>
                <span class="h4 fw-bold text-indalo-purple mb-0">8</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">In Progress</h6>
                <span class="h4 fw-bold text-warning mb-0">14</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-top border-indalo-rose border-4">
                <h6 class="text-muted small text-uppercase mb-1">High Priority</h6>
                <span class="h4 fw-bold text-indalo-rose mb-0">3</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Resolved (7 Days)</h6>
                <span class="h4 fw-bold text-success mb-0">22</span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" class="form-control border-0 rounded-pill px-3"
                    placeholder="Search by Room # or Issue...">
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3">
                    <option>Status: All</option>
                    <option>New</option>
                    <option>Assigned</option>
                    <option>Resolved</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3">
                    <option>Priority: All</option>
                    <option>Urgent</option>
                    <option>Normal</option>
                    <option>Scheduled</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3">
                    <option>Category: All</option>
                    <option>Plumbing</option>
                    <option>Electrical</option>
                    <option>Appliances</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-white border rounded-pill w-100 fw-bold">Filter</button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small text-uppercase">Fault Details</th>
                            <th class="py-3 text-muted small text-uppercase">Room</th>
                            <th class="py-3 text-muted small text-uppercase">Priority</th>
                            <th class="py-3 text-muted small text-uppercase">Assigned To</th>
                            <th class="py-3 text-muted small text-uppercase">Status</th>
                            <th class="pe-4 py-3 text-end text-muted small text-uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">No Hot Water in Shower</div>
                                <div class="d-flex gap-2 mt-1">
                                    <span class="badge bg-soft-rose text-indalo-rose small rounded-pill">Plumbing</span>
                                    <span class="text-muted small" style="font-size: 0.7rem;"><i
                                            class="far fa-clock me-1"></i> Reported 2h ago</span>
                                </div>
                            </td>
                            <td><span class="fw-bold">Room 104</span></td>
                            <td><span class="text-danger fw-bold small"><i class="fas fa-exclamation-triangle me-1"></i>
                                    Emergency</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-xs bg-light text-muted rounded-circle me-2 text-center"
                                        style="width:28px; line-height:28px; font-size:10px;">?</div>
                                    <span class="small text-muted">Unassigned</span>
                                </div>
                            </td>
                            <td><span class="badge bg-soft-rose text-indalo-rose px-3 rounded-pill">New Request</span>
                            </td>
                            <td class="pe-4 text-end">
                                <button class="btn btn-sm btn-indalo-purple rounded-pill px-3">Assign Worker</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">Clogged Kitchen Sink</div>
                                <div class="d-flex gap-2 mt-1">
                                    <span
                                        class="badge bg-soft-purple text-indalo-purple small rounded-pill">Plumbing</span>
                                    <span class="text-muted small" style="font-size: 0.7rem;"><i
                                            class="far fa-clock me-1"></i> Yesterday</span>
                                </div>
                            </td>
                            <td><span class="fw-bold">Room 302-B</span></td>
                            <td><span class="text-muted small fw-bold">Normal</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-xs bg-soft-purple text-indalo-purple rounded-circle me-2 text-center"
                                        style="width:28px; line-height:28px; font-size:10px;">JM</div>
                                    <span class="small fw-bold">John M. (Handyman)</span>
                                </div>
                            </td>
                            <td><span class="badge bg-soft-purple text-indalo-purple px-3 rounded-pill">In
                                    Progress</span></td>
                            <td class="pe-4 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light rounded-pill px-3 border"
                                        data-bs-toggle="dropdown">Update</button>
                                    <ul class="dropdown-menu shadow border-0 rounded-4">
                                        <li><a class="dropdown-item" href="#"><i
                                                    class="fas fa-check-circle me-2 text-success"></i> Mark as
                                                Resolved</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-comment-dots me-2"></i>
                                                Message Resident</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-user-edit me-2"></i>
                                                Change Worker</a></li>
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