<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Portfolio Analytics | ' . Yii::$app->params['siteName'];
?>

<div class="analytics-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Analytics & Insights
            </h2>
            <p class="text-muted">Consolidated performance metrics for the 2025/26 Academic Year.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="d-inline-flex bg-white p-2 rounded-pill shadow-sm border">
                <i class="fas fa-calendar-alt my-auto ms-2 me-2 text-indalo-rose"></i>
                <select class="form-select border-0 bg-transparent fw-bold text-indalo-purple shadow-none"
                    style="width: auto;">
                    <option>Last 6 Months</option>
                    <option selected>Current Year (2025)</option>
                    <option>Previous Year (2024)</option>
                </select>
            </div>
            <button class="btn btn-indalo rounded-pill px-4 ms-2 shadow-sm">
                <i class="fas fa-file-pdf me-2"></i> Download Full Audit
            </button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Revenue Trend (Private vs NSFAS)</h5>
                    <div class="small text-muted">Figures in ZAR (Millions)</div>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container"
                        style="position: relative; height:300px; width:100%; background: #f8f9fa; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <div class="text-center text-muted">
                            <i class="fas fa-chart-line fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0 small">Revenue Trend Chart Implementation Area</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 text-center">
                    <h5 class="fw-bold mb-0">Funding Distribution</h5>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="chart-container mb-4"
                        style="height:200px; background: #f8f9fa; border-radius: 50%; width: 200px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-chart-pie fa-2x opacity-25"></i>
                    </div>
                    <div class="row text-start mt-3">
                        <div class="col-6 mb-2">
                            <span class="dot bg-indalo-purple"></span> <small class="fw-bold">NSFAS (62%)</small>
                        </div>
                        <div class="col-6 mb-2">
                            <span class="dot bg-indalo-rose"></span> <small class="fw-bold">Private (28%)</small>
                        </div>
                        <div class="col-6">
                            <span class="dot bg-indalo-peach"></span> <small class="fw-bold">Bursary (10%)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Maintenance Efficiency by Site</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold small">Nelspruit Central</span>
                            <span class="text-success small fw-bold">1.4 Days Avg.</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 5px;">
                            <div class="progress-bar bg-indalo-purple" style="width: 90%;"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold small">Kanyamazane Block A</span>
                            <span class="text-warning small fw-bold">3.2 Days Avg.</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 5px;">
                            <div class="progress-bar bg-indalo-rose" style="width: 65%;"></div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold small">Kanyamazane Block B</span>
                            <span class="text-danger small fw-bold">4.8 Days Avg.</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 5px;">
                            <div class="progress-bar bg-indalo-peach" style="width: 45%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between">
                    <h5 class="fw-bold mb-0">Occupancy Forecast</h5>
                    <span class="badge bg-soft-purple text-indalo-purple">Next Term</span>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="flex-shrink-0 h1 fw-bold text-indalo-purple mb-0 me-3">92%</div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">Renewal Rate</h6>
                            <p class="small text-muted mb-0">Students who have re-applied for 2026.</p>
                        </div>
                    </div>
                    <div class="p-3 bg-soft-peach rounded-4 border-start border-indalo-peach border-4">
                        <h6 class="fw-bold small mb-1">Attention Required</h6>
                        <p class="small text-muted mb-0">Lease terminations are peaking in <strong>November</strong>.
                            Recommend starting renewal campaigns by September 15th.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>