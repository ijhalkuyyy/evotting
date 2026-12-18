<?php
$role   = session('role');
$nama   = session('nama');
$uri    = service('uri');
$seg2   = $uri->getTotalSegments() >= 2 ? $uri->getSegment(2) : '';
$aktif  = static fn (string $s) => $seg2 === $s ? ' active' : '';
?>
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
    <?= $this->renderSection('head') ?>
</head>
<body>

<nav class="navbar navbar-expand-lg ev-nav navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= base_url($role === 'admin' ? 'admin' : 'voting') ?>">
            <img class="ev-brand-logo" src="<?= base_url('assets/img/logo evotting.jpeg') ?>" alt="Logo E-Voting">
            <span>E-Voting</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama" aria-controls="navUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navUtama">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <?php if ($role === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link<?= $seg2 === '' ? ' active' : '' ?>" href="<?= base_url('admin') ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link<?= $aktif('kandidat') ?>" href="<?= base_url('admin/kandidat') ?>">Kandidat</a></li>
                    <li class="nav-item"><a class="nav-link<?= $aktif('pemilih') ?>" href="<?= base_url('admin/pemilih') ?>">Pemilih</a></li>
                    <li class="nav-item"><a class="nav-link<?= $aktif('pengaturan') ?>" href="<?= base_url('admin/pengaturan') ?>">Pengaturan</a></li>
                    <li class="nav-item"><a class="nav-link<?= $aktif('hasil') ?>" href="<?= base_url('admin/hasil') ?>">Hasil suara</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('voting') ?>">Bilik suara</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-3 text-white-50">
                <span class="small"><i class="bi bi-person-circle me-1"></i><?= esc($nama) ?></span>
                <form action="<?= base_url('logout') ?>" method="post" class="m-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-light">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 py-lg-5">
    <?php if ($m = session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i><?= esc($m) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>
    <?php if ($m = session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i><?= esc($m) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<!-- Modal konfirmasi umum (hapus / reset) -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="confirmJudul" data-role="judul">Konfirmasi</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" data-role="pesan"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger" data-role="submit">Ya, lanjutkan</button>
            </div>
        </form>
    </div>
</div>

<footer class="text-center text-secondary small pb-4">
    Sistem E-Voting &copy; <?= date('Y') ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
