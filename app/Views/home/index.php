<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center min-vh-50 py-5">
            <div class="col-lg-6 <?= $isRtl ? 'order-lg-2' : '' ?>">
                <h1 class="display-4 fw-bold mb-4">
                    <?= lang('App.heroTitle') ?>
                </h1>
                <p class="lead mb-4 opacity-90">
                    <?= lang('App.heroSubtitle') ?>
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?= locale_url('contact') ?>" class="btn btn-light btn-lg">
                        <?= lang('App.heroButton') ?>
                        <i class="bi bi-arrow-<?= $isRtl ? 'left' : 'right' ?> <?= $isRtl ? 'me-2' : 'ms-2' ?>"></i>
                    </a>
                    <a href="<?= locale_url('services') ?>" class="btn btn-outline-light btn-lg">
                        <?= lang('App.learnMore') ?>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 <?= $isRtl ? 'order-lg-1' : '' ?> mt-5 mt-lg-0">
                <div class="hero-image text-center">
                    <img src="<?= base_url('images/hero-illustration.svg') ?>" alt="Hero" class="img-fluid" style="max-height: 400px;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold"><?= lang('App.featuresTitle') ?></h2>
            <p class="text-muted"><?= lang('App.featuresSubtitle') ?></p>
        </div>

        <div class="row g-4">
            <?php foreach ($features as $feature): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center p-4 hover-lift">
                        <div class="card-body">
                            <div class="feature-icon bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                                <i class="bi <?= $feature['icon'] ?> fs-4"></i>
                            </div>
                            <h5 class="card-title">
                                <?= $isRtl ? $feature['title_ar'] : $feature['title_en'] ?>
                            </h5>
                            <p class="card-text text-muted">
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
<section class="stats-section bg-light py-5">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <h2 class="fw-bold text-primary mb-1">500+</h2>
                    <p class="text-muted mb-0"><?= $isRtl ? 'مشروع مكتمل' : 'Projects Completed' ?></p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <h2 class="fw-bold text-primary mb-1">200+</h2>
                    <p class="text-muted mb-0"><?= $isRtl ? 'عميل سعيد' : 'Happy Clients' ?></p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <h2 class="fw-bold text-primary mb-1">50+</h2>
                    <p class="text-muted mb-0"><?= $isRtl ? 'أعضاء الفريق' : 'Team Members' ?></p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-item">
                    <h2 class="fw-bold text-primary mb-1">10+</h2>
                    <p class="text-muted mb-0"><?= $isRtl ? 'سنوات الخبرة' : 'Years Experience' ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="fw-bold mb-3"><?= lang('App.ctaTitle') ?></h2>
                <p class="text-muted mb-4"><?= lang('App.ctaSubtitle') ?></p>
                <a href="<?= locale_url('contact') ?>" class="btn btn-primary btn-lg">
                    <?= lang('App.ctaButton') ?>
                    <i class="bi bi-arrow-<?= $isRtl ? 'left' : 'right' ?> <?= $isRtl ? 'me-2' : 'ms-2' ?>"></i>
                </a>
            </div>
        </div>
    </div>
</section>
