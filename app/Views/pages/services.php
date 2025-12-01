<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-3"><?= lang('App.servicesTitle') ?></h1>
                <p class="lead mb-0 opacity-90"><?= lang('App.servicesSubtitle') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($services as $index => $service): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm hover-lift">
                        <div class="card-body p-4">
                            <div class="service-icon bg-primary bg-opacity-10 text-primary rounded d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px;">
                                <i class="bi <?= $service['icon'] ?> fs-4"></i>
                            </div>
                            <h5 class="card-title">
                                <?= $isRtl ? $service['title_ar'] : $service['title_en'] ?>
                            </h5>
                            <p class="card-text text-muted">
                                <?= $isRtl ? $service['desc_ar'] : $service['desc_en'] ?>
                            </p>
                            <a href="<?= locale_url('contact') ?>" class="text-primary text-decoration-none fw-medium">
                                <?= lang('App.learnMore') ?>
                                <i class="bi bi-arrow-<?= $isRtl ? 'left' : 'right' ?> <?= $isRtl ? 'me-1' : 'ms-1' ?>"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 <?= $isRtl ? 'order-lg-2' : '' ?>">
                <h2 class="fw-bold mb-4">
                    <?= $isRtl ? 'لماذا تختارنا؟' : 'Why Choose Us?' ?>
                </h2>
                <p class="text-muted mb-4">
                    <?= $isRtl
                        ? 'نحن نقدم حلولاً مبتكرة تلبي احتياجاتك الفريدة. فريقنا من الخبراء ملتزم بتقديم نتائج استثنائية في الوقت المحدد وضمن الميزانية.'
                        : 'We provide innovative solutions that meet your unique needs. Our team of experts is committed to delivering exceptional results on time and within budget.'
                    ?>
                </p>

                <div class="d-flex mb-3">
                    <div class="<?= $isRtl ? 'ms-3' : 'me-3' ?>">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-1"><?= $isRtl ? 'فريق خبير' : 'Expert Team' ?></h6>
                        <p class="text-muted small mb-0">
                            <?= $isRtl ? 'مهندسون ومصممون ذوو خبرة عالية' : 'Highly experienced engineers and designers' ?>
                        </p>
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <div class="<?= $isRtl ? 'ms-3' : 'me-3' ?>">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-1"><?= $isRtl ? 'تسليم في الوقت المحدد' : 'On-Time Delivery' ?></h6>
                        <p class="text-muted small mb-0">
                            <?= $isRtl ? 'نلتزم بالمواعيد النهائية المتفق عليها' : 'We meet agreed-upon deadlines' ?>
                        </p>
                    </div>
                </div>

                <div class="d-flex mb-3">
                    <div class="<?= $isRtl ? 'ms-3' : 'me-3' ?>">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-1"><?= $isRtl ? 'دعم مستمر' : '24/7 Support' ?></h6>
                        <p class="text-muted small mb-0">
                            <?= $isRtl ? 'دعم فني على مدار الساعة' : 'Round-the-clock technical support' ?>
                        </p>
                    </div>
                </div>

                <div class="d-flex">
                    <div class="<?= $isRtl ? 'ms-3' : 'me-3' ?>">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    </div>
                    <div>
                        <h6 class="mb-1"><?= $isRtl ? 'أسعار تنافسية' : 'Competitive Pricing' ?></h6>
                        <p class="text-muted small mb-0">
                            <?= $isRtl ? 'قيمة ممتازة مقابل استثمارك' : 'Excellent value for your investment' ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 <?= $isRtl ? 'order-lg-1' : '' ?> mt-4 mt-lg-0">
                <img src="<?= base_url('images/services-image.svg') ?>" alt="Why Choose Us" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-3"><?= lang('App.ctaTitle') ?></h2>
                <p class="opacity-90 mb-4"><?= lang('App.ctaSubtitle') ?></p>
                <a href="<?= locale_url('contact') ?>" class="btn btn-light btn-lg">
                    <?= lang('App.ctaButton') ?>
                    <i class="bi bi-arrow-<?= $isRtl ? 'left' : 'right' ?> <?= $isRtl ? 'me-2' : 'ms-2' ?>"></i>
                </a>
            </div>
        </div>
    </div>
</section>
