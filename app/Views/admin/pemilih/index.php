<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Data Pemilih<?= $this->endSection() ?>

<?= $this->section('head') ?>
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="ev-page-title">Data pemilih (DPT)</h1>
    <a href="<?= base_url('admin/pemilih/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah pemilih</a>
</div>

<div class="ev-card p-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0 w-100" id="tabelPemilih">
            <thead>
                <tr>
                    <th>NIM / Username</th>
                    <th>Nama lengkap</th>
                    <th>Status</th>
                    <th class="text-end no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pemilih as $p): ?>
                <tr>
                    <td><?= esc($p['nim_atau_username']) ?></td>
                    <td><?= esc($p['nama_lengkap']) ?></td>
                    <td>
                        <?php if ((int) $p['status_pilih'] === 1): ?>
                            <span class="badge text-bg-success">Sudah memilih</span>
                        <?php else: ?>
                            <span class="badge text-bg-light border text-secondary">Belum memilih</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('admin/pemilih/edit/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <?php if ((int) $p['status_pilih'] === 1): ?>
                            <button type="button" class="btn btn-sm btn-outline-warning" title="Reset status pilih"
                                    data-confirm="Reset status pilih <?= esc($p['nama_lengkap'], 'attr') ?>? Suaranya akan dihapus dari rekap dan pemilih bisa memilih lagi."
                                    data-title="Reset status pilih" data-label="Reset" data-style="btn-warning"
                                    data-action="<?= base_url('admin/pemilih/reset/' . $p['id']) ?>"><i class="bi bi-arrow-counterclockwise"></i></button>
                        <?php endif; ?>
                        <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                data-confirm="Hapus pemilih <?= esc($p['nama_lengkap'], 'attr') ?>? Suara yang sudah dikirim (jika ada) ikut terhapus."
                                data-title="Hapus pemilih" data-label="Hapus"
                                data-action="<?= base_url('admin/pemilih/hapus/' . $p['id']) ?>"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function () {
  $('#tabelPemilih').DataTable({
    pageLength: 15,
    columnDefs: [{ orderable: false, targets: 'no-sort' }],
    language: {
      search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Menampilkan _START_–_END_ dari _TOTAL_ pemilih',
      infoEmpty: 'Tidak ada data', zeroRecords: 'Pemilih tidak ditemukan', emptyTable: 'Belum ada pemilih terdaftar',
      paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
    }
  });
});
</script>
<?= $this->endSection() ?>
