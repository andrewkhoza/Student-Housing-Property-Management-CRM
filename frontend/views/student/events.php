<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Tribe Events | ' . Yii::$app->params['siteName'];
?>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600&display=swap"
    rel="stylesheet">

<div class="events-page pb-5">
    <div class="row mb-5 align-items-center">
        <div class="col-md-8">
            <h2 class="display-5 fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">The Tribe
                Calendar</h2>
            <p class="text-muted">Connect, learn, and grow with your fellow residents. There is always something
                happening at Indalo.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                <button class="btn btn-indalo-purple px-4 active">Upcoming</button>
                <button class="btn btn-light px-4">Past Events</button>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden featured-event-card">
                <div class="row g-0">
                    <div class="col-lg-7 featured-img-container">
                        <div class="featured-overlay"></div>
                        <img src="<?= \Yii::$app->request->baseUrl ?>/images/events.png" alt="Indalo Logo"
                            class="img-fluid h-100 w-100 object-fit-cover" alt="Welcome Event">
                    </div>
                    <div class="col-lg-5 p-5 d-flex flex-column justify-content-center bg-white">
                        <span class="badge bg-soft-rose text-indalo-rose mb-3 rounded-pill px-3 py-2 w-fit">Featured
                            Event</span>
                        <h3 class="fw-bold text-indalo-purple mb-3" style="font-family: 'Playfair Display', serif;">2025
                            Tribe Welcome Braai</h3>
                        <p class="text-muted mb-4">Join us for the ultimate kick-off to the academic year. Meet your
                            neighbors, enjoy great food, and experience the Indalo Spirit.</p>

                        <div class="d-flex align-items-center mb-2 text-indalo-text">
                            <i class="fas fa-calendar-day me-3"></i>
                            <span>Friday, 31 January 2025</span>
                        </div>
                        <div class="d-flex align-items-center mb-4 text-indalo-text">
                            <i class="fas fa-map-marker-alt me-3"></i>
                            <span>Main Courtyard, Nelspruit Central</span>
                        </div>

                        <a href="#" class="btn btn-indalo rounded-pill py-3 fw-bold">I'm Interested</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <h4 class="fw-bold mb-4 text-indalo-purple" style="font-family: 'Playfair Display', serif;">Upcoming This Month</h4>

    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 event-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="date-badge text-center">
                            <span class="d-block h4 fw-bold mb-0 text-indalo-purple">12</span>
                            <span class="small text-muted text-uppercase">Feb</span>
                        </div>
                        <span class="badge bg-soft-purple text-indalo-purple rounded-pill">Workshop</span>
                    </div>
                    <h5 class="fw-bold mb-2">Effective Exam Prep</h5>
                    <p class="small text-muted">A session with senior engineering students on how to tackle mid-term
                        exams.</p>
                    <hr class="my-3 opacity-25">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted"><i class="far fa-clock me-1"></i> 18:00 - 20:00</span>
                        <a href="#" class="btn btn-sm btn-soft-purple rounded-pill px-3">Remind Me</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 event-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="date-badge text-center">
                            <span class="d-block h4 fw-bold mb-0 text-indalo-purple">14</span>
                            <span class="small text-muted text-uppercase">Feb</span>
                        </div>
                        <span class="badge bg-soft-rose text-indalo-rose rounded-pill">Social</span>
                    </div>
                    <h5 class="fw-bold mb-2">Valentine's Movie Night</h5>
                    <p class="small text-muted">Outdoor cinema in the garden. Popcorn and drinks will be provided for
                        the Tribe.</p>
                    <hr class="my-3 opacity-25">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted"><i class="far fa-clock me-1"></i> 19:30</span>
                        <a href="#" class="btn btn-sm btn-soft-rose rounded-pill px-3">RSVP</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 event-card border-start border-indalo-peach border-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="date-badge text-center">
                            <span class="d-block h4 fw-bold mb-0 text-indalo-peach">20</span>
                            <span class="small text-muted text-uppercase">Feb</span>
                        </div>
                        <span class="badge bg-soft-peach text-indalo-peach rounded-pill">Maintenance</span>
                    </div>
                    <h5 class="fw-bold mb-2">Scheduled WiFi Upgrade</h5>
                    <p class="small text-muted">Intermittent connectivity expected between 10 AM and 2 PM for speed
                        enhancements.</p>
                    <hr class="my-3 opacity-25">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted"><i class="fas fa-info-circle me-1"></i> Resident Notice</span>
                        <span class="text-indalo-peach fw-bold small">Confirmed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>