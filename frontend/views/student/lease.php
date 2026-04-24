<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Digital Lease Agreement | ' . Yii::$app->params['siteName'];
?>

<div class="lease-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Lease Agreement</h2>
            <p class="text-muted">Review your residential contract and terms of occupation.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <span class="badge bg-success-soft text-success p-2 px-4 rounded-pill fs-6">
                <i class="fas fa-file-signature me-1"></i> Active & Signed
            </span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0 text-uppercase small text-indalo-rose">Contract Period</h6>
                </div>
                <div class="card-body p-4 pt-2">
                    <div class="mb-3">
                        <label class="small text-muted d-block">Commencement Date</label>
                        <span class="fw-bold h5">15 Jan 2025</span>
                    </div>
                    <div class="mb-0">
                        <label class="small text-muted d-block">Termination Date</label>
                        <span class="fw-bold h5">30 Nov 2025</span>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0 text-uppercase small text-indalo-rose">Financial Summary</h6>
                </div>
                <div class="card-body p-4 pt-2">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Monthly Rent</span>
                        <span class="fw-bold">R 4,250.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Security Deposit</span>
                        <span class="fw-bold">R 2,000.00</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2 mt-2">
                        <span class="fw-bold text-indalo-purple">Total Monthly</span>
                        <span class="fw-bold text-indalo-purple">R 4,250.00</span>
                    </div>
                </div>
            </div>

            <a href="<?= Url::to(['/lease/download-pdf']) ?>"
                class="btn btn-indalo-purple w-100 py-3 rounded-4 shadow-sm">
                <i class="fas fa-file-pdf me-2"></i> Download Full PDF
            </a>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Contract Terms Preview</h5>
                    <span class="small text-muted">Page 1 of 12</span>
                </div>
                <div class="card-body p-4">
                    <div class="terms-container p-4 bg-light rounded-3 border"
                        style="max-height: 500px; overflow-y: auto; font-size: 0.9rem; line-height: 1.8;">
                        <h6 class="fw-bold">1. PARTIES</h6>
                        <p>This agreement is entered into between <strong>Indalo Student Accommodation</strong> (the
                            "Lessor") and the Student (the "Lessee") as identified in the profile section of this
                            portal.</p>

                        <h6 class="fw-bold mt-4">2. THE PROPERTY</h6>
                        <p>The Lessor lets to the Lessee the specific room assignment as detailed in the "My Room
                            Details" section of the portal, situated at the designated Indalo Residence.</p>

                        <h6 class="fw-bold mt-4">3. RENTAL PAYMENTS</h6>
                        <p>Rental is payable monthly in advance on or before the 1st day of every month. In the case of
                            NSFAS-funded students, the Lessee remains responsible for ensuring the Lessor receives
                            payment timeously from the bursary provider.</p>

                        <h6 class="fw-bold mt-4">4. HOUSE RULES</h6>
                        <p>The Lessee agrees to abide by the Indalo Tribe House Rules, including but not limited to
                            noise regulations, visitor policies, and drug-free premises. Failure to comply may result in
                            immediate termination of this lease.</p>

                        <div class="alert bg-soft-peach border-0 mt-5">
                            <i class="fas fa-info-circle me-2 text-indalo-peach"></i>
                            This is a digital preview. Please download the full PDF to view all clauses, including
                            Annexure A (Inventory) and Annexure B (Conduct Rules).
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 pb-4 px-4 text-center">
                    <p class="small text-muted mb-0">Digitally Signed on <strong>12 Jan 2025 at 09:42 AM</strong> via IP
                        Address 197.xx.xx.xx</p>
                </div>
            </div>
        </div>
    </div>
</div>