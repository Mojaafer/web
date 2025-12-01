<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-3"><?= lang('App.aboutTitle') ?></h1>
                <p class="lead mb-0 opacity-90"><?= lang('App.aboutSubtitle') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Mission, Vision, Values -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Mission -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                            <i class="bi bi-bullseye fs-4"></i>
                        </div>
                        <h4 class="card-title"><?= lang('App.ourMission') ?></h4>
                        <p class="card-text text-muted"><?= lang('App.missionText') ?></p>
                    </div>
                </div>
            </div>

            <!-- Vision -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                            <i class="bi bi-eye fs-4"></i>
                        </div>
                        <h4 class="card-title"><?= lang('App.ourVision') ?></h4>
                        <p class="card-text text-muted"><?= lang('App.visionText') ?></p>
                    </div>
                </div>
            </div>

            <!-- Values -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-box bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                            <i class="bi bi-heart fs-4"></i>
                        </div>
                        <h4 class="card-title"><?= lang('App.ourValues') ?></h4>
                        <p class="card-text text-muted"><?= lang('App.valuesText') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 <?= $isRtl ? 'order-lg-2' : '' ?>">
                <img src="<?= base_url('images/about-image.svg') ?>" alt="About Us" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6 <?= $isRtl ? 'order-lg-1' : '' ?> mt-4 mt-lg-0">
                <h2 class="fw-bold mb-4">
                    <?= $isRtl ? 'من نحن وماذا نفعل' : 'Who We Are & What We Do' ?>
                </h2>
                <p class="text-muted mb-3">
                    <?= $isRtl
                        ? 'نحن فريق من المحترفين المتحمسين الذين يكرسون جهودهم لتقديم حلول تقنية استثنائية. منذ تأسيسنا، عملنا مع مئات العملاء حول العالم لتحقيق أهدافهم الرقمية.'
                        : 'We are a team of passionate professionals dedicated to delivering exceptional technology solutions. Since our founding, we have worked with hundreds of clients worldwide to achieve their digital goals.'
                    ?>
                </p>
                <p class="text-muted mb-4">
                    <?= $isRtl
                        ? 'نؤمن بقوة التكنولوجيا لتحويل الأعمال وتحسين حياة الناس. نسعى دائماً للتميز في كل مشروع نقوم به.'
                        : 'We believe in the power of technology to transform businesses and improve lives. We always strive for excellence in every project we undertake.'
                    ?>
                </p>
                <a href="<?= locale_url('contact') ?>" class="btn btn-primary">
                    <?= lang('App.contact') ?>
                    <i class="bi bi-arrow-<?= $isRtl ? 'left' : 'right' ?> <?= $isRtl ? 'me-2' : 'ms-2' ?>"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold"><?= lang('App.ourTeam') ?></h2>
            <p class="text-muted"><?= lang('App.teamText') ?></p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($team as $member): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="team-avatar bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                <i class="bi bi-person fs-1 text-primary"></i>
                            </div>
                            <h5 class="card-title mb-1">
                                <?= $isRtl ? $member['name_ar'] : $member['name_en'] ?>
                            </h5>
                            <p class="text-muted small mb-3">
                                <?= $isRtl ? $member['role_ar'] : $member['role_en'] ?>
                            </p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-muted"><i class="bi bi-linkedin"></i></a>
                                <a href="#" class="text-muted"><i class="bi bi-twitter-x"></i></a>
                                <a href="#" class="text-muted"><i class="bi bi-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
