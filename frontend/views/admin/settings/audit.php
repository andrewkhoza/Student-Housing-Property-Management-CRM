<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'System Audit Trails | ' . Yii::$app->params['siteName'];
?>

<div class="audit-trail-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Audit Trails</h2>
            <p class="text-muted">Forensic activity logs for security monitoring and accountability.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                <button class="btn btn-white border-end"><i class="fas fa-print me-2"></i> Print</button>
                <button class="btn btn-indalo rounded-pill-end px-4 shadow-sm">
                    <i class="fas fa-file-csv me-2"></i> Export Logs
                </button>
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
                        placeholder="Search User or Action...">
                </div>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>All Modules</option>
                    <option>Finance</option>
                    <option>Leases</option>
                    <option>Maintenance</option>
                    <option>User Auth</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>User Type</option>
                    <option>Managers</option>
                    <option>Students</option>
                    <option>Super Admin</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control border-0 rounded-pill px-3 shadow-none" title="Filter by date">
            </div>
            <div class="col-md-2">
                <button class="btn btn-white border rounded-pill w-100 fw-bold">Filter Logs</button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small text-uppercase">Timestamp</th>
                            <th class="py-3 text-muted small text-uppercase">User Account</th>
                            <th class="py-3 text-muted small text-uppercase">Action Performed</th>
                            <th class="py-3 text-muted small text-uppercase">Module</th>
                            <th class="py-3 text-muted small text-uppercase">Origin IP</th>
                            <th class="pe-4 py-3 text-end text-muted small text-uppercase">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="small fw-bold text-dark">25 Dec 2025</div>
                                <span class="text-muted" style="font-size: 0.75rem;">08:14:22 AM</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-xs bg-soft-rose text-indalo-rose rounded-circle me-2 text-center"
                                        style="width:30px; line-height:30px; font-size:10px; font-weight:bold;">LK</div>
                                    <span class="small fw-bold">Lerato Khoza</span>
                                </div>
                            </td>
                            <td>
                                <span class="text-dark small">Manually adjusted account balance for
                                    <strong>#ST-9921</strong></span>
                            </td>
                            <td><span class="badge bg-soft-rose text-indalo-rose rounded-pill px-2">Finance</span></td>
                            <td class="text-muted small">197.185.xx.xx</td>
                            <td class="pe-4 text-end">
                                <button class="btn btn-link text-indalo-purple p-0 small shadow-none"><i
                                        class="fas fa-eye"></i></button>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="small fw-bold text-dark">25 Dec 2025</div>
                                <span class="text-muted" style="font-size: 0.75rem;">07:45:10 AM</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-xs bg-soft-purple text-indalo-purple rounded-circle me-2 text-center"
                                        style="width:30px; line-height:30px; font-size:10px; font-weight:bold;">SM</div>
                                    <span class="small fw-bold">Sipho Mdluli</span>
                                </div>
                            </td>
                            <td>
                                <span class="text-dark small">Issued bulk lease renewal for <strong>Nelspruit
                                        Central</strong></span>
                            </td>
                            <td><span class="badge bg-soft-purple text-indalo-purple rounded-pill px-2">Leases</span>
                            </td>
                            <td class="text-muted small">102.65.xx.xx</td>
                            <td class="pe-4 text-end">
                                <button class="btn btn-link text-indalo-purple p-0 small shadow-none"><i
                                        class="fas fa-eye"></i></button>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4 text-danger">
                                <div class="small fw-bold">24 Dec 2025</div>
                                <span style="font-size: 0.75rem;">23:55:01 PM</span>
                            </td>
                            <td>
                                <span class="small fw-bold">System (Auto)</span>
                            </td>
                            <td>
                                <span class="text-danger small fw-bold">Failed Login Attempt - Multiple Failures</span>
                            </td>
                            <td><span class="badge bg-danger text-white rounded-pill px-2">Security</span></td>
                            <td class="text-danger small fw-bold">41.13.xx.xx</td>
                            <td class="pe-4 text-end">
                                <button class="btn btn-link text-danger p-0 small shadow-none"><i
                                        class="fas fa-ban"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>