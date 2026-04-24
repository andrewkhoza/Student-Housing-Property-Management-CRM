<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Manage Rooms: ' . $unit->name;
?>

<div class="manage-rooms-page pb-5">
    <nav aria-label="breadcrumb" class="mb-3 position-relative" style="z-index: 1070;">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= Url::to(['/admin/manage-res']) ?>"
                    class="text-indalo-purple fw-bold text-decoration-none">Portfolio</a></li>
            <li class="breadcrumb-item"><a href="<?= Url::to(['/admin/manage-res']) ?>"
                    class="text-indalo-purple fw-bold text-decoration-none"><?= Html::encode($property->name) ?></a>
            </li>
            <li class="breadcrumb-item"><a href="<?= Url::to(['/admin/view', 'id' => $property->slug]) ?>"
                    class="text-indalo-purple fw-bold text-decoration-none"><?= Html::encode($unit->name) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><span class="text-muted">Rooms</span></li>
        </ol>
    </nav>

    <div class="row mb-4 align-items-center position-relative" style="z-index: 10;">
        <div class="col-md-8">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                <?= Html::encode($unit->name) ?> Inventory</h2>
            <p class="text-muted">
                <span class="badge bg-soft-purple text-indalo-purple me-2"><?= ucfirst($unit->gender) ?> Only</span>
                Managing rooms and bed allocations for this cluster.
            </p>
        </div>
        <div class="col-md-4 text-md-end">
            <?= Html::a('<i class="fas fa-plus me-2"></i> Add New Room', ['/admin/add-rooms', 'id' => $unit->slug], [
                'class' => 'btn btn-indalo rounded-pill px-4 shadow-sm position-relative',
                'style' => 'z-index: 1050; pointer-events: auto;' 
            ]) ?>
        </div>
    </div>

    <div class="row g-4">
        <?php if (!empty($model)){ ?>
        <?php foreach($model as $room){ ?>
        <?php if($room->type == "sharing"){ ?>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-light border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><?= Html::encode($room->room_number) ?> <small
                            class="text-muted fw-normal ms-2">(Double Sharing)</small></h5>
                    <div class="dropdown">
                        <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown"><i
                                class="fas fa-cog"></i></button>
                        <ul class="dropdown-menu border-0 shadow-sm">
                            <li><a class="dropdown-item small" href="#"><i class="fas fa-edit me-2"></i> Edit Room</a>
                            </li>
                            <li><a class="dropdown-item small text-danger" href="#"><i class="fas fa-tools me-2"></i>
                                    Mark Maintenance</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 border rounded-4 bg-white shadow-xs position-relative overflow-hidden">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="fw-bold">Bed 1</span>
                                    <span
                                        class="badge bg-success-soft text-success rounded-pill px-2"><?= $room->status ?></span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar-xs bg-soft-purple text-indalo-purple rounded-circle me-2 d-flex align-items-center justify-content-center"
                                        style="width:24px; height:24px; font-size:10px;">TK</div>
                                    <span class="small fw-bold">Thandi K.</span>
                                </div>
                                <div class="d-grid">
                                    <a href="#"
                                        class="btn btn-sm btn-outline-light text-dark border-0 bg-light rounded-pill small"
                                        style="font-size: 0.7rem;">View Lease</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border border-dashed rounded-4 bg-light d-flex flex-column align-items-center justify-content-center"
                                style="min-height: 110px;">
                                <span class="fw-bold mb-1">Bed 2</span>
                                <span class="text-muted small mb-2"><?= $room->status ?></span>
                                <button class="btn btn-sm btn-indalo-purple rounded-pill px-3"
                                    style="font-size: 0.7rem;">Assign Student</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 px-4 pb-4">
                    <div class="d-flex justify-content-between align-items-center small text-muted">
                        <span><i class="fas fa-tag me-1"></i> R <?= number_format($room->monthly_payments, 2) ?> /
                            mo</span>
                        <span><i class="fas fa-snowflake me-1"></i> AC Included</span>
                    </div>
                </div>
            </div>
        </div>
        <?php }else{ ?>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-light border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><?= Html::encode($room->room_number) ?> <small
                            class="text-muted fw-normal ms-2">(Single Suite)</small></h5>
                    <button class="btn btn-link text-muted p-0"><i class="fas fa-cog"></i></button>
                </div>
                <div class="card-body p-4">
                    <div class="p-4 border border-indalo-purple rounded-4 bg-white shadow-xs text-center">
                        <div class="mb-2">
                            <span
                                class="badge bg-success-soft text-success rounded-pill px-3 py-1"><?= $room->status ?></span>
                        </div>
                        <h6 class="fw-bold mb-1">Sipho Mdluli</h6>
                        <p class="small text-muted mb-3">Lease ends: 30 Nov 2026</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <button class="btn btn-sm btn-soft-purple rounded-pill px-3">Statement</button>
                            <button class="btn btn-sm btn-light border rounded-pill px-3">Profile</button>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white border-top-0 px-4 pb-4">
                    <div class="d-flex justify-content-between align-items-center small text-muted">
                        <span><i class="fas fa-tag me-1"></i> R <?= number_format($room->monthly_payments, 2) ?> /
                            mo</span>
                        <span><i class="fas fa-shield-alt me-1"></i> Private Ensuite</span>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
        <?php } ?>

        <?php }else{ ?>
        <div class="col-12 text-center py-5 mt-4 bg-white rounded-4 shadow-sm border border-dashed position-relative"
            style="border: 2px dashed #dee2e6 !important; z-index: 1080;">

            <div class="empty-state-icon mb-4">
                <i class="fas fa-door-closed fa-4x text-indalo-purple opacity-25"></i>
            </div>

            <h3 class="fw-bold text-dark" style="font-family: 'Playfair Display', serif;">No Rooms Initialized</h3>

            <p class="text-muted mx-auto mb-4" style="max-width: 400px;">
                This unit cluster is currently a blank canvas. To start accepting student bookings, you need to define
                the physical rooms first.
            </p>

            <?= Html::a('<i class="fas fa-plus-circle me-2"></i> Create First Room', 
                    ['/admin/add-rooms', 'id' => $unit->slug], 
                    [
                        'class' => 'btn btn-indalo rounded-pill px-5 py-2 shadow-sm position-relative',
                        'style' => 'z-index: 1090; pointer-events: auto !important;'
                    ]
                ) 
            ?>
        </div>
        <?php } ?>
    </div>
</div>