<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Data Kandidat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="ev-page-title">Data kandidat</h1>
    <a href="<?= base_url('admin/kandidat/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah kandidat</a>
</div>

<div class="ev-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="text-center" style="width:70px">No.</th>
                    <th>Pasangan calon</th>
                    <th class="d-none d-md-table-cell">Visi</th>
                    <th class="text-end">Suara</th>
                    <th class="text-end" style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($kandidat)): ?>
                <tr><td colspan="5" class="text-center text-secondary py-5">
                    Belum ada kandidat. <a href="<?= base_url('admin/kandidat/tambah') ?>">Tambahkan kandidat pertama.</a>
                </td></tr>
            <?php endif; ?>
            <?php foreach ($kandidat as $k): $foto = ev_foto($k['foto']); ?>
                <tr>
                    <td class="text-center fw-bold fs-5"><?= (int) $k['nomor_urut'] ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <?php if ($foto): ?>
                                <img src="<?= esc($foto) ?>" alt="Foto <?= esc($k['nama_ketua']) ?>" class="ev-thumb">
                            <?php else: ?>
                                <div class="ev-avatar"><?= esc(ev_inisial($k['nama_ketua'])) ?></div>
                            <?php endif; ?>
                            <div>
                                <div class="fw-semibold"><?= esc($k['nama_ketua']) ?></div>
                                <div class="small text-secondary">Wakil: <?= esc($k['nama_wakil']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="d-none d-md-table-cell small text-secondary" style="max-width:320px">
                        <?= esc(mb_strimwidth($k['visi'], 0, 110, '…')) ?>
                    </td>
                    <td class="text-end fw-semibold"><?= (int) $k['jumlah_suara'] ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('admin/kandidat/edit/' . $k['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                data-confirm="Hapus kandidat nomor <?= (int) $k['nomor_urut'] ?> (<?= esc($k['nama_ketua'], 'attr') ?>)? Foto juga akan dihapus."
                                data-title="Hapus kandidat" data-label="Hapus"
                                data-action="<?= base_url('admin/kandidat/hapus/' . $k['id']) ?>"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
