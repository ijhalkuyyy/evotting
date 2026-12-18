<?= $this->extend('layouts/main') ?>
<?= $this->section('title') ?>Hasil Real-Count<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
    <div>
        <h1 class="ev-page-title">Hasil real-count</h1>
        <p class="text-secondary mb-0"><?= esc($pengaturan['judul_pemilihan']) ?></p>
    </div>
    <div class="small text-secondary text-end">
        <div>Diperbarui otomatis tiap 10 detik</div>
        <div>Terakhir: <span id="diperbarui" class="fw-semibold">-</span></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="ev-card ev-stat ev-stat-accent"><div class="ev-stat-label">Suara masuk</div><div class="ev-stat-value" id="statTotal">0</div></div></div>
    <div class="col-6 col-lg-3"><div class="ev-card ev-stat ev-stat-accent navy"><div class="ev-stat-label">Total pemilih (DPT)</div><div class="ev-stat-value" id="statDpt">0</div></div></div>
    <div class="col-6 col-lg-3"><div class="ev-card ev-stat ev-stat-accent gold"><div class="ev-stat-label">Partisipasi</div><div class="ev-stat-value" id="statPart">0%</div></div></div>
    <div class="col-6 col-lg-3"><div class="ev-card ev-stat ev-stat-accent navy"><div class="ev-stat-label">Belum memilih</div><div class="ev-stat-value" id="statBelum">0</div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="ev-card p-4">
            <h2 class="h6 fw-bold mb-3">Perolehan suara per kandidat</h2>
            <div class="ev-chart-box"><canvas id="chartBar" aria-label="Grafik batang perolehan suara" role="img"></canvas></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="ev-card p-4">
            <h2 class="h6 fw-bold mb-3">Persentase suara</h2>
            <div class="ev-chart-box"><canvas id="chartPie" aria-label="Grafik lingkaran persentase suara" role="img"></canvas></div>
        </div>
    </div>
</div>

<div class="ev-card">
    <div class="ev-card-header"><h2 class="h6 fw-bold mb-0">Rekap suara</h2></div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="text-center" style="width:70px">No.</th>
                    <th>Pasangan calon</th>
                    <th class="text-end">Suara</th>
                    <th style="min-width:200px">Persentase</th>
                </tr>
            </thead>
            <tbody id="rekapBody"></tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
  var WARNA = ['#1f7a5c', '#e9b44c', '#14213d', '#6c8ebf', '#c8553d', '#8a6fbf', '#4f9d9d', '#b0b7c3'];
  var awal = <?= json_encode($ringkasan, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
  var urlData = <?= json_encode(base_url('admin/hasil/data')) ?>;
  var fmt = new Intl.NumberFormat('id-ID');
  var fmtPersen = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 });

  var charts = {};

  function label(k) { return 'No. ' + k.nomor_urut + ' · ' + k.nama_ketua; }

  function bikinChart() {
    charts.bar = new Chart(document.getElementById('chartBar'), {
      type: 'bar',
      data: { labels: [], datasets: [{ label: 'Jumlah suara', data: [], backgroundColor: WARNA, borderRadius: 6 }] },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
      }
    });
    charts.pie = new Chart(document.getElementById('chartPie'), {
      type: 'doughnut',
      data: { labels: [], datasets: [{ data: [], backgroundColor: WARNA, borderWidth: 2, borderColor: '#fff' }] },
      options: {
        responsive: true, maintainAspectRatio: false, cutout: '58%',
        plugins: {
          legend: { position: 'bottom' },
          tooltip: { callbacks: { label: function (c) { return ' ' + c.label + ': ' + fmt.format(c.parsed) + ' suara'; } } }
        }
      }
    });
  }

  function tampil(d) {
    document.getElementById('statTotal').textContent = fmt.format(d.total_suara);
    document.getElementById('statDpt').textContent = fmt.format(d.dpt);
    document.getElementById('statPart').textContent = fmtPersen.format(d.partisipasi) + '%';
    document.getElementById('statBelum').textContent = fmt.format(Math.max(d.dpt - d.sudah, 0));
    document.getElementById('diperbarui').textContent = d.diperbarui;

    var labels = d.kandidat.map(label);
    var suara  = d.kandidat.map(function (k) { return k.jumlah_suara; });
    charts.bar.data.labels = labels; charts.bar.data.datasets[0].data = suara; charts.bar.update();
    charts.pie.data.labels = labels; charts.pie.data.datasets[0].data = suara; charts.pie.update();

    var tb = document.getElementById('rekapBody');
    tb.textContent = '';
    if (!d.kandidat.length) {
      var tr0 = document.createElement('tr'), td0 = document.createElement('td');
      td0.colSpan = 4; td0.className = 'text-center text-secondary py-4'; td0.textContent = 'Belum ada kandidat.';
      tr0.appendChild(td0); tb.appendChild(tr0); return;
    }
    d.kandidat.forEach(function (k, i) {
      var tr = document.createElement('tr');

      var tdNo = document.createElement('td'); tdNo.className = 'text-center fw-bold fs-5'; tdNo.textContent = k.nomor_urut;
      var tdNama = document.createElement('td');
      var n = document.createElement('div'); n.className = 'fw-semibold'; n.textContent = k.nama_ketua;
      var w = document.createElement('div'); w.className = 'small text-secondary'; w.textContent = 'Wakil: ' + k.nama_wakil;
      tdNama.appendChild(n); tdNama.appendChild(w);
      var tdSuara = document.createElement('td'); tdSuara.className = 'text-end fw-semibold'; tdSuara.textContent = fmt.format(k.jumlah_suara);

      var tdPersen = document.createElement('td');
      var teks = document.createElement('div'); teks.className = 'small fw-semibold mb-1'; teks.textContent = fmtPersen.format(k.persentase) + '%';
      var prog = document.createElement('div'); prog.className = 'progress';
      var bar = document.createElement('div'); bar.className = 'progress-bar'; bar.style.width = k.persentase + '%';
      bar.style.backgroundColor = WARNA[i % WARNA.length];
      prog.appendChild(bar); tdPersen.appendChild(teks); tdPersen.appendChild(prog);

      tr.appendChild(tdNo); tr.appendChild(tdNama); tr.appendChild(tdSuara); tr.appendChild(tdPersen);
      tb.appendChild(tr);
    });
  }

  function muat() {
    fetch(urlData, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, credentials: 'same-origin' })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(tampil)
      .catch(function () { /* gagal sementara: tampilan terakhir dipertahankan */ });
  }

  bikinChart();
  tampil(awal);
  setInterval(muat, 10000);
})();
</script>
<?= $this->endSection() ?>
