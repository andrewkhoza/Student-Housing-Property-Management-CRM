<?php
use yii\helpers\Url;
use yii\helpers\StringHelper; 


$this->title = 'Indalo Student Residence | Home';
?>

<div class="site-index">

    <section class="hero-section position-relative pt-5 pb-5 bg-white">
        <div class="container">
            <div class="row align-items-center gy-5">

                <div class="col-lg-6 order-2 order-lg-1">
                    <div class="pe-lg-5">
                        <span class="text-uppercase fw-bold tracking-wider"
                            style="color: var(--indalo-rose); letter-spacing: 2px; font-size: 0.85rem;">
                            Welcome
                        </span>

                        <h1 class="display-3 fw-bold mb-4 mt-2"
                            style="font-family: 'Playfair Display', serif; line-height: 1.1;">
                            Home away from <br>
                            <span
                                style="background: linear-gradient(90deg, var(--indalo-peach), var(--indalo-rose)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                Home.
                            </span>
                        </h1>

                        <p class="lead text-muted mb-5" style="font-weight: 300;">
                            Experience the Indalo spirit. Safe, vibrant, and affordable student living across **Mbombela
                            & Kanyamazane**.
                        </p>

                        <div class="mt-4 text-small text-muted d-flex gap-3">
                            <span><i class="fas fa-check-circle me-1" style="color: var(--indalo-purple)"></i> NSFAS
                                Accredited</span>
                            <span><i class="fas fa-check-circle me-1" style="color: var(--indalo-purple)"></i> No
                                Booking Fee</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 order-1 order-lg-2">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
                            alt="Indalo Community" class="img-fluid rounded-4 shadow-lg w-100"
                            style="object-fit: cover; height: 500px;">

                        <div class="position-absolute bg-white p-4 rounded-3 shadow-lg"
                            style="bottom: 30px; left: -20px; border-left: 5px solid var(--indalo-peach);">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    <h2 class="mb-0 fw-bold" style="color: var(--indalo-purple)">3</h2>
                                </div>
                                <div style="line-height: 1.2;">
                                    <small class="text-muted text-uppercase fw-bold"
                                        style="font-size: 0.7rem;">Prime</small><br>
                                    <span class="fw-bold text-dark">Locations</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-features py-5 border-top border-bottom bg-light">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-6 col-md-3">
                    <i class="fas fa-wifi fa-2x mb-3" style="color: var(--indalo-purple)"></i>
                    <h6 class="fw-bold">Uncapped Fibre</h6>
                    <p class="text-muted small mb-0">Stay connected 24/7</p>
                </div>
                <div class="col-6 col-md-3">
                    <i class="fas fa-bolt fa-2x mb-3" style="color: var(--indalo-peach)"></i>
                    <h6 class="fw-bold">Backup Power</h6>
                    <p class="text-muted small mb-0">No loadshedding blues</p>
                </div>
                <div class="col-6 col-md-3">
                    <i class="fas fa-fingerprint fa-2x mb-3" style="color: var(--indalo-rose)"></i>
                    <h6 class="fw-bold">Biometric Security</h6>
                    <p class="text-muted small mb-0">Safe & secure access</p>
                </div>
                <div class="col-6 col-md-3">
                    <i class="fas fa-bus fa-2x mb-3" style="color: #666"></i>
                    <h6 class="fw-bold">Transport Routes</h6>
                    <p class="text-muted small mb-0">On all major bus lines</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-residences py-5 bg-pattern-africa">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <div>
                    <span class="text-uppercase fw-bold" style="color: var(--indalo-rose); font-size: 0.85rem;">Our
                        Spaces</span>
                    <h2 class="fw-bold mb-0">Choose Your Location</h2>
                </div>
                <a href="<?= Url::to(['site/houses']) ?>"
                    class="btn btn-outline-dark rounded-pill px-4 d-none d-md-block">View All</a>
            </div>

            <div class="row g-4">
                <?php if($properties){
                    foreach($properties as $house){    
                ?>
                <div class="col-md-4">
                    <a href="<?= Url::to(['site/property-view', 'slug' => $house->slug]) ?>"
                        style="text-decoration:none;">
                        <div class=" card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden bg-white">
                            <div class="position-relative">
                                <img src="<?= Yii::$app->request->baseUrl . '/uploads/property_cover_images/' . $house->id . '/' . $house->image ?>"
                                    class="card-img-top" style="height: 240px; object-fit: cover;">
                                <!-- <span
                                class="badge bg-white text-dark position-absolute top-0 start-0 m-3 py-2 px-3 fw-bold shadow-sm">
                                <i class="fas fa-star text-warning me-1"></i> Premium
                            </span> -->
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <small class="text-muted fw-bold text-uppercase"><i
                                            class="fas fa-map-marker-alt me-1 text-danger"></i>
                                        <?= $house->city ?></small>
                                    <div class="fw-bold" style="color: var(--indalo-purple)">R 3,500 <small
                                            class="fw-normal text-muted">/pm</small></div>
                                </div>
                                <h5 class="card-title fw-bold mb-3"><?= $house->name ?></h5>
                                <p class="card-text text-muted small">
                                    <?= StringHelper::truncate($house->description, 100, '...'); ?></p>
                                <a href="<?= Url::to(['property/view', 'id' => 1]) ?>"
                                    class="btn btn-light w-100 fw-bold text-dark border">View Rooms</a>
                            </div>
                        </div>
                    </a>
                </div>
                <?php }} ?>

            </div>

            <div class="text-center mt-4 d-md-none">
                <a href="<?= Url::to(['property/index']) ?>" class="btn btn-outline-dark rounded-pill px-5">View All
                    Residences</a>
            </div>
        </div>
    </section>

    <section class="section-life py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="pe-lg-5">
                        <span class="text-uppercase fw-bold"
                            style="color: var(--indalo-purple); font-size: 0.85rem;">The
                            Indalo Tribe</span>
                        <h2 class="display-5 fw-bold mb-4">More Than Just a Room.</h2>
                        <p class="text-muted mb-4">
                            We believe in a balanced lifestyle. Your rent includes access to our exclusive Student Life
                            Programme designed to help you succeed.
                        </p>

                        <div class="d-flex gap-4 mb-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle p-3 me-3" style="background: rgba(157, 133, 168, 0.1);">
                                    <i class="fas fa-graduation-cap fa-lg" style="color: var(--indalo-purple)"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">Academic Support</h6>
                                    <small class="text-muted">Study hubs & quiet zones</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle p-3 me-3" style="background: rgba(253, 191, 134, 0.1);">
                                    <i class="fas fa-users fa-lg" style="color: var(--indalo-peach)"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">Social Events</h6>
                                    <small class="text-muted">Monthly braais & networking</small>
                                </div>
                            </div>
                        </div>

                        <a href="<?= Url::to(['site/about-us']) ?>" class="btn btn-indalo">
                            Explore Student Life
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=400&q=80"
                                class="img-fluid rounded-4 shadow-sm w-100 mb-3" alt="Study Group">
                            <div class="p-4 rounded-4 text-white text-center d-flex flex-column justify-content-center"
                                style="background: var(--indalo-purple); height: 160px;">
                                <h3 class="fw-bold mb-0">24/7</h3>
                                <span>Support Team</span>
                            </div>
                        </div>
                        <div class="col-6 mt-5">
                            <img src="https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=400&q=80"
                                class="img-fluid rounded-4 shadow-sm w-100" alt="Community">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-steps py-5 text-center bg-light">
        <div class="container py-4">
            <h5 class="fw-bold text-muted text-uppercase mb-5" style="letter-spacing: 2px;">Application Process</h5>
            <div class="row justify-content-center position-relative">

                <div class="position-absolute top-50 start-0 w-100 border-top d-none d-lg-block"
                    style="z-index: 0; border-color: #e2e8f0; border-width: 2px; transform: translateY(-15px);"></div>

                <div class="col-lg-3 position-relative z-10 mb-4 mb-lg-0">
                    <div class="bg-light p-3 d-inline-block">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 fw-bold shadow-sm"
                            style="width: 60px; height: 60px; background-color: var(--indalo-purple); color: white; font-size: 1.2rem;">
                            1
                        </div>
                        <h6 class="fw-bold">Select Room</h6>
                        <p class="small text-muted">Browse Sonheuwel or Ext 4.</p>
                    </div>
                </div>

                <div class="col-lg-3 position-relative z-10 mb-4 mb-lg-0">
                    <div class="bg-light p-3 d-inline-block">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 fw-bold shadow-sm"
                            style="width: 60px; height: 60px; background-color: var(--indalo-rose); color: white; font-size: 1.2rem;">
                            2
                        </div>
                        <h6 class="fw-bold">Apply Online</h6>
                        <p class="small text-muted">Submit details & documents.</p>
                    </div>
                </div>

                <div class="col-lg-3 position-relative z-10 mb-4 mb-lg-0">
                    <div class="bg-light p-3 d-inline-block">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 fw-bold shadow-sm"
                            style="width: 60px; height: 60px; background-color: var(--indalo-peach); color: white; font-size: 1.2rem;">
                            3
                        </div>
                        <h6 class="fw-bold">Get Approval</h6>
                        <p class="small text-muted">Receive your provisional lease.</p>
                    </div>
                </div>

                <div class="col-lg-3 position-relative z-10">
                    <div class="bg-light p-3 d-inline-block">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 fw-bold shadow-sm"
                            style="width: 60px; height: 60px; background-color: #333; color: white; font-size: 1.2rem;">
                            4
                        </div>
                        <h6 class="fw-bold">Move In</h6>
                        <p class="small text-muted">Collect keys & welcome pack.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-location py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="text-uppercase fw-bold"
                    style="color: var(--indalo-rose); font-size: 0.85rem;">Convenience</span>
                <h2 class="fw-bold">Strategically Located</h2>
                <p class="text-muted">All our residences are chosen for easy access to transport and campus.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white p-5 rounded-4 shadow-sm border border-light">
                        <div class="row text-center g-4">
                            <div class="col-md-3 border-end">
                                <i class="fas fa-university fa-2x mb-3" style="color: var(--indalo-purple)"></i>
                                <h5 class="fw-bold">15 min max</h5>
                                <p class="text-muted small mb-0">Commute to Campus</p>
                            </div>
                            <div class="col-md-3 border-end">
                                <i class="fas fa-bus fa-2x mb-3" style="color: var(--indalo-peach)"></i>
                                <h5 class="fw-bold">Walking Dist</h5>
                                <p class="text-muted small mb-0">To Bus/Taxi Ranks</p>
                            </div>
                            <div class="col-md-3 border-end">
                                <i class="fas fa-shopping-basket fa-2x mb-3" style="color: var(--indalo-rose)"></i>
                                <h5 class="fw-bold">Close by</h5>
                                <p class="text-muted small mb-0">To Shopping Plazas</p>
                            </div>
                            <div class="col-md-3">
                                <i class="fas fa-shield-alt fa-2x mb-3" style="color: #666"></i>
                                <h5 class="fw-bold">Secure</h5>
                                <p class="text-muted small mb-0">Safe Neighborhoods</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section py-5 position-relative overflow-hidden mt-5">
        <div class="position-absolute top-0 start-0 w-100 h-100"
            style="background: linear-gradient(135deg, var(--indalo-purple) 0%, var(--indalo-text) 100%); z-index: -1;">
        </div>

        <div class="container py-4 text-center text-white">
            <h2 class="text-white mb-4" style="font-family: 'Playfair Display', serif;">We Welcome You At Indalo Student
                Accomodation.</h2>
            <p class="lead mb-5 opacity-75">Applications for the 2025 academic year are open. Secure your spot today.
            </p>
            <a href="<?= Url::to(['site/signup']) ?>" class="btn btn-light rounded-pill px-5 py-3 fw-bold shadow-lg"
                style="color: var(--indalo-purple)">
                Apply for Residence
            </a>
        </div>
    </section>

</div>