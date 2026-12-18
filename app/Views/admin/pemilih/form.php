<?php
$edit  = $user !== null;
$nilai = static fn (string $f) => old($f, null, false) ?? ($edit ? ($user[$f] ?? '') : '');
?>
<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?><?= esc($judul) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <a href="<?= base_url('admin/pemilih') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Kembali ke data pemilih</a>
    <h1 class="ev-page-title mt-1"><?= esc($judul) ?></h1>
</div>

<form action="<?= esc($action) ?>" method="post" novalidate>
    <?= csrf_field() ?>
    <div class="ev-card p-4" style="max-width:620px">
        <div class="mb-3">
            <label for="nim_atau_username" class="form-label">NIM / Username</label>
            <input type="text" class="form-control<?= ev_inv('nim_atau_username') ?>" id="nim_atau_username" name="nim_atau_username" value="<?= esc($nilai('nim_atau_username')) ?>">
            <?= ev_err('nim_atau_username') ?>
        </div>
        <div class="mb-3">
            <label for="nama_lengkap" class="form-label">Nama lengkap</label>
            <input type="text" class="form-control<?= ev_inv('nama_lengkap') ?>" id="nama_lengkap" name="nama_lengkap" value="<?= esc($nilai('nama_lengkap')) ?>">
            <?= ev_err('nama_lengkap') ?>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label">Password<?= $edit ? ' baru' : '' ?></label>
            <input type="password" class="form-control<?= ev_inv('password') ?>" id="password" name="password" autocomplete="new-password">
            <div class="form-text"><?= $edit ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 6 karakter.' ?></div>
            <?= ev_err('password') ?>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">Simpan</button>
            <a href="<?= base_url('admin/pemilih') ?>" class="btn btn-light">Batal</a>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
