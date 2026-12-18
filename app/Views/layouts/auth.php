<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> · E-Voting</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="ev-auth-wrap">
    <div class="ev-auth-card">
        <div class="text-center mb-4">
            <img class="ev-brand-logo ev-brand-logo-auth mb-3" src="<?= base_url('assets/img/logo evotting.jpeg') ?>" alt="Logo E-Voting">
            <h1 class="h4 fw-bold mb-1"><?= $this->renderSection('heading') ?></h1>
            <p class="text-secondary mb-0"><?= $this->renderSection('subheading') ?></p>
        </div>

        <?php if ($m = session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2" role="alert"><?= esc($m) ?></div>
        <?php endif; ?>
        <?php if ($m = session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2" role="alert"><?= esc($m) ?></div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
