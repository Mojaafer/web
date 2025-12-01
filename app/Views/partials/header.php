<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand fw-bold text-primary" href="<?= locale_url('/') ?>">
                <i class="bi bi-globe2 me-2"></i><?= lang('App.siteName') ?>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigation -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav <?= $isRtl ? 'me-auto' : 'ms-auto' ?> align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link <?= uri_string() === $locale ? 'active' : '' ?>" href="<?= locale_url('/') ?>">
                            <?= lang('App.home') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(uri_string(), 'about') !== false ? 'active' : '' ?>" href="<?= locale_url('about') ?>">
                            <?= lang('App.about') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(uri_string(), 'services') !== false ? 'active' : '' ?>" href="<?= locale_url('services') ?>">
                            <?= lang('App.services') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos(uri_string(), 'contact') !== false ? 'active' : '' ?>" href="<?= locale_url('contact') ?>">
                            <?= lang('App.contact') ?>
                        </a>
                    </li>

                    <!-- Language Switcher -->
                    <li class="nav-item <?= $isRtl ? 'me-lg-3' : 'ms-lg-3' ?>">
                        <a class="btn btn-outline-primary btn-sm" href="<?= switch_locale_url(other_locale()) ?>">
                            <i class="bi bi-translate me-1"></i>
                            <?= lang('App.switchLanguage') ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- Spacer for fixed navbar -->
<div style="height: 76px;"></div>
