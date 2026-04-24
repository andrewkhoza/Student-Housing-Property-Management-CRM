<?php
/* @var $this yii\web\View */
/* @var $property app\models\Property */

$this->title = $property->name . ' | Indalo Living'; // Dynamic Title
?>

<div class="container mt-4 mb-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="text-muted text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-muted text-decoration-none">Properties</a></li>
            <li class="breadcrumb-item active text-indalo-purple" aria-current="page"><?= $property->name ?></li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h1 class="display-5 fw-bold text-indalo-purple mb-1"><?= $property->name ?></h1>
            <p class="text-muted mb-0"><i class="fas fa-map-marker-alt me-2 text-indalo-rose"></i>
                <?= $property->address ?>, <?= $property->city ?></p>
        </div>

    </div>

    <div class="row g-3 property-gallery mb-5">
        <div class="col-md-8">
            <div class="gallery-item main-img rounded-4 overflow-hidden position-relative h-100">
                <img src="<?= Yii::$app->request->baseUrl . '/uploads/property_cover_images/' . $property->id . '/' . $property->image ?>"
                    alt="Main View" class="img-fluid w-100 h-100 object-fit-cover">
                <div class="overlay-gradient"></div>
            </div>
        </div>
        <div class="col-md-4 d-none d-md-flex flex-column gap-3">
            <?php 
    if (!empty($images)) {
        // 1. Force the array to only give us a MAXIMUM of 2 images so the layout never breaks
        $displayImages = array_slice($images, 0, 2);
        $totalDisplayed = count($displayImages);
        
        foreach ($displayImages as $index => $image) { 
            // 2. Put the button on the LAST image we are drawing (whether it's image #2, or the only image)
            $isLastImage = ($index === $totalDisplayed - 1);
            $class = $isLastImage ? 'position-relative' : '';
            ?>

            <div class="gallery-item rounded-4 overflow-hidden h-50 <?= $class ?>">
                <img src="<?= Yii::$app->request->baseUrl . '/uploads/property_other_images/' . $property->id . '/' . $image->image ?>"
                    class="img-fluid w-100 h-100 object-fit-cover">

                <?php if ($isLastImage) { ?>
                <a href="#"
                    class="btn btn-light position-absolute bottom-0 end-0 m-3 rounded-pill btn-sm fw-bold shadow-sm">
                    <i class="fas fa-th me-1"></i> View All Photos
                </a>
                <?php } ?>
            </div>

            <?php 
        } // End foreach

        // 3. What if they only uploaded 1 real image? Fill the bottom gap with a clean placeholder!
        if ($totalDisplayed === 1) { 
        ?>
            <div class="gallery-item rounded-4 overflow-hidden h-50">
                <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                    class="img-fluid w-100 h-100 object-fit-cover" style="opacity: 0.5;">
            </div>
            <?php 
        }

    } else { 
        // 4. If there are NO images, show your default Unsplash placeholders
    ?>
            <div class="gallery-item rounded-4 overflow-hidden h-50">
                <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                    class="img-fluid w-100 h-100 object-fit-cover">
            </div>
            <div class="gallery-item rounded-4 overflow-hidden h-50 position-relative">
                <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                    class="img-fluid w-100 h-100 object-fit-cover">
                <a href="#"
                    class="btn btn-light position-absolute bottom-0 end-0 m-3 rounded-pill btn-sm fw-bold shadow-sm">
                    <i class="fas fa-th me-1"></i> View All Photos
                </a>
            </div>
            <?php } ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">

            <div class="d-flex flex-wrap gap-3 mb-5 p-4 bg-white rounded-4 shadow-sm border border-light">
                <div class="feature-item d-flex align-items-center">
                    <div class="icon-box bg-purple-light text-indalo-purple rounded-circle me-3">
                        <i class="fas fa-bed"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Bedrooms</small>
                        <span class="fw-bold">4 Rooms</span>
                    </div>
                </div>
                <div class="feature-item d-flex align-items-center">
                    <div class="icon-box bg-rose-light text-indalo-rose rounded-circle me-3">
                        <i class="fas fa-bath"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Bathrooms</small>
                        <span class="fw-bold">2 Shared</span>
                    </div>
                </div>
                <div class="feature-item d-flex align-items-center">
                    <div class="icon-box bg-peach-light text-indalo-peach rounded-circle me-3">
                        <i class="fas fa-wifi"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Internet</small>
                        <span class="fw-bold">Uncapped Fiber</span>
                    </div>
                </div>
                <div class="feature-item d-flex align-items-center">
                    <div class="icon-box bg-yellow-light text-warning rounded-circle me-3">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Backup</small>
                        <span class="fw-bold">Solar Power</span>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <h3 class="fw-bold text-indalo-purple mb-3">About this Residence</h3>
                <p class="text-muted lh-lg">
                    <?= $property->description ?>
                </p>
            </div>

            <div class="mb-5">
                <h3 class="fw-bold text-indalo-purple mb-4">What this place offers</h3>
                <div class="row g-3">
                    <?php 
                    $amenities = ['Furnished', 'Laundry Facility', 'Parking', 'Security'];
                    foreach($amenities as $item){ ?>
                    <div class="col-6 col-md-4">
                        <div class="d-flex align-items-center text-muted">
                            <i class="fas fa-check-circle text-indalo-rose me-2"></i> <?= $item ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>

            <div class="mb-5" id="rooms-section">
                <h3 class="fw-bold text-indalo-purple mb-4">Rooms & Shared Spaces</h3>

                <div class="card room-card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                                class="img-fluid h-100 w-100 object-fit-cover" alt="Single Room">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title fw-bold">Single Room</h5>
                                    <span class="badge bg-success bg-opacity-10 text-success">Single</span>
                                </div>
                                <p class="card-text text-muted small mb-3">Private bedroom for one student. Includes a
                                    bed, study desk, chair, and built-in wardrobe for maximum focus and privacy.</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="h5 text-indalo-purple mb-0 fw-bold">R 4,200 <span
                                            class="fs-6 text-muted fw-normal">/ month</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card room-card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="https://images.unsplash.com/photo-1505693416388-50398020c170?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                                class="img-fluid h-100 w-100 object-fit-cover" alt="Sharing Room">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title fw-bold">2-Sleeper Sharing Room</h5>
                                    <span class="badge bg-success bg-opacity-10 text-success">Sharing</span>
                                </div>
                                <p class="card-text text-muted small mb-3">Spacious shared room with two single beds,
                                    individual study desks, and ample shared storage space. Great for making friends and
                                    saving money.</p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="h5 text-indalo-purple mb-0 fw-bold">R 3,500 <span
                                            class="fs-6 text-muted fw-normal">/ month (per bed)</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card room-card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                                class="img-fluid h-100 w-100 object-fit-cover" alt="Living Area">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4 d-flex flex-column justify-content-center h-100">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title fw-bold">Communal Living Lounge</h5>
                                    <span class="badge bg-info bg-opacity-10 text-info">Shared Space</span>
                                </div>
                                <p class="card-text text-muted small mb-3">A comfortable lounge area featuring smart
                                    TVs, comfortable couches, and uncapped Wi-Fi. The perfect place to unwind and
                                    socialize after classes.</p>
                                <div class="d-flex justify-content-between align-items-center mt-3 border-top pt-3">
                                    <div class="text-muted fw-bold"><i
                                            class="fas fa-check-circle text-success me-1"></i> Included in Rent</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card room-card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                                class="img-fluid h-100 w-100 object-fit-cover" alt="Shared Kitchen">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body p-4 d-flex flex-column justify-content-center h-100">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title fw-bold">Fully Equipped Kitchen</h5>
                                    <span class="badge bg-info bg-opacity-10 text-info">Shared Space</span>
                                </div>
                                <p class="card-text text-muted small mb-3">Modern communal kitchen equipped with
                                    multiple stoves, microwaves, fridge/freezer space, and lockable grocery cupboards
                                    for each student.</p>
                                <div class="d-flex justify-content-between align-items-center mt-3 border-top pt-3">
                                    <div class="text-muted fw-bold"><i
                                            class="fas fa-check-circle text-success me-1"></i> Included in Rent</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px; z-index: 1;">

                <div class="card border-0 shadow-lg rounded-4 p-4 mb-4"
                    style="background: rgba(255,255,255,0.9); backdrop-filter: blur(10px);">
                    <div class="card-body p-0">
                        <h4 class="fw-bold text-indalo-purple mb-4">Interested?</h4>

                        <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3">
                            <img src="<?= \Yii::$app->request->baseurl ?>/images/user.png" class="rounded-circle me-3"
                                width="50" height="50" style="object-fit:cover;">
                            <div>
                                <h6 class="mb-0 fw-bold">Mandla N.</h6>
                                <small class="text-muted">Property Manager</small>
                            </div>
                            <a href="https://wa.me/27123456789"
                                class="ms-auto btn btn-success btn-sm rounded-circle shadow-sm" target="_blank">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                        <a class="btn btn-indalo w-100 py-3 rounded-pill fw-bold shadow-sm"
                            href="https://wa.me/27123456789">
                            Request Viewing

                        </a>

                        <div class="text-center mt-3">
                            <small class="text-muted"><i class="fas fa-shield-alt me-1"></i> No payment required to book
                                viewing</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>