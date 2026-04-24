<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Manage Residences | ' . Yii::$app->params['siteName'];
?>

<div class="residences-page pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">Property Portfolio
            </h2>
            <p class="text-muted">Manage locations, capacity, and resident managers across the Tribe.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <?= Html::a('<i class="fas fa-plus-circle me-2"></i> Add New Residence', ['/admin/create-res'], [
                'class' => 'btn btn-indalo rounded-pill px-4 shadow-sm position-relative',
                'style' => 'z-index: 1020;' // Ensuring it stays above any background layers
            ]) ?>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach($residences as $res){ ?>
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="row g-0 h-100">
                    <div class="col-md-5">
                        <img src="<?= Yii::$app->request->baseUrl . '/uploads/property_cover_images/' . $res->id . '/' . $res->image ?>"
                            class="img-fluid h-100 w-100 object-fit-cover" alt="Nelspruit Central">
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h4 class="fw-bold text-indalo-purple mb-0"><?= $res->name ?></h4>
                                <span class="badge bg-success-soft text-success rounded-pill"><?= $res->status ?></span>
                            </div>
                            <p class="small text-muted mb-3"><i class="fas fa-map-marker-alt me-1"></i>
                                <?= $res->address.', '. $res->city ?>
                            </p>

                            <div class="row g-2 mb-4">
                                <div class="col-6">
                                    <div class="p-2 bg-light rounded-3 text-center">
                                        <small class="text-muted d-block">Capacity</small>
                                        <span class="fw-bold">180 Beds</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 bg-light rounded-3 text-center">
                                        <small class="text-muted d-block">Occupancy</small>
                                        <span class="fw-bold text-indalo-purple">98%</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-4">
                                <div class="avatar-sm bg-soft-purple text-indalo-purple rounded-circle me-2 d-flex align-items-center justify-content-center"
                                    style="width:32px; height:32px; font-size:12px; font-weight:bold;">
                                    <?php
                                        $userInfo = \app\models\UserInfo::findOne(['user_id'=>$res->manager_id]);
                                        if($userInfo){
                                            echo strtoupper(mb_substr($userInfo->name, 0, 1) . mb_substr($userInfo->lastname, 0, 1));
                                        }
                                    ?>
                                </div>
                                <div class="small">
                                    <span class="text-muted d-block" style="font-size: 0.7rem;">Resident Manager</span>
                                    <span class="fw-bold">
                                        <?php 
                                            $userInfo = \app\models\UserInfo::findOne(['user_id'=>$res->manager_id]);
                                            if($userInfo){
                                                echo $userInfo->name. ' ' . $userInfo->lastname;
                                            }
                                        ?>
                                    </span>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="<?= Url::to(['/admin/view', 'id' => $res->slug]) ?>"
                                    class="btn btn-sm btn-soft-purple flex-grow-1 rounded-pill">View Units</a>
                                <a href="<?= Url::to(['/admin/update-res', 'id' => $res->id]) ?>"
                                    class="btn btn-sm btn-light rounded-pill px-3 border"><i
                                        class="fas fa-edit"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>

        <div class="col-xl-6">
            <a href="<?= Url::to(['/admin/create-res']) ?>" class="text-decoration-none h-100 d-block">
                <div class="card border-0 shadow-sm rounded-4 h-100 d-flex align-items-center justify-content-center bg-light border-dashed"
                    style="border: 2px dashed #9d85a8 !important; min-height: 280px; transition: transform 0.2s;">
                    <div class="text-center p-5">
                        <div class="bg-white rounded-circle shadow-sm d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-plus text-indalo-purple fa-lg"></i>
                        </div>
                        <h5 class="fw-bold text-indalo-purple">Expand the Portfolio</h5>
                        <p class="small text-muted mb-0">Click here to register a new <br>Indalo Tribe residence.</p>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<style>
/* Add a hover effect for the 'Add New' card */
.border-dashed:hover {
    transform: translateY(-5px);
    background-color: #f8f9fa !important;
    border-color: #9d85a8 !important;
}
</style>