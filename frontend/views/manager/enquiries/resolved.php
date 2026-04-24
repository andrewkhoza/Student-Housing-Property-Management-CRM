<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Resolved Student Enquiries | ' . Yii::$app->params['siteName'];
?>

<div class="resolved-enquiries-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Resolved Enquiries
            </h2>
            <p class="text-muted">Successfully closed tickets for the current academic period at <span
                    class="fw-bold">Nelspruit Central</span>.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-flex bg-white p-2 rounded-pill shadow-sm border">
                <i class="fas fa-search my-auto ms-2 me-2 text-muted"></i>
                <input type="text" class="form-control border-0 bg-transparent shadow-none"
                    placeholder="Search closed tickets..." style="width: auto;">
            </div>
        </div>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center bg-light">
                <h6 class="text-muted small text-uppercase fw-bold mb-1">Total Resolved</h6>
                <h2 class="fw-bold text-dark mb-0">342</h2>
                <small class="text-muted">Since January 2025</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                <h6 class="text-muted small text-uppercase fw-bold mb-1">Avg. Close Time</h6>
                <h2 class="fw-bold text-success mb-0">3.4 hrs</h2>
                <small class="text-muted">92% satisfaction rate</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                <h6 class="text-muted small text-uppercase fw-bold mb-1">Top Category</h6>
                <h2 class="fw-bold text-indalo-purple mb-0">Finance</h2>
                <small class="text-muted">45% of all enquiries</small>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 bg-white shadow-sm rounded-4 overflow-hidden">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3 text-muted small">Resident</th>
                    <th class="py-3 text-muted small">Subject</th>
                    <th class="py-3 text-muted small">Category</th>
                    <th class="py-3 text-muted small">Closed Date</th>
                    <th class="py-3 text-muted small">Resolved By</th>
                    <th class="pe-4 py-3 text-end text-muted small">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold small">Nomvula Mabaso</div>
                        <span class="text-muted small">Room 302-B</span>
                    </td>
                    <td>
                        <span class="small fw-medium">NSFAS Allowance Confirmation</span>
                    </td>
                    <td><span class="badge bg-soft-rose text-indalo-rose rounded-pill px-3">Finance</span></td>
                    <td>
                        <div class="small fw-bold">24 Dec 2025</div>
                        <span class="text-muted" style="font-size: 0.7rem;">14:30 PM</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-xs bg-soft-purple text-indalo-purple rounded-circle me-2 text-center"
                                style="width:28px; line-height:28px; font-size:10px;">SM</div>
                            <span class="small">Sipho M.</span>
                        </div>
                    </td>
                    <td class="pe-4 text-end">
                        <a href="<?= Url::to(['/enquiries/view', 'id' => 88]) ?>"
                            class="btn btn-sm btn-light rounded-pill px-3 border shadow-sm">View Transcript</a>
                    </td>
                </tr>

                <tr>
                    <td class="ps-4">
                        <div class="fw-bold small">John Dube</div>
                        <span class="text-muted small">Room 104</span>
                    </td>
                    <td>
                        <span class="small fw-medium">Statement for June 2025</span>
                    </td>
                    <td><span class="badge bg-soft-purple text-indalo-purple rounded-pill px-3">Statement</span></td>
                    <td>
                        <div class="small fw-bold">23 Dec 2025</div>
                        <span class="text-muted" style="font-size: 0.7rem;">11:15 AM</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-xs bg-soft-purple text-indalo-purple rounded-circle me-2 text-center"
                                style="width:28px; line-height:28px; font-size:10px;">SM</div>
                            <span class="small">Sipho M.</span>
                        </div>
                    </td>
                    <td class="pe-4 text-end">
                        <a href="<?= Url::to(['/enquiries/view', 'id' => 82]) ?>"
                            class="btn btn-sm btn-light rounded-pill px-3 border shadow-sm">View Transcript</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>