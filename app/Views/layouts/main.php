<!DOCTYPE html>
<html lang="<?= $locale ?>" dir="<?= $textDirection ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Meta Tags -->
    <title><?= esc($metaTitle ?? lang('App.siteName')) ?></title>
    <meta name="description" content="<?= esc($metaDescription ?? lang('App.siteDescription')) ?>">

    <!-- Hreflang Tags for SEO -->
    <link rel="alternate" hreflang="en" href="<?= switch_locale_url('en') ?>">
    <link rel="alternate" hreflang="ar" href="<?= switch_locale_url('ar') ?>">
    <link rel="alternate" hreflang="x-default" href="<?= switch_locale_url('en') ?>">

    <!-- Canonical URL -->
    <link rel="canonical" href="<?= current_url() ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('images/favicon.ico') ?>">

    <!-- Bootstrap 5 CSS -->
    <?php if ($isRtl): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <?php else: ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- AOS Animation Library -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php if ($isRtl): ?>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php else: ?>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php endif; ?>

    <!-- Custom CSS -->
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('css/animations.css') ?>" rel="stylesheet">
    <?php if ($isRtl): ?>
        <link href="<?= base_url('css/rtl.css') ?>" rel="stylesheet">
    <?php endif; ?>
</head>
<body class="<?= $isRtl ? 'rtl' : 'ltr' ?>">
    <!-- Page Loader -->
    <div id="page-loader" class="page-loader">
        <div class="loader-spinner"></div>
    </div>

    <!-- Header -->
    <?= view('partials/header') ?>

    <!-- Main Content -->
    <main>
        <?= $content ?>
    </main>

    <!-- Footer -->
    <?= view('partials/footer') ?>

    <!-- Back to Top Button -->
    <button id="backToTop" class="back-to-top" aria-label="Back to top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS Animation Library -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    <!-- Custom JS -->
    <script src="<?= base_url('js/main.js') ?>"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50,
            mirror: false
        });
    </script>
</body>
</html>
