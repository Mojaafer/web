<footer class="bg-dark text-white pt-5 pb-4">
    <div class="container">
        <div class="row">
            <!-- Company Info -->
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                <h5 class="text-white mb-3">
                    <i class="bi bi-globe2 me-2"></i><?= lang('App.siteName') ?>
                </h5>
                <p class="text-white-50">
                    <?= lang('App.siteDescription') ?>
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-white-50 fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white-50 fs-5"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-white-50 fs-5"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="text-white-50 fs-5"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                <h6 class="text-white mb-3"><?= lang('App.quickLinks') ?></h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="<?= locale_url('/') ?>" class="text-white-50 text-decoration-none">
                            <?= lang('App.home') ?>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="<?= locale_url('about') ?>" class="text-white-50 text-decoration-none">
                            <?= lang('App.about') ?>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="<?= locale_url('services') ?>" class="text-white-50 text-decoration-none">
                            <?= lang('App.services') ?>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="<?= locale_url('contact') ?>" class="text-white-50 text-decoration-none">
                            <?= lang('App.contact') ?>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h6 class="text-white mb-3"><?= lang('App.contactInfo') ?></h6>
                <ul class="list-unstyled text-white-50">
                    <li class="mb-2">
                        <i class="bi bi-geo-alt <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>
                        <?= $isRtl ? 'شارع الأعمال 123، المدينة' : '123 Business Street, City' ?>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-telephone <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>
                        <span dir="ltr">+1 234 567 890</span>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-envelope <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>
                        info@example.com
                    </li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-white mb-3"><?= lang('App.newsletter') ?></h6>
                <p class="text-white-50 small"><?= lang('App.newsletterText') ?></p>
                <form class="mt-3">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="<?= lang('App.enterEmailSubscribe') ?>">
                        <button class="btn btn-primary" type="submit">
                            <?= lang('App.subscribe') ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <hr class="my-4 border-secondary">

        <!-- Copyright -->
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-<?= $isRtl ? 'end' : 'start' ?>">
                <p class="text-white-50 mb-0 small">
                    &copy; <?= date('Y') ?> <?= lang('App.siteName') ?>. <?= lang('App.allRightsReserved') ?>
                </p>
            </div>
            <div class="col-md-6 text-center text-md-<?= $isRtl ? 'start' : 'end' ?> mt-3 mt-md-0">
                <a href="#" class="text-white-50 text-decoration-none small me-3">
                    <?= lang('App.privacyPolicy') ?>
                </a>
                <a href="#" class="text-white-50 text-decoration-none small">
                    <?= lang('App.termsOfService') ?>
                </a>
            </div>
        </div>
    </div>
</footer>
