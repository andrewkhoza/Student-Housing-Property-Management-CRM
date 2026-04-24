<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use kartik\file\FileInput;
use app\models\Documents;
use frontend\widgets\Alert;


/* @var $this yii\web\View */
/* @var $appModel app\models\Applications */
/* @var $documentModel app\models\Documents */
/* @var $existingDocs app\models\Documents[] */

$this->title = 'Upload Documents';

// 1. ADDED PROOF OF REGISTRATION HERE
$requiredDocs = [
    Documents::TYPE_ID => [
        'label' => 'ID Document / Passport',
        'desc' => 'A clear copy of your Green ID Book or Smart Card.',
        'icon' => 'fa-id-card'
    ],
    Documents::TYPE_RESIDENCE => [
        'label' => 'Proof of Residence',
        'desc' => 'Utility bill or affidavit not older than 3 months.',
        'icon' => 'fa-map-marker-alt'
    ],
    Documents::TYPE_FUNDING => [
        'label' => 'Proof of Funding',
        'desc' => 'Payslip, Bursary Letter, or Bank Statement.',
        'icon' => 'fa-file-invoice-dollar'
    ],
    // New Document Type
    DOCUMENTS::TYPE_PROOF => [ // Make sure to add const TYPE_REGISTRATION = 'proof_registration'; in your Model
        'label' => 'Proof of Registration',
        'desc' => 'University registration proof for the current academic year.',
        'icon' => 'fa-university'
    ],
];
?>
<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-indalo-purple" style="font-family: 'Playfair Display', serif;">
                Document Center
            </h2>
            <p class="text-muted">Please upload the required documents to finalize your application.</p>
        </div>
        <?= Html::a('<i class="fas fa-arrow-left me-2"></i> Back to Dashboard', ['dashboard'], ['class' => 'btn btn-outline-secondary rounded-pill px-4']) ?>
    </div>
    <div class="col-12" style="padding:0 20px;">
        <?= Alert::widget() ?>
    </div>

    <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
        <div class="d-flex">
            <i class="fas fa-exclamation-circle fa-2x me-3 opacity-50"></i>
            <div>
                <h6 class="fw-bold mb-1">Important Note</h6>
                <p class="mb-0 small">
                    Your application cannot be processed until all documents are uploaded.
                    <strong>PDF format only</strong> is accepted for security and readability. Max size:
                    <strong>5MB</strong>.
                </p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <?php foreach ($requiredDocs as $type => $info){ 
            $doc = $existingDocs[$type] ?? null;
            $isUploaded = ($doc !== null);
            
            // Logic: Allow editing if uploaded BUT not verified
            $canEdit = ($isUploaded && $doc->status !== 'verified');
            $statusColor = $isUploaded ? ($doc->status === 'verified' ? 'success' : 'warning') : 'secondary';
            
            // Unique IDs
            $widgetId = 'file-upload-widget-' . $type; 
            $formId = 'form-upload-' . $type;
        ?>

        <div class="col-lg-3 col-md-6">
            <div
                class="card border-0 shadow-sm rounded-4 h-100 <?= $isUploaded ? 'border-start border-'.$statusColor.' border-4' : '' ?>">
                <div class="card-body p-4 d-flex flex-column">

                    <div class="d-flex justify-content-between mb-3">
                        <div class="rounded-circle bg-light p-3 text-indalo-purple"
                            style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas <?= $info['icon'] ?>"></i>
                        </div>
                        <?php if ($isUploaded){ ?>
                        <span class="badge bg-<?= $statusColor ?> align-self-start rounded-pill px-3">
                            <?= ucfirst($doc->status) ?>
                        </span>
                        <?php }else{ ?>
                        <span class="badge bg-danger align-self-start rounded-pill px-3">Missing</span>
                        <?php } ?>
                    </div>

                    <h5 class="fw-bold mb-1" style="font-size: 1rem;"><?= $info['label'] ?></h5>
                    <p class="text-muted small mb-4 flex-grow-1"><?= $info['desc'] ?></p>

                    <div class="mt-auto">
                        <?php if ($isUploaded){ ?>

                        <div class="bg-light p-3 rounded-3 mb-2">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                <div class="text-truncate small fw-bold" style="max-width: 150px;">
                                    <?= Html::encode($doc->file_name) ?>
                                </div>
                            </div>

                            <?= Html::a('<i class="fas fa-eye me-1"></i> View Document', 
                                    ['view-doc', 'id' => $doc->id], 
                                    [
                                        'class' => 'btn btn-sm btn-outline-dark w-100 rounded-pill',
                                        'target' => '_blank', // Opens in new tab
                                        'title' => 'View PDF in browser'
                                    ]
                                ) ?>
                        </div>

                        <?php if ($doc->status === 'rejected'){ ?>
                        <div class="alert alert-danger p-2 small mb-2">
                            <strong>Admin Note:</strong> <?= Html::encode($doc->admin_notes) ?>
                        </div>
                        <?php } ?>

                        <?php if ($canEdit){ ?>
                        <button
                            class="btn btn-<?= $doc->status === 'rejected' ? 'primary' : 'outline-primary' ?> btn-sm w-100 rounded-pill"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapseUpload<?= $type ?>">
                            <i class="fas fa-sync-alt me-1"></i>
                            <?= $doc->status === 'rejected' ? 'Try Again' : 'Replace File' ?>
                        </button>
                        <?php }else{ ?>
                        <button class="btn btn-success btn-sm w-100 rounded-pill disabled" disabled>
                            <i class="fas fa-lock me-1"></i> Locked (Verified)
                        </button>
                        <?php } ?>

                        <?php }else{ ?>
                        <button class="btn btn-indalo btn-sm w-100 rounded-pill shadow-sm" type="button"
                            data-bs-toggle="collapse" data-bs-target="#collapseUpload<?= $type ?>">
                            <i class="fas fa-cloud-upload-alt me-2"></i> Upload PDF
                        </button>
                        <?php } ?>
                    </div>

                    <div class="collapse mt-3" id="collapseUpload<?= $type ?>">
                        <div class="card card-body bg-light border-0 p-3 position-relative">
                            <button type="button" class="btn-close btn-sm position-absolute top-0 end-0 m-2"
                                data-bs-toggle="collapse" data-bs-target="#collapseUpload<?= $type ?>"></button>

                            <?php $form = ActiveForm::begin([
                                'id' => $formId,
                                'options' => ['enctype' => 'multipart/form-data']
                            ]); ?>

                            <?= $form->field($documentModel, 'type')->hiddenInput(['value' => $type])->label(false) ?>

                            <div class="mb-2 mt-2">
                                <label class="small text-muted mb-1 fw-bold">Select PDF File</label>
                                <?= $form->field($documentModel, 'attachment')->widget(FileInput::classname(), [
                                    'options' => [
                                        'id' => $widgetId,
                                        'accept' => 'application/pdf'
                                    ],
                                    'pluginOptions' => [
                                        'showPreview' => false,
                                        'showCaption' => true,
                                        'showRemove' => true,
                                        'showUpload' => false,
                                        'browseClass' => 'btn btn-primary btn-sm btn-block',
                                        'browseIcon' => '<i class="fas fa-folder-open"></i> ',
                                        'browseLabel' => 'Browse',
                                        'allowedFileExtensions' => ['pdf'], // Enforce PDF
                                        'maxFileSize' => 5120, // 5MB
                                    ]
                                ])->label(false) ?>
                            </div>

                            <div class="d-grid mt-2">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fas fa-check me-1"></i> Submit
                                </button>
                            </div>

                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>