<?php
use yii\helpers\Url;
use yii\helpers\Html;

$this->title = 'Our Residences | Indalo';
?>

<div class="property-index bg-light min-vh-100 pb-5">

    <div class="bg-white border-bottom py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="text-uppercase fw-bold text-muted small"
                        style="letter-spacing: 2px;">Accommodation</span>
                    <h1 class="display-5 fw-bold mb-0"
                        style="font-family: 'Playfair Display', serif; color: var(--indalo-purple);">
                        Find Your Perfect Space
                    </h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <p class="text-muted mb-0">Showing <strong>3</strong> available residences</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="row g-4">

            <div class="col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px; z-index: 10;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Filters</h5>
                        <a href="#" class="text-muted small text-decoration-none">Reset</a>
                    </div>

                    <form action="" method="get">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Location</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="loc1">
                                <label class="form-check-label" for="loc1">Sonheuwel (Main)</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="loc2">
                                <label class="form-check-label" for="loc2">Kanyamazane Ext 4</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="loc3">
                                <label class="form-check-label" for="loc3">Nelspruit Central</label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Room Type</label>
                            <select class="form-select border-light bg-light">
                                <option>Any Type</option>
                                <option>Single Room</option>
                                <option>Sharing Unit</option>
                                <option>En-suite (Private)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-muted">Max Price</label>
                            <input type="range" class="form-range" min="2000" max="5000" step="100">
                            <div class="d-flex justify-content-between text-muted small">
                                <span>R2,000</span>
                                <span>R5,000+</span>
                            </div>
                        </div>

                        <button class="btn btn-indalo w-100 rounded-pill fw-bold">Update Results</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="row g-4">

                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden">
                            <div class="position-relative">
                                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=600&q=80"
                                    class="card-img-top" style="height: 250px; object-fit: cover;">

                                <span class="badge bg-success position-absolute top-0 end-0 m-3 px-3 py-2 shadow-sm">
                                    Available Now
                                </span>
                                <div class="position-absolute bottom-0 start-0 bg-white px-3 py-2 rounded-top-end fw-bold shadow-sm"
                                    style="color: var(--indalo-purple);">
                                    R 3,500 <small class="text-muted fw-normal">/ month</small>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                <div class="mb-2">
                                    <h5 class="fw-bold mb-1">The Langa House</h5>
                                    <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-warning"></i>
                                        Sonheuwel Township</small>
                                </div>

                                <p class="text-muted small mb-4 line-clamp-2">
                                    Our flagship residence featuring spacious communal gardens, outdoor study pods, and
                                    a vibrant student community atmosphere.
                                </p>

                                <div class="row g-2 mb-4">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-bed me-2 text-secondary" style="width: 20px;"></i> Single
                                            Room
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-wifi me-2 text-secondary" style="width: 20px;"></i>
                                            Uncapped Fibre
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-bolt me-2 text-secondary" style="width: 20px;"></i> Solar
                                            Backup
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-user-shield me-2 text-secondary" style="width: 20px;"></i>
                                            Biometric
                                        </div>
                                    </div>
                                </div>

                                <hr class="border-light">

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="<?= Url::to(['property/view', 'id' => 1]) ?>"
                                        class="btn btn-outline-dark rounded-pill px-4 btn-sm fw-bold">View Details</a>
                                    <span class="text-muted small">
                                        <i class="fas fa-star text-warning"></i> 4.8 (12 Reviews)
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden">
                            <div class="position-relative">
                                <img src="https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=600&q=80"
                                    class="card-img-top" style="height: 250px; object-fit: cover;">

                                <span
                                    class="badge bg-warning text-dark position-absolute top-0 end-0 m-3 px-3 py-2 shadow-sm">
                                    Few Rooms Left
                                </span>
                                <div class="position-absolute bottom-0 start-0 bg-white px-3 py-2 rounded-top-end fw-bold shadow-sm"
                                    style="color: var(--indalo-purple);">
                                    R 2,800 <small class="text-muted fw-normal">/ month</small>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                <div class="mb-2">
                                    <h5 class="fw-bold mb-1">Ubuntu Lofts</h5>
                                    <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-warning"></i>
                                        Kanyamazane Ext 4</small>
                                </div>

                                <p class="text-muted small mb-4 line-clamp-2">
                                    Budget-friendly sharing units designed for first-year students. Close to the library
                                    and transport hubs.
                                </p>

                                <div class="row g-2 mb-4">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-user-friends me-2 text-secondary" style="width: 20px;"></i>
                                            Sharing (2)
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-bus me-2 text-secondary" style="width: 20px;"></i> Near Bus
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-tint me-2 text-secondary" style="width: 20px;"></i> Water
                                            Tank
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-tshirt me-2 text-secondary" style="width: 20px;"></i>
                                            Laundry
                                        </div>
                                    </div>
                                </div>

                                <hr class="border-light">

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="<?= Url::to(['property/view', 'id' => 2]) ?>"
                                        class="btn btn-outline-dark rounded-pill px-4 btn-sm fw-bold">View Details</a>
                                    <span class="text-muted small">
                                        <i class="fas fa-star text-warning"></i> 4.5 (8 Reviews)
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden">
                            <div class="position-relative">
                                <img src="https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=600&q=80"
                                    class="card-img-top" style="height: 250px; object-fit: cover;">

                                <span class="badge bg-secondary position-absolute top-0 end-0 m-3 px-3 py-2 shadow-sm">
                                    Waiting List
                                </span>
                                <div class="position-absolute bottom-0 start-0 bg-white px-3 py-2 rounded-top-end fw-bold shadow-sm"
                                    style="color: var(--indalo-purple);">
                                    R 4,200 <small class="text-muted fw-normal">/ month</small>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                <div class="mb-2">
                                    <h5 class="fw-bold mb-1">The Imbizo Hub</h5>
                                    <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-warning"></i>
                                        Nelspruit Central</small>
                                </div>

                                <p class="text-muted small mb-4 line-clamp-2">
                                    Premium city living. Modern bachelor flats with en-suite bathrooms and
                                    air-conditioning. Ideal for senior students.
                                </p>

                                <div class="row g-2 mb-4">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-bath me-2 text-secondary" style="width: 20px;"></i>
                                            En-suite
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-snowflake me-2 text-secondary" style="width: 20px;"></i>
                                            Air Con
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-tv me-2 text-secondary" style="width: 20px;"></i> DSTV
                                            Ready
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center small text-muted">
                                            <i class="fas fa-shopping-basket me-2 text-secondary"
                                                style="width: 20px;"></i> Near Mall
                                        </div>
                                    </div>
                                </div>

                                <hr class="border-light">

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <a href="<?= Url::to(['property/view', 'id' => 3]) ?>"
                                        class="btn btn-outline-dark rounded-pill px-4 btn-sm fw-bold">View Details</a>
                                    <span class="text-muted small">
                                        <i class="fas fa-star text-warning"></i> 4.9 (24 Reviews)
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="mt-5 d-flex justify-content-center">
                    <nav aria-label="Page navigation">
                        <ul class="pagination">
                            <li class="page-item disabled"><a class="page-link rounded-start-pill" href="#">Previous</a>
                            </li>
                            <li class="page-item active"><a class="page-link bg-dark border-dark" href="#">1</a></li>
                            <li class="page-item"><a class="page-link text-dark" href="#">2</a></li>
                            <li class="page-item"><a class="page-link text-dark" href="#">3</a></li>
                            <li class="page-item"><a class="page-link text-dark rounded-end-pill" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
/* Add this to site.css if you want the text to truncate nicely */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Ensure sticky column works */
.sticky-top {
    z-index: 1020;
}
</style>