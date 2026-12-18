<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
    <div>
        <h1 class="ev-page-title">Dashboard</h1>
        <p class="text-secondary mb-0"><?= esc($pengaturan['judul_pemilihan']) ?></p>
    </div>
    <a href="<?= base_url('admin/hasil') ?>" class="btn btn-primary"><i class="bi bi-bar-chart-line me-1"></i>Lihat hasil suara</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="ev-card ev-stat ev-stat-accent navy">
            <div class="ev-stat-label">Total pemilih (DPT)</div>
            <div class="ev-stat-value"><?= number_format($dpt, 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="ev-card ev-stat ev-stat-accent">
            <div class="ev-stat-label">Sudah memilih</div>
            <div class="ev-stat-value"><?= number_format($sudah, 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="ev-card ev-stat ev-stat-accent gold">
            <div class="ev-stat-label">Belum memilih</div>
            <div class="ev-stat-value"><?= number_format($belum, 0, ',', '.') ?></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="ev-card ev-stat ev-stat-accent navy">
            <div class="ev-stat-label">Jumlah kandidat</div>
            <div class="ev-stat-value"><?= number_format($kandidat, 0, ',', '.') ?></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="ev-card h-100 p-4">
            <h2 class="h6 fw-bold mb-3">Partisipasi pemilih</h2>
            <div class="d-flex justify-content-between small mb-1">
                <span><?= $sudah ?> dari <?= $dpt ?> pemilih</span>
                <span class="fw-semibold"><?= $partisipasi ?>%</span>
            </div>
            <div class="progress" role="progressbar" aria-label="Partisipasi" aria-valuenow="<?= $partisipasi ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar" style="width: <?= $partisipasi ?>%"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="ev-card h-100 p-4">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h2 class="h6 fw-bold mb-0">Status pemilihan</h2>
                <?php if ($terbuka): ?>
                    <span class="badge text-bg-success">Berlangsung</span>
                <?php else: ?>
                    <span class="badge text-bg-secondary">Tertutup</span>
                <?php endif; ?>
            </div>
            <p class="mb-2"><?= esc($alasan) ?></p>
            <dl class="row small mb-3">
                <dt class="col-4 text-secondary fw-normal">Mulai</dt>
                <dd class="col-8 mb-1"><?= ev_tgl($pengaturan['waktu_mulai']) ?></dd>
                <dt class="col-4 text-secondary fw-normal">Selesai</dt>
                <dd class="col-8 mb-0"><?= ev_tgl($pengaturan['waktu_selesai']) ?></dd>
            </dl>
            <a href="<?= base_url('admin/pengaturan') ?>" class="btn btn-outline-primary btn-sm">Atur jadwal</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
