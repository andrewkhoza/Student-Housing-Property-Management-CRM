<?php 
use yii\helpers\Url; 
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm; // Use Bootstrap 5 ActiveForm

// Initialize Data
$model = new \common\models\LoginForm();
$cartCount = array_sum(Yii::$app->session->get('cart', []));
$isGuest = Yii::$app->user->isGuest;
$isAdmin = !$isGuest && Yii::$app->user->identity->role === 30; 
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm border-bottom"
    style="backdrop-filter: blur(10px); background-color: rgba(255, 255, 255, 0.95);">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="<?= Url::to(['/']) ?>">
            <svg height="50" viewBox="0 0 300 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="sunGradientNav" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#FDE496" />
                        <stop offset="100%" stop-color="#FDBF86" />
                    </linearGradient>
                </defs>
                <g transform="translate(10, 10)">
                    <circle cx="140" cy="45" r="30" fill="url(#sunGradientNav)" opacity="0.8" />
                    <path d="M140 15 L170 75 H110 L140 15Z" fill="#AC868E" stroke="white" stroke-width="3" />
                </g>
                <text x="10" y="65" font-family="'Playfair Display', serif" font-weight="bold" font-size="48"
                    fill="#9D85A8">IND</text>
                <text x="180" y="65" font-family="'Playfair Display', serif" font-weight="bold" font-size="48"
                    fill="#9D85A8">ALO</text>
                <text x="50" y="90" font-family="'Dancing Script', cursive" font-size="24" fill="#AC868E">Student
                    Residence</text>
            </svg>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-bold">
                <li class="nav-item px-2">
                    <a class="nav-link text-dark" href="<?= Url::to(['/site/index']) ?>">Home</a>
                </li>

                <?php if (!$isAdmin): ?>
                <li class="nav-item px-2">
                    <a class="nav-link text-dark" href="<?= Url::to(['/site/houses']) ?>">Residences</a>
                </li>

                <li class="nav-item dropdown px-2">
                    <a class="nav-link dropdown-toggle text-dark" href="#" id="studentDrop" role="button"
                        data-bs-toggle="dropdown">
                        Student Life
                    </a>
                    <ul class="dropdown-menu border-0 shadow-lg rounded-3 mt-2" aria-labelledby="studentDrop">
                        <li><a class="dropdown-item py-2" href="<?= Url::to(['/site/maintenance']) ?>"><i
                                    class="fas fa-tools text-muted me-2"></i> Report Maintenance</a></li>
                        <li><a class="dropdown-item py-2" href="<?= Url::to(['/site/rules']) ?>"><i
                                    class="fas fa-clipboard-list text-muted me-2"></i> House Rules</a></li>
                        <li><a class="dropdown-item py-2" href="<?= Url::to(['/site/amenities']) ?>"><i
                                    class="fas fa-wifi text-muted me-2"></i> Amenities</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown px-2">
                    <a class="nav-link dropdown-toggle text-dark" href="#" id="aboutDrop" role="button"
                        data-bs-toggle="dropdown">
                        About Indalo
                    </a>
                    <ul class="dropdown-menu border-0 shadow-lg rounded-3 mt-2" aria-labelledby="aboutDrop">
                        <li><a class="dropdown-item py-2" href="<?= Url::to(['/site/about-us']) ?>"><i
                                    class="fas fa-info-circle text-muted me-2"></i> Our Story</a></li>
                        <li><a class="dropdown-item py-2" href="<?= Url::to(['/site/contact-us']) ?>"><i
                                    class="fas fa-envelope text-muted me-2"></i> Contact Us</a></li>
                        <?php if (!$isGuest): ?>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item py-2" href="<?= Url::to(['/student/dashboard']) ?>"><i
                                    class="fas fa-user-graduate text-muted me-2"></i> Student Portal</a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                <?php else: ?>
                <li class="nav-item px-2"><a class="nav-link text-dark"
                        href="<?= Url::to(['/admin/dashboard']) ?>">Dashboard</a></li>
                <li class="nav-item dropdown px-2">
                    <a class="nav-link dropdown-toggle text-dark" href="#" role="button"
                        data-bs-toggle="dropdown">Management</a>
                    <ul class="dropdown-menu border-0 shadow-lg rounded-3 mt-2">
                        <li><a class="dropdown-item py-2" href="<?= Url::to(['/booking/index']) ?>">Leases</a></li>
                        <li><a class="dropdown-item py-2" href="<?= Url::to(['/user/index']) ?>">Tenants</a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center">
                <?php if($isGuest): ?>
                <?php if(Yii::$app->controller->action->id !== "shop" && Yii::$app->controller->action->id !== "cart"): ?>
                <a href="<?= Url::to(['/site/contact-us']) ?>"
                    class="btn btn-link text-decoration-none text-muted me-2 d-none d-lg-block">Contact</a>
                <?php endif; ?>

                <button class="btn btn-indalo rounded-pill px-4 shadow-sm" data-bs-toggle="modal"
                    data-bs-target="#signinModal">
                    Sign In
                </button>

                <?php else: ?>
                <div class="dropdown ms-3">
                    <a href="#" class="d-flex align-items-center text-decoration-none" role="button"
                        data-bs-toggle="dropdown">
                        <img src="<?= Url::to('@web/images/user.png') ?>" class="rounded-circle border" width="40"
                            height="40" alt="User">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 mt-2">
                        <li class="px-3 py-2 border-bottom">
                            <small class="text-muted d-block">Signed in as</small>
                            <strong><?= Html::encode(Yii::$app->user->identity->username) ?></strong>
                        </li>
                        <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal"
                                data-bs-target="#profileModal"><i class="fas fa-user me-2 text-muted"></i> My
                                Profile</a></li>
                        <?php if(!$isAdmin): ?>
                        <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal"
                                data-bs-target="#orderModal"><i class="fas fa-box me-2 text-muted"></i> My Orders</a>
                        </li>
                        <?php endif; ?>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item text-danger py-2" href="<?= Url::to(['/site/logout']) ?>"
                                data-method="post">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="modal fade" id="signinModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold" style="color: var(--indalo-purple);">Welcome Back</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <?php $form = ActiveForm::begin(['id' => 'login-modal-form', 'action' => ['/site/dashboard']]); ?>

                <?= $form->field($model, 'username', [
                    'inputOptions' => ['class' => 'form-control form-control-lg rounded-3 bg-light border-0', 'placeholder' => 'Enter your email']
                ])->label('Email Address', ['class' => 'form-label fw-bold text-muted small']) ?>

                <div class="mb-3 position-relative">
                    <?= $form->field($model, 'password', [
                        'inputOptions' => ['class' => 'form-control form-control-lg rounded-3 bg-light border-0', 'placeholder' => 'Password', 'id' => 'modal_password']
                    ])->label('Password', ['class' => 'form-label fw-bold text-muted small']) ?>
                    <i class="fas fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted"
                        style="cursor:pointer; margin-top: 15px;" onclick="toggleModalPass()"></i>
                </div>

                <button type="submit" class="btn btn-indalo w-100 rounded-3 py-2 fw-bold shadow-sm">Sign In</button>
                <?php ActiveForm::end(); ?>

                <div class="text-center mt-4 small">
                    <a href="<?= Url::to(['/site/request-password-reset']) ?>"
                        class="text-muted text-decoration-none">Forgot Password?</a>
                    <span class="mx-2 text-muted">|</span>
                    <a href="<?= Url::to(['/site/signup']) ?>" class="fw-bold text-decoration-none"
                        style="color: var(--indalo-purple);">Create Account</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="dynamicModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold" id="dynamicModalTitle">Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-5" id="dynamicModalContent">
            </div>
        </div>
    </div>
