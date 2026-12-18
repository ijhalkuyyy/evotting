<?php
$edit  = $kandidat !== null;
$foto  = $edit ? ev_foto($kandidat['foto']) : null;
$nilai = static fn (string $f) => old($f, null, false) ?? ($edit ? ($kandidat[$f] ?? '') : '');
?>
<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?><?= esc($judul) ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <a href="<?= base_url('admin/kandidat') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Kembali ke data kandidat</a>
    <h1 class="ev-page-title mt-1"><?= esc($judul) ?></h1>
</div>

<form action="<?= esc($action) ?>" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="ev-card p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="nomor_urut" class="form-label">Nomor urut</label>
                        <input type="number" min="1" class="form-control<?= ev_inv('nomor_urut') ?>" id="nomor_urut" name="nomor_urut" value="<?= esc($nilai('nomor_urut')) ?>">
                        <?= ev_err('nomor_urut') ?>
                    </div>
                    <div class="col-md-4">
                        <label for="nama_ketua" class="form-label">Calon ketua</label>
                        <input type="text" class="form-control<?= ev_inv('nama_ketua') ?>" id="nama_ketua" name="nama_ketua" value="<?= esc($nilai('nama_ketua')) ?>">
                        <?= ev_err('nama_ketua') ?>
                    </div>
                    <div class="col-md-4">
                        <label for="nama_wakil" class="form-label">Calon wakil</label>
                        <input type="text" class="form-control<?= ev_inv('nama_wakil') ?>" id="nama_wakil" name="nama_wakil" value="<?= esc($nilai('nama_wakil')) ?>">
                        <?= ev_err('nama_wakil') ?>
                    </div>
                    <div class="col-12">
                        <label for="visi" class="form-label">Visi</label>
                        <textarea class="form-control<?= ev_inv('visi') ?>" id="visi" name="visi" rows="3"><?= esc($nilai('visi')) ?></textarea>
                        <?= ev_err('visi') ?>
                    </div>
                    <div class="col-12">
                        <label for="misi" class="form-label">Misi</label>
                        <textarea class="form-control<?= ev_inv('misi') ?>" id="misi" name="misi" rows="7"><?= esc($nilai('misi')) ?></textarea>
                        <div class="form-text">Tulis satu poin per baris.</div>
                        <?= ev_err('misi') ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ev-card p-4">
                <label for="foto" class="form-label">Foto pasangan calon</label>
                <div class="mb-3">
                    <img id="fotoPreview" src="<?= esc($foto ?? '') ?>" alt="Pratinjau foto"
                         class="img-fluid rounded border <?= $foto ? '' : 'd-none' ?>" style="max-height:260px;width:100%;object-fit:cover">
                    <?php if (! $foto): ?>
                        <div id="fotoKosong" class="rounded border bg-light text-secondary text-center py-5 small">Belum ada foto</div>
                    <?php endif; ?>
                </div>
                <input type="file" class="form-control<?= ev_inv('foto') ?>" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.<?= $edit ? ' Kosongkan jika tidak ingin mengganti foto.' : '' ?></div>
                <?= ev_err('foto') ?>

                <?php if ($edit && $foto): ?>
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" value="1" id="hapus_foto" name="hapus_foto">
                        <label class="form-check-label" for="hapus_foto">Hapus foto saat ini</label>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary px-4">Simpan kandidat</button>
        <a href="<?= base_url('admin/kandidat') ?>" class="btn btn-light">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>
