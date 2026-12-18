<?php
$val = static function (string $f, ?string $dbVal): string {
    $old = old($f, null, false);
    if ($old !== null) {
        return (string) $old;
    }
    return $dbVal ? date('Y-m-d\TH:i', strtotime($dbVal)) : '';
};
$aktifOld = old('judul_pemilihan', null, false) !== null
    ? old('status_aktif', null, false) === 'aktif'
    : $pengaturan['status_aktif'] === 'aktif';
$judulVal = old('judul_pemilihan', null, false) ?? $pengaturan['judul_pemilihan'];
?>
<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Pengaturan Voting<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="ev-page-title mb-4">Pengaturan voting</h1>

<div class="row g-4">
    <div class="col-lg-7">
        <form action="<?= base_url('admin/pengaturan') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="ev-card p-4">
                <div class="mb-3">
                    <label for="judul_pemilihan" class="form-label">Judul pemilihan</label>
                    <input type="text" class="form-control<?= ev_inv('judul_pemilihan') ?>" id="judul_pemilihan" name="judul_pemilihan" value="<?= esc($judulVal) ?>">
                    <?= ev_err('judul_pemilihan') ?>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="waktu_mulai" class="form-label">Waktu mulai</label>
                        <input type="datetime-local" class="form-control<?= ev_inv('waktu_mulai') ?>" id="waktu_mulai" name="waktu_mulai" value="<?= esc($val('waktu_mulai', $pengaturan['waktu_mulai'])) ?>">
                        <?= ev_err('waktu_mulai') ?>
                    </div>
                    <div class="col-md-6">
                        <label for="waktu_selesai" class="form-label">Waktu selesai</label>
                        <input type="datetime-local" class="form-control<?= ev_inv('waktu_selesai') ?>" id="waktu_selesai" name="waktu_selesai" value="<?= esc($val('waktu_selesai', $pengaturan['waktu_selesai'])) ?>">
                        <?= ev_err('waktu_selesai') ?>
                    </div>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="status_aktif" name="status_aktif" value="aktif" <?= $aktifOld ? 'checked' : '' ?>>
                    <label class="form-check-label" for="status_aktif">Aktifkan pemilihan</label>
                    <div class="form-text">Pemilih hanya bisa memilih bila sakelar aktif <strong>dan</strong> waktu sekarang berada di antara waktu mulai dan selesai.</div>
                </div>
                <button type="submit" class="btn btn-primary px-4">Simpan pengaturan</button>
            </div>
        </form>
    </div>

    <div class="col-lg-5">
        <div class="ev-card p-4">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h2 class="h6 fw-bold mb-0">Kondisi saat ini</h2>
                <?php if ($terbuka): ?>
                    <span class="badge text-bg-success">Berlangsung</span>
                <?php else: ?>
                    <span class="badge text-bg-secondary">Tertutup</span>
                <?php endif; ?>
            </div>
            <p class="mb-3"><?= esc($alasan) ?></p>
            <dl class="row small mb-0">
                <dt class="col-5 text-secondary fw-normal">Sakelar</dt>
                <dd class="col-7"><?= $pengaturan['status_aktif'] === 'aktif' ? 'Aktif' : 'Nonaktif' ?></dd>
                <dt class="col-5 text-secondary fw-normal">Mulai</dt>
                <dd class="col-7"><?= ev_tgl($pengaturan['waktu_mulai']) ?></dd>
                <dt class="col-5 text-secondary fw-normal">Selesai</dt>
                <dd class="col-7 mb-0"><?= ev_tgl($pengaturan['waktu_selesai']) ?></dd>
            </dl>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
