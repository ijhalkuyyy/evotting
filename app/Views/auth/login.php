<?= $this->extend('layouts/auth') ?>

<?= $this->section('title') ?>Masuk<?= $this->endSection() ?>
<?= $this->section('heading') ?>Masuk ke E-Voting<?= $this->endSection() ?>
<?= $this->section('subheading') ?>Gunakan NIM atau username Anda.<?= $this->endSection() ?>

<?= $this->section('content') ?>
<form action="<?= base_url('login') ?>" method="post" novalidate>
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="username" class="form-label">NIM / Username</label>
        <input type="text" class="form-control<?= ev_inv('username') ?>" id="username" name="username"
               value="<?= old('username') ?>" autocomplete="username" autofocus>
        <?= ev_err('username') ?>
    </div>
    <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control<?= ev_inv('password') ?>" id="password" name="password" autocomplete="current-password">
        <?= ev_err('password') ?>
    </div>
    <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
</form>
<p class="text-center text-secondary mt-4 mb-0">
    Belum punya akun? <a href="<?= base_url('register') ?>" class="fw-semibold">Daftar sebagai pemilih</a>
</p>
<?= $this->endSection() ?>
