<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Global Asset Register | ' . Yii::$app->params['siteName'];
?>

<div class="asset-register-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Asset Register</h2>
            <p class="text-muted">Master inventory tracking across all properties and offices.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex gap-2">
                <button class="btn btn-outline-secondary rounded-pill px-3 shadow-sm bg-white border-light">
                    <i class="fas fa-barcode me-2"></i> Print Asset Tags
                </button>
                <a href="<?= Url::to(['/assets/create']) ?>" class="btn btn-indalo rounded-pill px-4 shadow-sm">
                    <i class="fas fa-plus me-2"></i> Add New Asset
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Total Assets</h6>
                <span class="h4 fw-bold text-indalo-purple mb-0">2,450</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Total Value</h6>
                <span class="h4 fw-bold text-success mb-0">R 4.2M</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Due for Service</h6>
                <span class="h4 fw-bold text-warning mb-0">18</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h6 class="text-muted small text-uppercase mb-1">Write-offs (YTD)</h6>
                <span class="h4 fw-bold text-danger mb-0">12</span>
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
                        placeholder="Search Asset Name, Serial or Tag ID...">
                </div>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>All Locations</option>
                    <option>Nelspruit Central</option>
                    <option>Kanyamazane A</option>
                    <option>Head Office</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>Category: All</option>
                    <option>Furniture</option>
                    <option>Appliances</option>
                    <option>IT Equipment</option>
                    <option>Safety</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>Status: All</option>
                    <option>In Use</option>
                    <option>In Storage</option>
                    <option>Missing</option>
                    <option>Retired</option>
                </select>
            </div>
            <div class="col-md-2 text-end">
                <button class="btn btn-white border rounded-pill w-100">Apply</button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small">Asset Tag / Name</th>
                            <th class="py-3 text-muted small">Location</th>
                            <th class="py-3 text-muted small">Purchase Date</th>
                            <th class="py-3 text-muted small">Condition</th>
                            <th class="py-3 text-muted small">Status</th>
                            <th class="pe-4 py-3 text-end text-muted small">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="asset-thumb me-3 bg-soft-purple text-indalo-purple rounded-3 d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class="fas fa-fridge"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">Samsung Bar Fridge 120L</div>
                                        <span class="badge bg-light text-muted small border">TAG: IND-FR-882</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-bold">Nelspruit Central</div>
                                <span class="text-muted small">Room 302 (Unit B)</span>
                            </td>
                            <td>
                                <div class="small">12 Jan 2024</div>
                                <span class="text-muted" style="font-size: 0.7rem;">Warranty till Jan 2026</span>
                            </td>
                            <td><span class="badge bg-success-soft text-success rounded-pill px-3">Excellent</span></td>
                            <td><span class="text-indalo-purple fw-bold small">In Use</span></td>
                            <td class="pe-4 text-end">
                                <div class="dropdown d-inline">
                                    <button class="btn btn-sm btn-light rounded-pill px-3"
                                        data-bs-toggle="dropdown">Manage</button>
                                    <ul class="dropdown-menu shadow border-0 rounded-4">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-history me-2"></i> Audit
                                                History</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-exchange-alt me-2"></i>
                                                Transfer Location</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item text-danger" href="#"><i
                                                    class="fas fa-trash-alt me-2"></i> Retire Asset</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="asset-thumb me-3 bg-soft-rose text-indalo-rose rounded-3 d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                        <i class="fas fa-laptop"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">Dell Latitude 5420</div>
                                        <span class="badge bg-light text-muted small border">TAG: IND-IT-012</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-bold">Head Office</div>
                                <span class="text-muted small">Admin Desk 02</span>
                            </td>
                            <td>
                                <div class="small">05 Aug 2023</div>
                                <span class="text-muted" style="font-size: 0.7rem;">Depreciated: 33%</span>
                            </td>
                            <td><span class="badge bg-warning-soft text-warning rounded-pill px-3">Minor Wear</span>
                            </td>
                            <td><span class="text-indalo-purple fw-bold small">In Use</span></td>
                            <td class="pe-4 text-end">
                                <a href="<?= Url::to(['/assets/view', 'id' => 12]) ?>"
                                    class="btn btn-sm btn-light rounded-pill px-3">Details</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>