<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5 py-lg-6">
    <div class="container">
        <div class="row align-items-center min-vh-50 py-5">
            <div class="col-lg-6 <?= $isRtl ? 'order-lg-2' : '' ?>">
                <span class="badge bg-white text-primary mb-3 px-3 py-2" data-aos="fade-down">
                    <?= $isRtl ? 'مرحباً بك' : 'Welcome' ?>
                </span>
                <h1 class="display-4 fw-bold mb-4" data-aos="fade-up" data-aos-delay="100">
                    <?= lang('App.heroTitle') ?>
                </h1>
                <p class="lead mb-4 opacity-90" data-aos="fade-up" data-aos-delay="200">
                    <?= lang('App.heroSubtitle') ?>
                </p>
                <div class="d-flex gap-3 flex-wrap" data-aos="fade-up" data-aos-delay="300">
                    <a href="<?= locale_url('contact') ?>" class="btn btn-light btn-lg px-4">
                        <?= lang('App.heroButton') ?>
                        <i class="bi bi-arrow-<?= $isRtl ? 'left' : 'right' ?> <?= $isRtl ? 'me-2' : 'ms-2' ?>"></i>
                    </a>
                    <a href="<?= locale_url('services') ?>" class="btn btn-outline-light btn-lg px-4">
                        <?= lang('App.learnMore') ?>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 <?= $isRtl ? 'order-lg-1' : '' ?> mt-5 mt-lg-0" data-aos="fade-<?= $isRtl ? 'right' : 'left' ?>" data-aos-delay="400">
                <div class="hero-image text-center">
                    <img src="<?= base_url('images/hero-illustration.svg') ?>" alt="Hero" class="img-fluid" style="max-height: 450px;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-6">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2">
                <?= $isRtl ? 'المميزات' : 'Features' ?>
            </span>
            <h2 class="fw-bold mb-3"><?= lang('App.featuresTitle') ?></h2>
            <p class="text-muted mx-auto" style="max-width: 600px;"><?= lang('App.featuresSubtitle') ?></p>
        </div>

        <div class="row g-4 g-lg-5">
            <?php foreach ($features as $index => $feature): ?>
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                    <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
                        <div class="card-body">
                            <div class="feature-icon bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                                <i class="bi <?= $feature['icon'] ?> fs-3"></i>
                            </div>
                            <h5 class="card-title mb-3">
                                <?= $isRtl ? $feature['title_ar'] : $feature['title_en'] ?>
                            </h5>
                            <p class="card-text text-muted mb-0">
                                <?= $isRtl ? $feature['desc_ar'] : $feature['desc_en'] ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section bg-light py-6">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="0">
                <div class="stat-item py-4">
                    <h2 class="fw-bold text-primary mb-2 counter" data-target="500">0</h2>
                    <p class="text-muted mb-0 fw-medium"><?= $isRtl ? 'مشروع مكتمل' : 'Projects Completed' ?></p>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-item py-4">
                    <h2 class="fw-bold text-primary mb-2 counter" data-target="200">0</h2>
                    <p class="text-muted mb-0 fw-medium"><?= $isRtl ? 'عميل سعيد' : 'Happy Clients' ?></p>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-item py-4">
                    <h2 class="fw-bold text-primary mb-2 counter" data-target="50">0</h2>
                    <p class="text-muted mb-0 fw-medium"><?= $isRtl ? 'أعضاء الفريق' : 'Team Members' ?></p>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-item py-4">
                    <h2 class="fw-bold text-primary mb-2 counter" data-target="10">0</h2>
                    <p class="text-muted mb-0 fw-medium"><?= $isRtl ? 'سنوات الخبرة' : 'Years Experience' ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works py-6">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2">
                <?= $isRtl ? 'كيف نعمل' : 'Process' ?>
            </span>
            <h2 class="fw-bold mb-3"><?= $isRtl ? 'خطوات العمل معنا' : 'Our Working Process' ?></h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                <?= $isRtl ? 'نتبع عملية بسيطة وفعالة لضمان نجاح مشروعك' : 'We follow a simple and effective process to ensure your project success' ?>
            </p>
        </div>

        <div class="row g-4 g-lg-5">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="text-center">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow" style="width: 70px; height: 70px; font-size: 1.5rem; font-weight: bold;">1</div>
                    <h5 class="fw-bold mb-3"><?= $isRtl ? 'ناقش فكرتك' : 'Discuss Your Idea' ?></h5>
                    <p class="text-muted mb-0"><?= $isRtl ? 'تواصل معنا وأخبرنا عن رؤيتك ومتطلباتك' : 'Contact us and tell us about your vision and requirements' ?></p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow" style="width: 70px; height: 70px; font-size: 1.5rem; font-weight: bold;">2</div>
                    <h5 class="fw-bold mb-3"><?= $isRtl ? 'نخطط وننفذ' : 'We Plan & Execute' ?></h5>
                    <p class="text-muted mb-0"><?= $isRtl ? 'نضع خطة مفصلة ونبدأ العمل على مشروعك' : 'We create a detailed plan and start working on your project' ?></p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center">
                    <div class="step-number bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow" style="width: 70px; height: 70px; font-size: 1.5rem; font-weight: bold;">3</div>
                    <h5 class="fw-bold mb-3"><?= $isRtl ? 'نسلم المشروع' : 'We Deliver' ?></h5>
                    <p class="text-muted mb-0"><?= $isRtl ? 'نسلم المشروع في الوقت المحدد مع دعم كامل' : 'We deliver on time with full support' ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section bg-light py-6">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2">
                <?= $isRtl ? 'آراء العملاء' : 'Testimonials' ?>
            </span>
            <h2 class="fw-bold mb-3"><?= $isRtl ? 'ماذا يقول عملاؤنا' : 'What Our Clients Say' ?></h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4">
                        <div class="d-flex mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="text-muted mb-4">
                            <?= $isRtl ? '"فريق رائع وعمل احترافي. أنصح بهم بشدة لأي مشروع تقني."' : '"Amazing team and professional work. Highly recommend them for any tech project."' ?>
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-person fs-5"></i>
                            </div>
                            <div class="<?= $isRtl ? 'me-3' : 'ms-3' ?>">
                                <h6 class="mb-0"><?= $isRtl ? 'أحمد محمد' : 'Ahmed Mohamed' ?></h6>
                                <small class="text-muted"><?= $isRtl ? 'مدير تنفيذي' : 'CEO' ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4">
                        <div class="d-flex mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="text-muted mb-4">
                            <?= $isRtl ? '"تجربة ممتازة من البداية للنهاية. التواصل كان واضحاً والنتيجة فاقت توقعاتي."' : '"Excellent experience from start to finish. Communication was clear and the result exceeded my expectations."' ?>
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-person fs-5"></i>
                            </div>
                            <div class="<?= $isRtl ? 'me-3' : 'ms-3' ?>">
                                <h6 class="mb-0"><?= $isRtl ? 'سارة علي' : 'Sarah Ali' ?></h6>
                                <small class="text-muted"><?= $isRtl ? 'مديرة مشاريع' : 'Project Manager' ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4">
                        <div class="d-flex mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-half text-warning"></i>
                        </div>
                        <p class="text-muted mb-4">
                            <?= $isRtl ? '"جودة عالية والتزام بالمواعيد. سأعمل معهم مرة أخرى بالتأكيد."' : '"High quality and commitment to deadlines. I will definitely work with them again."' ?>
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="bi bi-person fs-5"></i>
                            </div>
                            <div class="<?= $isRtl ? 'me-3' : 'ms-3' ?>">
                                <h6 class="mb-0"><?= $isRtl ? 'خالد حسن' : 'Khaled Hassan' ?></h6>
                                <small class="text-muted"><?= $isRtl ? 'مؤسس شركة' : 'Founder' ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-6 gradient-animate text-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="zoom-in">
                <h2 class="fw-bold mb-3"><?= lang('App.ctaTitle') ?></h2>
                <p class="mb-4 opacity-90"><?= lang('App.ctaSubtitle') ?></p>
                <a href="<?= locale_url('contact') ?>" class="btn btn-light btn-lg px-5">
                    <?= lang('App.ctaButton') ?>
                    <i class="bi bi-arrow-<?= $isRtl ? 'left' : 'right' ?> <?= $isRtl ? 'me-2' : 'ms-2' ?>"></i>
                </a>
            </div>
        </div>
    </div>
</section>
