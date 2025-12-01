<!DOCTYPE html>
<html lang="<?= $locale ?? 'en' ?>" dir="<?= isset($locale) && in_array($locale, ['ar', 'he', 'fa', 'ur']) ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= lang('App.404Title') ?></title>

    <?php $isRtl = isset($locale) && in_array($locale, ['ar', 'he', 'fa', 'ur']); ?>

    <?php if ($isRtl): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;600&display=swap" rel="stylesheet">
    <?php else: ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <?php endif; ?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: <?= $isRtl ? "'Noto Sans Arabic'" : "'Inter'" ?>, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8fafc;
        }
    </style>
</head>
<body>
    <div class="container text-center py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="error-icon text-primary mb-4">
                    <i class="bi bi-exclamation-triangle" style="font-size: 5rem;"></i>
                </div>
                <h1 class="display-1 fw-bold text-primary">404</h1>
                <h2 class="mb-3"><?= lang('App.404Title') ?></h2>
                <p class="text-muted mb-4"><?= lang('App.404Message') ?></p>
                <a href="<?= base_url(($locale ?? 'en') . '/') ?>" class="btn btn-primary btn-lg">
                    <i class="bi bi-house <?= $isRtl ? 'ms-2' : 'me-2' ?>"></i>
                    <?= lang('App.backToHome') ?>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
