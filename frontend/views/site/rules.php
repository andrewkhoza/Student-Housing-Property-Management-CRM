<?php
use yii\helpers\Url;

$this->title = 'House Rules | Indalo';
?>

<div class="site-rules bg-light min-vh-100 pb-5">

    <div class="bg-white border-bottom py-5">
        <div class="container text-center">
            <span
                class="badge bg-indalo-purple bg-opacity-10 text-indalo-purple mb-2 rounded-pill px-3 text-uppercase tracking-wider"
                style="color: var(--indalo-purple);">
                Community Guidelines
            </span>
            <h1 class="display-5 fw-bold mb-3"
                style="font-family: 'Playfair Display', serif; color: var(--indalo-purple);">
                Living in Harmony
            </h1>
            <p class="text-muted lead mx-auto" style="max-width: 600px;">
                To ensure a safe and conducive study environment for everyone, all residents agree to abide by the
                Indalo Code of Conduct.
            </p>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 bg-white hover-lift">
                    <div class="mb-3">
                        <i class="fas fa-volume-mute fa-3x text-warning"></i>
                    </div>
                    <h5 class="fw-bold">Quiet Hours</h5>
                    <p class="text-muted small">
                        Strict silence is observed from <strong>22:00 to 06:00</strong> daily. During exam periods, we
                        operate a 24-hour quiet zone.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 bg-white hover-lift">
                    <div class="mb-3">
                        <i class="fas fa-user-clock fa-3x" style="color: var(--indalo-rose);"></i>
                    </div>
                    <h5 class="fw-bold">Visitors Policy</h5>
                    <p class="text-muted small">
                        Visitors must sign in at security. Visiting hours end strictly at <strong>20:00</strong>. No
                        overnight guests allowed without prior admin approval.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 bg-white hover-lift">
                    <div class="mb-3">
                        <i class="fas fa-ban fa-3x text-danger"></i>
                    </div>
                    <h5 class="fw-bold">Zero Tolerance</h5>
                    <p class="text-muted small">
                        No illegal substances, weapons, or hate speech. Violation results in immediate lease
                        termination.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5 mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h4 class="fw-bold mb-4 text-center">Detailed Guidelines</h4>

                <div class="accordion shadow-sm rounded-4 overflow-hidden" id="rulesAccordion">

                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button fw-bold py-3 bg-white text-dark" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                <i class="fas fa-broom me-3" style="color: var(--indalo-purple);"></i> Cleanliness &
                                Hygiene
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#rulesAccordion">
                            <div class="accordion-body text-muted small bg-white">
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2"><i class="fas fa-check me-2 text-success"></i> Dishes must be
                                        washed immediately after use.</li>
                                    <li class="mb-2"><i class="fas fa-check me-2 text-success"></i> Do not leave
                                        personal items in common areas (lounge/bathrooms).</li>
                                    <li><i class="fas fa-check me-2 text-success"></i> Rooms are inspected monthly.
                                        Please keep your private space tidy.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed fw-bold py-3 bg-white text-dark" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                <i class="fas fa-shield-alt me-3" style="color: var(--indalo-purple);"></i> Safety &
                                Security
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#rulesAccordion">
                            <div class="accordion-body text-muted small bg-white">
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2"><i class="fas fa-lock me-2 text-warning"></i> Never prop open the
                                        main gate or front door.</li>
                                    <li class="mb-2"><i class="fas fa-key me-2 text-warning"></i> Lost keys must be
                                        reported immediately (Replacement fee: R150).</li>
                                    <li><i class="fas fa-user-shield me-2 text-warning"></i> Do not allow tailgating
                                        (strangers following you in).</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed fw-bold py-3 bg-white text-dark" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                <i class="fas fa-wine-bottle me-3" style="color: var(--indalo-purple);"></i> Alcohol &
                                Smoking
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#rulesAccordion">
                            <div class="accordion-body text-muted small bg-white">
                                <p>We aim to maintain an academic atmosphere.</p>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2"><strong>Smoking:</strong> Strictly prohibited inside the building
                                        (rooms, corridors, toilets). Use designated outdoor zones only.</li>
                                    <li><strong>Alcohol:</strong> Excessive consumption resulting in noise or
                                        disturbance is not allowed. No parties on the premises.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed fw-bold py-3 bg-white text-dark" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                <i class="fas fa-tools me-3" style="color: var(--indalo-purple);"></i> Furniture &
                                Maintenance
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#rulesAccordion">
                            <div class="accordion-body text-muted small bg-white">
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">Do not stick posters or items on walls that may peel paint.</li>
                                    <li class="mb-2">Furniture must not be moved from common areas to private rooms.
                                    </li>
                                    <li>Report any breakages immediately via the <a
                                            href="<?= Url::to(['maintenance/create']) ?>">Maintenance Portal</a>.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="container text-center py-4">
        <div class="bg-white p-5 rounded-4 border border-light shadow-sm d-inline-block" style="max-width: 600px;">
            <i class="fas fa-file-pdf fa-3x text-danger mb-3"></i>
            <h4 class="fw-bold">Download Full Agreement</h4>
            <p class="text-muted small mb-4">
                This is a summary. Please read the full lease agreement and code of conduct document for fine print
                details.
            </p>
            <a href="#" class="btn btn-outline-dark rounded-pill px-5 fw-bold">
                <i class="fas fa-download me-2"></i> Download PDF (2MB)
            </a>
        </div>
    </div>

</div>

<style>
/* Accordion Styling Override for cleaner look */
.accordion-button:not(.collapsed) {
    background-color: rgba(157, 133, 168, 0.05);
    /* Light Indalo Purple */
    color: var(--indalo-purple);
    box-shadow: none;
}

.accordion-button:focus {
    box-shadow: none;
    border-color: rgba(0, 0, 0, 0.1);
}

.hover-lift {
    transition: transform 0.2s;
}

.hover-lift:hover {
    transform: translateY(-5px);
}
</style>