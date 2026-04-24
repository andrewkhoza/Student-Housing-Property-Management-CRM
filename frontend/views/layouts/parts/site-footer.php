<footer class="modern-footer">
    <div class="footer-gold-bar"></div>

    <div class="container position-relative" style="z-index: 5;">
        <div class="row g-5">

            <div class="col-lg-4 col-md-6">
                <div class="footer-logo">
                    <svg height="50" viewBox="0 0 300 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="sunGradientFooter" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#FDE496" />
                                <stop offset="100%" stop-color="#FDBF86" />
                            </linearGradient>
                        </defs>
                        <g transform="translate(10, 10)">
                            <circle cx="140" cy="45" r="30" fill="url(#sunGradientFooter)" opacity="0.8" />
                            <path d="M140 15 L170 75 H110 L140 15Z" fill="#AC868E" stroke="white" stroke-width="3" />
                        </g>
                        <text x="10" y="65" font-family="'Playfair Display', serif" font-weight="bold" font-size="48"
                            fill="#9D85A8">IND</text>
                        <text x="180" y="65" font-family="'Playfair Display', serif" font-weight="bold" font-size="48"
                            fill="#9D85A8">ALO</text>
                        <text x="50" y="90" font-family="'Dancing Script', cursive" font-size="24"
                            fill="#AC868E">Student Residence</text>
                    </svg>
                </div>
                <p class="footer-desc">
                    Premium student accommodation designed for academic success.
                    Safe, secure, and comfortable living spaces in the heart of Kanyamazane.
                </p>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="footer-heading">Explore</h5>
                <ul class="footer-ul">
                    <li><a class="footer-link" href="<?= \yii\helpers\Url::to(['site/index']) ?>">Home</a></li>
                    <li><a class="footer-link" href="<?= \yii\helpers\Url::to(['site/houses']) ?>">Residences</a>
                    </li>
                    <li><a class="footer-link" href="<?= \yii\helpers\Url::to(['site/about-us']) ?>">Our Story</a></li>
                    <li><a class="footer-link" href="<?= \yii\helpers\Url::to(['site/contact-us']) ?>">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Residents</h5>
                <ul class="footer-ul">
                    <li><a class="footer-link" href="<?= \yii\helpers\Url::to(['site/login']) ?>">Student Portal</a>
                    </li>
                    <li><a class="footer-link" href="<?= \yii\helpers\Url::to(['site/maintenance']) ?>">Report
                            Maintenance</a></li>
                    <li><a class="footer-link" href="<?= \yii\helpers\Url::to(['site/rules']) ?>">House Rules</a></li>
                    <li><a class="footer-link" href="<?= \yii\helpers\Url::to(['site/faq']) ?>">FAQs</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="footer-heading">Get in Touch</h5>

                <div class="contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.8rem;">CALL US</div>
                        <span>(013) 741 8338</span>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.8rem;">VISIT US</div>
                        <span style="font-size: 0.9rem;">
                            ERF 241 Sonheuwel Twp<br>
                            Kanyamazane, 1214
                        </span>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.8rem;">EMAIL</div>
                        <span>info@indalo.co.za</span>
                    </div>
                </div>
            </div>

        </div>

        <div class="footer-divider"></div>

        <div class="row align-items-center copyright-text">
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                &copy; <?= date('Y') ?> <strong>Indalo Student Residence</strong>. All Rights Reserved.
            </div>
            <div class="col-md-6 text-center text-md-end">
                Designed & Developed by <a class="dev-link" href="#" target="_blank">Genesis Digital Solutions</a>.
            </div>
        </div>
    </div>
</footer>