</div>

<?php
$urlProfile = Url::to(['/customer/profile']);
$urlOrders = Url::to(['/customer/orders']);

$js = <<<JS
// Toggle Password Visibility
window.toggleModalPass = function() {
    const input = document.getElementById('modal_password');
    input.type = (input.type === 'password') ? 'text' : 'password';
};

// Generic Modal Loader (Bootstrap 5)
function openDynamicModal(type, url) {
    var myModal = new bootstrap.Modal(document.getElementById('dynamicModal'));
    var title = document.getElementById('dynamicModalTitle');
    var content = document.getElementById('dynamicModalContent');

    // Set Title
    title.innerText = (type === 'profileModal') ? 'My Profile' : 'My Orders';
    
    // Show Spinner
    content.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div></div>';
    
    // Open Modal
    myModal.show();

    // Fetch Content
    $.get(url, function(data) {
        content.innerHTML = data;
    }).fail(function() {
        content.innerHTML = '<div class="text-danger text-center">Failed to load content.</div>';
    });
}

// Attach click events for Profile/Orders (since we removed the specific modals)
$(document).on('click', '[data-bs-target="#profileModal"]', function(e) {
    e.preventDefault();
    openDynamicModal('profileModal', '{$urlProfile}');
});

$(document).on('click', '[data-bs-target="#orderModal"]', function(e) {
    e.preventDefault();
    openDynamicModal('orderModal', '{$urlOrders}');
});
JS;
$this->registerJs($js);
?>