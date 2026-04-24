<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $statusGroup string */
/* @var $residences array */

$this->title = 'Student Applications | ' . Yii::$app->params['siteName'];
$models = $dataProvider->getModels();
?>

<div class="applications-page pb-5 container-fluid">

    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">New Applications</h2>
            <p class="text-muted">Review and process student intake.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                <a href="<?= Url::to(['student-applications', 'status_group' => 'pending']) ?>"
                    class="btn <?= $statusGroup == 'pending' ? 'btn-indalo-purple' : 'btn-light' ?> px-4">
                    Pending (<?= $countPending ?>)
                </a>
                <a href="<?= Url::to(['student-applications', 'status_group' => 'waitlist']) ?>"
                    class="btn <?= $statusGroup == 'waitlist' ? 'btn-indalo-purple' : 'btn-light' ?> px-4">
                    Waitlist (<?= $countWaitlist ?>)
                </a>
                <a href="<?= Url::to(['student-applications', 'status_group' => 'archive']) ?>"
                    class="btn <?= $statusGroup == 'archive' ? 'btn-indalo-purple' : 'btn-light' ?> px-4">
                    Archive
                </a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light">
        <div class="card-body p-3">
            <form method="get" action="<?= Url::to(['student-applications']) ?>">
                <input type="hidden" name="status_group" value="<?= $statusGroup ?>">

                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control border-0 rounded-pill px-3"
                            placeholder="Search name or ID..." value="<?= Html::encode($search) ?>">
                    </div>
                    <div class="col-md-3">
                        <?= Html::dropDownList('residence', Yii::$app->request->get('residence'), 
                            ['All' => 'All Residences'] + $residences, 
                            ['class' => 'form-select border-0 rounded-pill']
                        ) ?>
                    </div>
                    <div class="col-md-3">
                        <?= Html::dropDownList('funding', Yii::$app->request->get('funding'), 
                            ['All' => 'All Funding Types', 'NSFAS' => 'NSFAS', 'Private' => 'Private', 'Bursary' => 'Bursary'], 
                            ['class' => 'form-select border-0 rounded-pill']
                        ) ?>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit"
                                class="btn btn-white w-100 rounded-pill border fw-bold text-indalo-purple">Filter</button>
                            <a href="<?= Url::to(['student-applications']) ?>"
                                class="btn btn-white w-100 rounded-pill border text-danger">Reset</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-muted small text-uppercase">Student Details</th>
                            <th class="py-3 text-muted small text-uppercase">Residence Choice</th>
                            <th class="py-3 text-muted small text-uppercase">Funding</th>
                            <th class="py-3 text-muted small text-uppercase">Docs</th>
                            <th class="py-3 text-muted small text-uppercase">Status</th>
                            <th class="pe-4 py-3 text-end text-muted small text-uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($models)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No applications found.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($models as $app): 
                                $student = $app->studentInfo;
                                if (!$student) continue; 
                                
                                $initials = strtoupper(substr($student->name ?? '?', 0, 1) . substr($student->lastname ?? '?', 0, 1));
                                $resName = $app->allocatedProperty ? $app->allocatedProperty->name : ($app->property1 ? $app->property1->name : 'No Preference');
                                $isAllocated = ($app->allocatedProperty !== null);
                            ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-purple text-indalo-purple rounded-circle me-3 d-flex align-items-center justify-content-center"
                                        style="width:40px; height:40px; font-weight:bold;">
                                        <?= $initials ?>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0">
                                            <?= Html::encode($student->name . ' ' . $student->lastname) ?></h6>
                                        <span class="small text-muted">ID:
                                            <?= Html::encode($student->id_number) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="d-block fw-bold small"><?= Html::encode($resName) ?></span>
                                <?php if($isAllocated): ?>
                                <span class="badge bg-success-soft text-success border">Allocated</span>
                                <?php else: ?>
                                <span class="badge bg-light text-dark fw-normal border">Requested</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-soft-rose text-indalo-rose rounded-pill px-3">
                                    <?= Html::encode($student->funding_type ?? 'Unknown') ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <i class="fas fa-file-alt text-muted" title="Documents Available"></i>
                                </div>
                            </td>
                            <td>
                                <?php
                                    $badgeClass = match($app->status) {
                                        'approved' => 'bg-success-soft text-success',
                                        'rejected', 'cancelled' => 'bg-danger-soft text-danger',
                                        'waitlist' => 'bg-warning-soft text-warning',
                                        default => 'bg-info-soft text-info'
                                    };
                                    ?>
                                <span class="badge <?= $badgeClass ?> px-3 py-2 rounded-pill">
                                    <?= ucfirst(str_replace('_', ' ', $app->status)) ?>
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="<?= Url::to(['view-application', 'id' => $app->id]) ?>"
                                    class="btn btn-indalo-purple btn-sm rounded-pill px-4 shadow-sm fw-bold">
                                    Review
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-top">
                <?= LinkPager::widget([
                    'pagination' => $dataProvider->pagination,
                    'options' => ['class' => 'pagination justify-content-end mb-0'],
                    'linkContainerOptions' => ['class' => 'page-item'],
                    'linkOptions' => ['class' => 'page-link rounded-circle mx-1 border-0'],
                    'disabledListItemSubTagOptions' => ['class' => 'page-link rounded-circle mx-1 border-0 text-muted'],
                ]) ?>
            </div>
        </div>
    </div>
</div>

<style>
/* Indalo Utilities */
.bg-success-soft {
    background-color: rgba(25, 135, 84, 0.1);
}

.bg-danger-soft {
    background-color: rgba(220, 53, 69, 0.1);
}

.bg-warning-soft {
    background-color: rgba(255, 193, 7, 0.1);
}

.bg-info-soft {
    background-color: rgba(13, 202, 240, 0.1);
}

.btn-indalo-purple {
    background-color: #4B2C60;
    color: #fff;
    border: none;
    transition: all 0.2s;
}

.btn-indalo-purple:hover {
    background-color: #3a224b;
    color: #fff;
    transform: translateY(-2px);
}

.text-indalo-purple {
    color: #4B2C60;
}

.text-indalo-rose {
    color: #d63384;
}

.bg-soft-purple {
    background-color: rgba(75, 44, 96, 0.1);
}

.bg-soft-rose {
    background-color: rgba(214, 51, 132, 0.1);
}
</style>