<?php
use yii\helpers\Url;

$this->title = 'Amenities & WiFi | Indalo';
?>

<div class="site-amenities bg-white min-vh-100 pb-5">

    <div class="position-relative py-5 bg-light overflow-hidden">
        <div class="position-absolute top-0 end-0 rounded-circle bg-white opacity-50"
            style="width: 300px; height: 300px; transform: translate(30%, -30%);"></div>

        <div class="container position-relative z-10 text-center">
            <span class="text-uppercase fw-bold small text-muted" style="letter-spacing: 2px;">All-Inclusive
                Living</span>
            <h1 class="display-4 fw-bold mb-3"
                style="font-family: 'Playfair Display', serif; color: var(--indalo-purple);">
                Everything You Need.
            </h1>
            <p class="lead text-muted mx-auto" style="max-width: 600px;">
                One monthly rental fee covers all the essentials. No hidden costs, no surprise bills. Just focus on your
                studies.
            </p>
        </div>
    </div>

    <div class="container py-5">
        <div class="row g-4">

            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-light h-100 border hover-lift transition">
                    <div
                        class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle bg-white shadow-sm mb-3">
                        <i class="fas fa-wifi fa-2x" style="color: var(--indalo-purple);"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Uncapped Fibre</h4>
                    <p class="text-muted small">
                        Enterprise-grade WiFi accessible in every room and communal area. Perfect for streaming lectures
                        (and Netflix).
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-light h-100 border hover-lift transition">
                    <div
                        class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle bg-white shadow-sm mb-3">
                        <i class="fas fa-solar-panel fa-2x" style="color: var(--indalo-peach);"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Always On</h4>
                    <p class="text-muted small">
                        Don't let loadshedding stop your assignment. We have backup solar/inverter systems for lights
                        and WiFi.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-light h-100 border hover-lift transition">
                    <div
                        class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle bg-white shadow-sm mb-3">
                        <i class="fas fa-fingerprint fa-2x" style="color: var(--indalo-rose);"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Secure Access</h4>
                    <p class="text-muted small">
                        Biometric fingerprint access, 24/7 CCTV monitoring, and electric fencing. Your safety is our
                        priority.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-light h-100 border hover-lift transition">
                    <div
                        class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle bg-white shadow-sm mb-3">
                        <i class="fas fa-bus fa-2x text-secondary"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Transport Hub</h4>
                    <p class="text-muted small">
                        Located on main transport routes. Taxis and buses stop right outside the gate for easy campus
                        access.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-light h-100 border hover-lift transition">
                    <div
                        class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle bg-white shadow-sm mb-3">
                        <i class="fas fa-broom fa-2x text-secondary"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Housekeeping</h4>
                    <p class="text-muted small">
                        Our team cleans communal areas daily (kitchens, lounges, bathrooms). Room cleaning available on
                        request.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-light h-100 border hover-lift transition">
                    <div
                        class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle bg-white shadow-sm mb-3">
                        <i class="fas fa-tshirt fa-2x text-secondary"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Laundry Facility</h4>
                    <p class="text-muted small">
                        On-site washing machines and drying areas. You receive 4 free laundry tokens per month included
                        in rent.
                    </p>
                </div>
            </div>

        </div>
    </div>

    <section class="py-5" style="background-color: #fafafa;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=800&q=80"
                        class="img-fluid rounded-4 shadow-lg" alt="Furnished Room">
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h3 class="fw-bold mb-4" style="color: var(--indalo-purple);">Fully Furnished Rooms</h3>
                    <p class="text-muted mb-4">Just bring your clothes and bedding. We've handled the heavy lifting.</p>

                    <div class="row g-3">
                        <div class="col-6">
                            <ul class="list-unstyled">
                                <li class="mb-3 d-flex align-items-center">
                                    <i class="fas fa-check-circle me-3 text-success"></i> <span>Single Bed &
                                        Mattress</span>
                                </li>
                                <li class="mb-3 d-flex align-items-center">
                                    <i class="fas fa-check-circle me-3 text-success"></i> <span>Study Desk &
                                        Chair</span>
                                </li>
                                <li class="mb-3 d-flex align-items-center">
                                    <i class="fas fa-check-circle me-3 text-success"></i> <span>Lockable Wardrobe</span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <ul class="list-unstyled">
                                <li class="mb-3 d-flex align-items-center">
                                    <i class="fas fa-check-circle me-3 text-success"></i> <span>Blackout Curtains</span>
                                </li>
                                <li class="mb-3 d-flex align-items-center">
                                    <i class="fas fa-check-circle me-3 text-success"></i> <span>Book Shelf</span>
                                </li>
                                <li class="mb-3 d-flex align-items-center">
                                    <i class="fas fa-check-circle me-3 text-success"></i> <span>Desk Lamp</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-white border rounded-3">
                        <h6 class="fw-bold small text-uppercase text-muted mb-2">What you need to bring:</h6>
                        <p class="small mb-0 text-muted">
                            Bedding (Duvet, Pillows, Sheets), Towels, Toiletries, Cutlery & Crockery, Personal Laptop,
                            Pots & Pans.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5 text-center">
        <h3 class="fw-bold mb-3">Ready to move in?</h3>
        <p class="text-muted mb-4">Secure your spot in our fully equipped residences today.</p>
        <a href="<?= Url::to(['property/index']) ?>" class="btn btn-indalo rounded-pill px-5 py-3 fw-bold">
            View Available Rooms
        </a>
    </div>

</div>

<style>
.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05) !important;
}
</style>