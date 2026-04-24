<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Resolved General Enquiries | ' . Yii::$app->params['siteName'];
?>

<div class="resolved-general-enquiries pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Resolved General
                Enquiries</h2>
            <p class="text-muted">History of closed lifestyle and support tickets for Nelspruit Central.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="p-3 bg-white rounded-4 shadow-sm d-inline-block border-end border-indalo-peach border-4">
                <span class="small text-muted d-block fw-bold text-uppercase">Tickets Closed (MTD)</span>
                <span class="h4 fw-bold text-indalo-purple mb-0">84</span>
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
                        placeholder="Search archives by student or keyword...">
                </div>
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control border-0 rounded-pill px-3 shadow-none"
                    title="Filter by resolution date">
            </div>
            <div class="col-md-2">
                <select class="form-select border-0 rounded-pill px-3 shadow-none">
                    <option>All Types</option>
                    <option>Visitor</option>
                    <option>Events</option>
                    <option>Rules</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-white border rounded-pill w-100 fw-bold">Search</button>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small text-uppercase">Resident</th>
                            <th class="py-3 text-muted small text-uppercase">Subject / Category</th>
                            <th class="py-3 text-muted small text-uppercase">Resolved On</th>
                            <th class="py-3 text-muted small text-uppercase">Handled By</th>
                            <th class="pe-4 py-3 text-end text-muted small text-uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold small text-dark">Nomvula Mabaso</div>
                                <span class="text-muted small">Room 302-B</span>
                            </td>
                            <td>
                                <div class="fw-bold small">Laundry Token Query</div>
                                <span class="badge bg-soft-purple text-indalo-purple rounded-pill"
                                    style="font-size: 0.65rem;">General Support</span>
                            </td>
                            <td>
                                <div class="small fw-bold">24 Dec 2025</div>
                                <span class="text-muted small">15:30 PM</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-xs bg-soft-purple text-indalo-purple rounded-circle me-2 text-center"
                                        style="width:28px; line-height:28px; font-size:10px;">SM</div>
                                    <span class="small fw-bold">Sipho M.</span>
                                </div>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="<?= Url::to(['/enquiries/view-resolved', 'id' => 301]) ?>"
                                    class="btn btn-sm btn-light rounded-pill px-3 border shadow-sm">View Log</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold small text-dark">John Dube</div>
                                <span class="text-muted small">Room 104</span>
                            </td>
                            <td>
                                <div class="fw-bold small">Weekend Parking Access</div>
                                <span class="badge bg-soft-peach text-indalo-peach rounded-pill"
                                    style="font-size: 0.65rem;">Visitor/Rules</span>
                            </td>
                            <td>
                                <div class="small fw-bold">22 Dec 2025</div>
                                <span class="text-muted small">09:15 AM</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-xs bg-soft-purple text-indalo-purple rounded-circle me-2 text-center"
                                        style="width:28px; line-height:28px; font-size:10px;">SM</div>
                                    <span class="small fw-bold">Sipho M.</span>
                                </div>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="<?= Url::to(['/enquiries/view-resolved', 'id' => 298]) ?>"
                                    class="btn btn-sm btn-light rounded-pill px-3 border shadow-sm">View Log</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>