<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-3"><?= lang('App.contactTitle') ?></h1>
                <p class="lead mb-0 opacity-90"><?= lang('App.contactSubtitle') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4"><?= lang('App.sendMessage') ?></h4>

                        <!-- Success Message -->
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>
                                <?= session()->getFlashdata('success') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Error Message -->
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-circle <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>
                                <?= session()->getFlashdata('error') ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Validation Errors -->
                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0 <?= $isRtl ? 'pe-3' : 'ps-3' ?>">
                                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="<?= locale_url('contact/submit') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="row g-3">
                                <!-- Name -->
                                <div class="col-md-6">
                                    <label for="name" class="form-label"><?= lang('App.name') ?> <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= old('name') ?>" placeholder="<?= lang('App.enterName') ?>" required>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label for="email" class="form-label"><?= lang('App.email') ?> <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" placeholder="<?= lang('App.enterEmail') ?>" required>
                                </div>

                                <!-- Phone -->
                                <div class="col-md-6">
                                    <label for="phone" class="form-label"><?= lang('App.phone') ?></label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?= old('phone') ?>" placeholder="<?= lang('App.enterPhone') ?>" dir="ltr">
                                </div>

                                <!-- Subject -->
                                <div class="col-md-6">
                                    <label for="subject" class="form-label"><?= lang('App.subject') ?></label>
                                    <input type="text" class="form-control" id="subject" name="subject" value="<?= old('subject') ?>" placeholder="<?= lang('App.enterSubject') ?>">
                                </div>

                                <!-- Message -->
                                <div class="col-12">
                                    <label for="message" class="form-label"><?= lang('App.message') ?> <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="5" placeholder="<?= lang('App.enterMessage') ?>" required><?= old('message') ?></textarea>
                                </div>

                                <!-- Submit -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-send <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>
                                        <?= lang('App.send') ?>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="fw-bold mb-4"><?= lang('App.contactInfo') ?></h4>

                        <div class="d-flex mb-4">
                            <div class="contact-icon bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="<?= $isRtl ? 'me-3' : 'ms-3' ?>">
                                <h6 class="mb-1"><?= lang('App.address') ?></h6>
                                <p class="text-muted mb-0">
                                    <?= $isRtl ? 'شارع الأعمال 123' : '123 Business Street' ?><br>
                                    <?= $isRtl ? 'المدينة، البلد 12345' : 'City, Country 12345' ?>
                                </p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="contact-icon bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div class="<?= $isRtl ? 'me-3' : 'ms-3' ?>">
                                <h6 class="mb-1"><?= lang('App.phone') ?></h6>
                                <p class="text-muted mb-0" dir="ltr">
                                    +1 234 567 890<br>
                                    +1 234 567 891
                                </p>
                            </div>
                        </div>

                        <div class="d-flex mb-4">
                            <div class="contact-icon bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="<?= $isRtl ? 'me-3' : 'ms-3' ?>">
                                <h6 class="mb-1"><?= lang('App.email') ?></h6>
                                <p class="text-muted mb-0">
                                    info@example.com<br>
                                    support@example.com
                                </p>
                            </div>
                        </div>

                        <div class="d-flex">
                            <div class="contact-icon bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div class="<?= $isRtl ? 'me-3' : 'ms-3' ?>">
                                <h6 class="mb-1"><?= $isRtl ? 'ساعات العمل' : 'Business Hours' ?></h6>
                                <p class="text-muted mb-0">
                                    <?= $isRtl ? 'الأحد - الخميس: 9 ص - 6 م' : 'Mon - Fri: 9 AM - 6 PM' ?><br>
                                    <?= $isRtl ? 'الجمعة - السبت: مغلق' : 'Sat - Sun: Closed' ?>
                                </p>
                            </div>
                        </div>

                        <!-- Social Links -->
                        <hr class="my-4">
                        <h6 class="mb-3"><?= lang('App.followUs') ?></h6>
                        <div class="d-flex gap-2">
                            <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 40px; height: 40px;">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 40px; height: 40px;">
                                <i class="bi bi-twitter-x"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 40px; height: 40px;">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary btn-sm rounded-circle" style="width: 40px; height: 40px;">
                                <i class="bi bi-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section (Placeholder) -->
<section class="bg-light py-5">
    <div class="container">
        <div class="map-placeholder bg-secondary bg-opacity-10 rounded d-flex align-items-center justify-content-center" style="height: 300px;">
            <div class="text-center text-muted">
                <i class="bi bi-geo-alt fs-1 mb-2 d-block"></i>
                <p class="mb-0"><?= $isRtl ? 'خريطة الموقع (أضف Google Maps هنا)' : 'Location Map (Add Google Maps here)' ?></p>
            </div>
        </div>
    </div>
</section>
