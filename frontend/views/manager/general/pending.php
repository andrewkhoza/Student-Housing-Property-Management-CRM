<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Pending General Enquiries | ' . Yii::$app->params['siteName'];
?>

<div class="pending-general-enquiries pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">General Tribe
                Enquiries</h2>
            <p class="text-muted">Lifestyle, visitor, and general residence support tickets.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="badge bg-soft-peach text-indalo-peach p-2 px-3 rounded-pill border border-indalo-peach">
                <i class="fas fa-clock me-1"></i> 5 Unread Requests
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light p-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-0 ps-3 rounded-pill-start"><i
                            class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-0 rounded-pill-end"
                        placeholder="Search by student or keyword...">
                </div>
            </div>
            <div class="col-md-4">
                <div class="btn-group w-100 rounded-pill overflow-hidden shadow-sm">
                    <button class="btn btn-white border-end active small fw-bold">All General</button>
                    <button class="btn btn-white border-end small fw-bold">Visitor Queries</button>
                    <button class="btn btn-white small fw-bold">Events</button>
                </div>
            </div>
            <div class="col-md-3">
                <button class="btn btn-indalo-purple w-100 rounded-pill fw-bold">
                    <i class="fas fa-filter me-2"></i> Filter
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                <div class="card-body p-4">
                    <div class="row align-items-start">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar-md bg-soft-peach text-indalo-peach rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 50px; height: 500px; max-height: 50px; font-weight: bold;">TK</div>
                                <div>
                                    <h6 class="fw-bold mb-0">Thandi Khoza</h6>
                                    <span class="small text-muted">Room 205-A</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="d-flex gap-2 mb-2">
                                <span class="badge bg-soft-peach text-indalo-peach rounded-pill">Visitor Request</span>
                                <span class="small text-muted my-auto"><i class="far fa-clock me-1"></i> Received 2
                                    hours ago</span>
                            </div>
                            <h6 class="fw-bold text-dark">Overnight visitor over the weekend?</h6>
                            <p class="small text-muted mb-0">"Hi Tribe Team, I would like to know the procedure for
                                having my sister stay over for Saturday night. Does she need to bring her ID?"</p>
                        </div>
                        <div class="col-md-2 text-md-end">
                            <a href="<?= Url::to(['/enquiries/respond', 'id' => 201]) ?>"
                                class="btn btn-indalo-purple rounded-pill px-4 shadow-sm">Respond</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4">
                    <div class="row align-items-start">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="avatar-md bg-soft-purple text-indalo-purple rounded-circle d-flex align-items-center justify-content-center me-3"
                                    style="width: 50px; height: 50px; font-weight: bold;">BM</div>
                                <div>
                                    <h6 class="fw-bold mb-0">Bongani Masina</h6>
                                    <span class="small text-muted">Room 401</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="d-flex gap-2 mb-2">
                                <span class="badge bg-soft-purple text-indalo-purple rounded-pill">Tribe Events</span>
                                <span class="small text-muted my-auto"><i class="far fa-clock me-1"></i> Received
                                    Yesterday</span>
                            </div>
                            <h6 class="fw-bold text-dark">Welcome Braai Catering</h6>
                            <p class="small text-muted mb-0">"Quick question: will there be vegetarian options available
                                at the Welcome Braai this Friday?"</p>
                        </div>
                        <div class="col-md-2 text-md-end">
                            <a href="<?= Url::to(['/enquiries/respond', 'id' => 202]) ?>"
                                class="btn btn-indalo-purple rounded-pill px-4 shadow-sm">Respond</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>