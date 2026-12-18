<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Hak Suara Digunakan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="ev-card p-4 p-md-5 text-center">
            <div class="ev-status-icon"><i class="bi bi-check2-circle"></i></div>
            <h1 class="h4 fw-bold mb-2">Anda sudah menggunakan hak suara</h1>
            <p class="text-secondary mb-4">
                Terima kasih telah berpartisipasi dalam <strong><?= esc($pengaturan['judul_pemilihan']) ?></strong>.
                Suara Anda sudah tercatat dan tidak dapat diubah.
            </p>
            <?php if (! empty($waktu_pilih)): ?>
                <div class="small text-secondary border rounded py-2 px-3 d-inline-block">
                    Dicatat pada <?= ev_tgl($waktu_pilih) ?>
                </div>
            <?php endif; ?>
            <div class="mt-4">
                <button type="button" class="btn btn-primary" disabled>Pilih (terkunci)</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
