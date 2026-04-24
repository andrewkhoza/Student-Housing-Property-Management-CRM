<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Pending Student Enquiries | ' . Yii::$app->params['siteName'];
?>

<div class="pending-enquiries-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Pending Enquiries
            </h2>
            <p class="text-muted">Unanswered requests from residents at <span class="fw-bold">Nelspruit Central</span>.
            </p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex bg-white p-2 rounded-pill shadow-sm border">
                <span class="ms-3 me-2 small fw-bold my-auto text-muted">Filter By:</span>
                <select class="form-select border-0 bg-transparent fw-bold text-indalo-purple shadow-none"
                    style="width: auto;">
                    <option selected>All Pending</option>
                    <option>Finance Only</option>
                    <option>Lease Queries</option>
                    <option>General</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                <h6 class="text-muted small text-uppercase fw-bold mb-1">Awaiting Response</h6>
                <h2 class="fw-bold text-indalo-purple mb-0">12</h2>
                <small class="text-muted">Oldest: 18 hours ago</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center border-start border-indalo-rose border-4">
                <h6 class="text-muted small text-uppercase fw-bold mb-1">Finance Related</h6>
                <h2 class="fw-bold text-indalo-rose mb-0">7</h2>
                <small class="text-muted">High priority for NSFAS students</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                <h6 class="text-muted small text-uppercase fw-bold mb-1">Resolved Today</h6>
                <h2 class="fw-bold text-success mb-0">24</h2>
                <small class="text-muted">Avg. Response: 2.5 hours</small>
            </div>
        </div>
    </div>

    <div class="enquiry-list mt-5">
        <h5 class="fw-bold mb-4">Active Tickets</h5>

        <div class="row g-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 enquiry-card-hover">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-purple text-indalo-purple rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 45px; height: 45px; font-weight: bold;">NM</div>
                                    <div>
                                        <h6 class="fw-bold mb-0">Nomvula Mabaso</h6>
                                        <span class="small text-muted">Room 302-B</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="badge bg-soft-rose text-indalo-rose mb-2">Finance & NSFAS</div>
                                <h6 class="fw-bold mb-1">Inquiry regarding July NSFAS allowance</h6>
                                <p class="small text-muted mb-0 text-truncate">"I haven't received my allowance for July
                                    yet, can you check if the residence has confirmed my attendance?"</p>
                            </div>
                            <div class="col-md-2 text-md-center">
                                <span class="small text-muted d-block">Received</span>
                                <span class="small fw-bold text-dark">Today, 09:15 AM</span>
                            </div>
                            <div class="col-md-2 text-md-end">
                                <a href="<?= Url::to(['/enquiries/view', 'id' => 101]) ?>"
                                    class="btn btn-indalo rounded-pill px-4 btn-sm fw-bold shadow-sm">Respond</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 enquiry-card-hover">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-peach text-indalo-peach rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 45px; height: 45px; font-weight: bold;">JD</div>
                                    <div>
                                        <h6 class="fw-bold mb-0">John Dube</h6>
                                        <span class="small text-muted">Room 104</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="badge bg-soft-purple text-indalo-purple mb-2">Lease Documentation</div>
                                <h6 class="fw-bold mb-1">Request for Signed Lease PDF</h6>
                                <p class="small text-muted mb-0 text-truncate">"I need a copy of my signed lease for my
                                    bursary application office..."</p>
                            </div>
                            <div class="col-md-2 text-md-center">
                                <span class="small text-muted d-block">Received</span>
                                <span class="small fw-bold text-dark">Yesterday, 14:20 PM</span>
                            </div>
                            <div class="col-md-2 text-md-end">
                                <a href="<?= Url::to(['/enquiries/view', 'id' => 102]) ?>"
                                    class="btn btn-indalo rounded-pill px-4 btn-sm fw-bold shadow-sm">Respond</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.enquiry-card-hover {
    transition: all 0.3s ease;
    border-left: 0px solid var(--indalo-purple);
}

.enquiry-card-hover:hover {
    transform: translateX(10px);
    border-left: 5px solid var(--indalo-purple);
    box-shadow: 0 10px 20px rgba(157, 133, 168, 0.1) !important;
}
</style>