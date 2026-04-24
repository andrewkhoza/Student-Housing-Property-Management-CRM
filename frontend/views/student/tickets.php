<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Help Desk | ' . Yii::$app->params['siteName'];
?>

<div class="help-desk-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">My Tickets &
                Enquiries</h2>
            <p class="text-muted">Track your support requests and maintenance logs.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <a href="<?= Url::to(['/site/contact']) ?>" class="btn btn-indalo-purple rounded-pill px-4 shadow-sm">
                <i class="fas fa-plus me-2"></i> New Support Ticket
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <h6 class="text-muted small text-uppercase mb-1">Total Tickets</h6>
                <span class="h4 fw-bold text-indalo-purple mb-0">12</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <h6 class="text-muted small text-uppercase mb-1">Pending</h6>
                <span class="h4 fw-bold text-indalo-rose mb-0">2</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <h6 class="text-muted small text-uppercase mb-1">In Progress</h6>
                <span class="h4 fw-bold text-indalo-peach mb-0">1</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3">
                <h6 class="text-muted small text-uppercase mb-1">Resolved</h6>
                <span class="h4 fw-bold text-success mb-0">9</span>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small text-uppercase">Ticket ID</th>
                            <th class="py-3 text-muted small text-uppercase">Category</th>
                            <th class="py-3 text-muted small text-uppercase">Subject</th>
                            <th class="py-3 text-muted small text-uppercase">Status</th>
                            <th class="py-3 text-muted small text-uppercase">Last Updated</th>
                            <th class="pe-4 py-3 text-end text-muted small text-uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-4 fw-bold text-indalo-purple">#T-9821</td>
                            <td><span class="badge bg-soft-rose text-indalo-rose rounded-pill px-3">Maintenance</span>
                            </td>
                            <td class="fw-medium">Leaking bathroom tap - Room 302B</td>
                            <td><span class="badge bg-soft-purple text-indalo-purple rounded-pill px-3">Pending</span>
                            </td>
                            <td class="text-muted small">24 Dec 2025, 14:30</td>
                            <td class="pe-4 text-end">
                                <a href="<?= Url::to(['/enquiries/view', 'id' => 9821]) ?>"
                                    class="btn btn-sm btn-light rounded-pill px-3">View</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4 fw-bold text-indalo-purple">#T-9755</td>
                            <td><span class="badge bg-soft-peach text-indalo-peach rounded-pill px-3">Finance</span>
                            </td>
                            <td class="fw-medium">NSFAS Payout Reflection Query</td>
                            <td><span class="badge bg-soft-rose text-indalo-rose rounded-pill px-3">In Progress</span>
                            </td>
                            <td class="text-muted small">22 Dec 2025, 09:15</td>
                            <td class="pe-4 text-end">
                                <a href="<?= Url::to(['/enquiries/view', 'id' => 9755]) ?>"
                                    class="btn btn-sm btn-light rounded-pill px-3">View</a>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-4 fw-bold text-indalo-purple">#T-9610</td>
                            <td><span class="badge bg-light text-muted rounded-pill px-3">General</span></td>
                            <td class="fw-medium">Request for spare room key</td>
                            <td><span class="badge bg-success-soft text-success rounded-pill px-3">Resolved</span></td>
                            <td class="text-muted small">15 Dec 2025, 11:00</td>
                            <td class="pe-4 text-end">
                                <a href="<?= Url::to(['/enquiries/view', 'id' => 9610]) ?>"
                                    class="btn btn-sm btn-light rounded-pill px-3">View</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>