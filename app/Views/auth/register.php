<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Daftar<?= $this->endSection() ?>
<?= $this->section('heading') ?>Daftar sebagai pemilih<?= $this->endSection() ?>
<?= $this->section('subheading') ?>Akun baru otomatis berperan sebagai pemilih.<?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= base_url('register') ?>" method="post" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="nim_atau_username" class="form-label">NIM / Username</label>
        <input type="text" class="form-control<?= ev_inv('nim_atau_username') ?>" id="nim_atau_username" name="nim_atau_username"
               value="<?= old('nim_atau_username') ?>" autocomplete="username" autofocus>
        <?= ev_err('nim_atau_username') ?>
    </div>
    <div class="mb-3">
        <label for="nama_lengkap" class="form-label">Nama lengkap</label>
        <input type="text" class="form-control<?= ev_inv('nama_lengkap') ?>" id="nama_lengkap" name="nama_lengkap"
               value="<?= old('nama_lengkap') ?>" autocomplete="name">
        <?= ev_err('nama_lengkap') ?>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control<?= ev_inv('password') ?>" id="password" name="password" autocomplete="new-password">
        <div class="form-text">Minimal 6 karakter.</div>
        <?= ev_err('password') ?>
    </div>
    <div class="mb-4">
        <label for="pass_confirm" class="form-label">Ulangi password</label>
        <input type="password" class="form-control<?= ev_inv('pass_confirm') ?>" id="pass_confirm" name="pass_confirm" autocomplete="new-password">
        <?= ev_err('pass_confirm') ?>
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2">Buat akun</button>
</form>
<p class="text-center text-secondary mt-4 mb-0">
    Sudah punya akun? <a href="<?= base_url('login') ?>" class="fw-semibold">Masuk</a>
</p>
<?= $this->endSection() ?>
