<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Active Lease Management | ' . Yii::$app->params['siteName'];
?>

<div class="leases-management-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Active Lease
                Agreements</h2>
            <p class="text-muted">Currently active contracts across all Indalo Tribe residences.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex gap-2">
                <button class="btn btn-outline-secondary rounded-pill px-3 shadow-sm bg-white">
                    <i class="fas fa-file-export me-2"></i> Export for NSFAS
                </button>
                <button class="btn btn-indalo rounded-pill px-4 shadow-sm">
                    <i class="fas fa-plus me-2"></i> Bulk Issue Leases
                </button>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Signed Leases</h6>
                <span class="h4 fw-bold text-success mb-0">1,080</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Awaiting Signature</h6>
                <span class="h4 fw-bold text-warning mb-0">72</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Expiring (30 Days)</h6>
                <span class="h4 fw-bold text-indalo-rose mb-0">15</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Terminated Early</h6>
                <span class="h4 fw-bold text-danger mb-0">4</span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Lease Registry</h5>
                <div class="search-box position-relative">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    <input type="text" class="form-control rounded-pill ps-5 border-light"
                        placeholder="Search Student or Room..." style="width: 300px;">
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 mt-3">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small">Resident / Room</th>
                            <th class="py-3 text-muted small">Period</th>
                            <th class="py-3 text-muted small">Monthly Rent</th>
                            <th class="py-3 text-muted small">Type</th>
                            <th class="py-3 text-muted small">Digital Sign</th>
                            <th class="pe-4 py-3 text-end text-muted small">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-indalo-purple">Nomvula Mabaso</div>
                                <span class="small text-muted">Nelspruit Central • <strong>Room 302-B</strong></span>
                            </td>
                            <td>
                                <div class="small fw-medium">15 Jan '25 - 30 Nov '25</div>
                                <div class="progress mt-1" style="height: 4px; width: 100px;">
                                    <div class="progress-bar bg-indalo-purple" style="width: 85%;"></div>
                                </div>
                            </td>
                            <td><span class="fw-bold">R 4,250</span></td>
                            <td><span class="badge bg-soft-purple text-indalo-purple px-2">NSFAS</span></td>
                            <td>
                                <div class="d-flex align-items-center text-success small fw-bold">
                                    <i class="fas fa-check-double me-1"></i> Completed
                                </div>
                                <span class="text-muted" style="font-size: 0.7rem;">IP: 197.xx.xx.xx</span>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="#" class="btn btn-sm btn-light rounded-pill px-3 shadow-sm border">View
                                    Lease</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-indalo-purple">John Dube</div>
                                <span class="small text-muted">Kanyamazane A • <strong>Room 104</strong></span>
                            </td>
                            <td>
                                <div class="small fw-medium">01 Feb '25 - 30 Nov '25</div>
                                <div class="progress mt-1" style="height: 4px; width: 100px;">
                                    <div class="progress-bar bg-indalo-rose" style="width: 78%;"></div>
                                </div>
                            </td>
                            <td><span class="fw-bold">R 3,800</span></td>
                            <td><span class="badge bg-soft-rose text-indalo-rose px-2">Private</span></td>
                            <td>
                                <div class="d-flex align-items-center text-warning small fw-bold">
                                    <i class="fas fa-clock me-1"></i> Pending
                                </div>
                                <a href="#" class="text-indalo-purple" style="font-size: 0.7rem;">Resend Link</a>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-light rounded-pill px-3"
                                        data-bs-toggle="dropdown">Manage</button>
                                    <ul class="dropdown-menu shadow border-0 rounded-4">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i> Amend
                                                Dates</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-2"></i>
                                                Download PDF</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="#"><i
                                                    class="fas fa-trash-alt me-2"></i> Terminate Lease</a></li>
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