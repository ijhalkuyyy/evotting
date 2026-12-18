<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Bilik Suara<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h1 class="ev-page-title"><?= esc($pengaturan['judul_pemilihan']) ?></h1>
    <p class="text-secondary mb-0">Halo, <?= esc(session('nama')) ?>. Pilih satu pasangan calon. Pilihan tidak dapat diubah setelah dikirim.</p>
</div>

<?php if ($terbuka): ?>
    <div class="alert alert-success d-flex align-items-start gap-2" role="status">
        <i class="bi bi-check-circle-fill mt-1"></i>
        <div>
            <strong><?= esc($alasan) ?></strong>
            <div class="small">Ditutup pada <?= ev_tgl($pengaturan['waktu_selesai']) ?>.</div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning d-flex align-items-start gap-2" role="status">
        <i class="bi bi-lock-fill mt-1"></i>
        <div>
            <strong>Voting belum bisa dilakukan.</strong>
            <div class="small"><?= esc($alasan) ?></div>
        </div>
    </div>
<?php endif; ?>

<?php if (empty($kandidat)): ?>
    <div class="ev-card p-5 text-center text-secondary">Belum ada pasangan calon yang terdaftar.</div>
<?php else: ?>
<div class="row g-4">
    <?php foreach ($kandidat as $k): $foto = ev_foto($k['foto']); ?>
        <div class="col-md-6 col-xl-4">
            <article class="ev-ballot">
                <div class="ev-ballot-photo">
                    <?php if ($foto): ?>
                        <img src="<?= esc($foto) ?>" alt="Foto pasangan calon nomor <?= (int) $k['nomor_urut'] ?>">
                    <?php else: ?>
                        <div class="ev-avatar-lg" aria-hidden="true"><?= esc(ev_inisial($k['nama_ketua'])) ?></div>
                    <?php endif; ?>
                    <span class="ev-number" aria-label="Nomor urut <?= (int) $k['nomor_urut'] ?>"><?= (int) $k['nomor_urut'] ?></span>
                </div>
                <div class="ev-ballot-body">
                    <div class="ev-pair"><?= esc($k['nama_ketua']) ?></div>
                    <div class="ev-role mb-2">Calon ketua</div>
                    <div class="ev-pair fs-6"><?= esc($k['nama_wakil']) ?></div>
                    <div class="ev-role">Calon wakil</div>
                </div>
                <div class="ev-ballot-foot">
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detail<?= (int) $k['id'] ?>">Lihat visi &amp; misi</button>
                    <button type="button" class="btn btn-primary btn-pilih"
                            data-id="<?= (int) $k['id'] ?>"
                            data-nomor="<?= (int) $k['nomor_urut'] ?>"
                            data-nama="<?= esc($k['nama_ketua'] . ' & ' . $k['nama_wakil'], 'attr') ?>"
                            <?= $terbuka ? '' : 'disabled' ?>>
                        <?= $terbuka ? 'Pilih nomor ' . (int) $k['nomor_urut'] : 'Voting belum dibuka' ?>
                    </button>
                </div>
            </article>
        </div>

        <!-- Modal detail visi & misi -->
        <div class="modal fade" id="detail<?= (int) $k['id'] ?>" tabindex="-1" aria-labelledby="judulDetail<?= (int) $k['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="judulDetail<?= (int) $k['id'] ?>">Nomor <?= (int) $k['nomor_urut'] ?> · <?= esc($k['nama_ketua']) ?> &amp; <?= esc($k['nama_wakil']) ?></h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-4">
                            <?php if ($foto): ?>
                                <div class="col-md-4"><img src="<?= esc($foto) ?>" alt="" class="img-fluid rounded"></div>
                            <?php endif; ?>
                            <div class="<?= $foto ? 'col-md-8' : 'col-12' ?>">
                                <h3 class="h6 fw-bold">Visi</h3>
                                <p class="ev-prewrap"><?= esc($k['visi']) ?></p>
                                <h3 class="h6 fw-bold">Misi</h3>
                                <p class="ev-prewrap mb-0"><?= esc($k['misi']) ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Modal konfirmasi pilihan -->
<div class="modal fade" id="voteModal" tabindex="-1" aria-labelledby="voteJudul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('voting/pilih') ?>" method="post" class="modal-content" id="formVote">
            <?= csrf_field() ?>
            <input type="hidden" name="kandidat_id" id="voteKandidatId" value="">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="voteJudul">Konfirmasi pilihan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Anda akan memilih:</p>
                <p class="fs-5 fw-bold mb-3"><span id="voteNomor"></span> · <span id="voteNama"></span></p>
                <div class="alert alert-warning small mb-0">Suara hanya bisa diberikan satu kali dan tidak dapat diubah.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Periksa lagi</button>
                <button type="submit" class="btn btn-primary" id="voteSubmit">Ya, kirim suara saya</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var modal = new bootstrap.Modal(document.getElementById('voteModal'));
  document.querySelectorAll('.btn-pilih').forEach(function (b) {
    b.addEventListener('click', function () {
      if (b.disabled) return;
      document.getElementById('voteKandidatId').value = b.dataset.id;
      document.getElementById('voteNomor').textContent = 'Nomor ' + b.dataset.nomor;
      document.getElementById('voteNama').textContent = b.dataset.nama;
      modal.show();
    });
  });
  // Cegah klik ganda saat mengirim suara
  document.getElementById('formVote').addEventListener('submit', function () {
    var s = document.getElementById('voteSubmit');
    s.disabled = true; s.textContent = 'Mengirim…';
  });
});
</script>
<?= $this->endSection() ?>
