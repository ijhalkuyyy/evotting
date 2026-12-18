/* E-Voting — skrip bersama */
document.addEventListener('DOMContentLoaded', function () {
  // ---------- Modal konfirmasi umum (hapus / reset) ----------
  var modalEl = document.getElementById('confirmModal');
  if (modalEl) {
    var modal = new bootstrap.Modal(modalEl);
    var form  = modalEl.querySelector('form');
    var pesan = modalEl.querySelector('[data-role="pesan"]');
    var judul = modalEl.querySelector('[data-role="judul"]');
    var tombol = modalEl.querySelector('[data-role="submit"]');

    document.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-confirm]');
      if (!btn) return;
      e.preventDefault();
      form.setAttribute('action', btn.getAttribute('data-action'));
      pesan.textContent = btn.getAttribute('data-confirm');
      judul.textContent = btn.getAttribute('data-title') || 'Konfirmasi';
      tombol.textContent = btn.getAttribute('data-label') || 'Ya, lanjutkan';
      tombol.className = 'btn ' + (btn.getAttribute('data-style') || 'btn-danger');
      modal.show();
    });
  }

  // ---------- Pratinjau foto sebelum diunggah ----------
  var inputFoto = document.getElementById('foto');
  var preview   = document.getElementById('fotoPreview');
  if (inputFoto && preview) {
    inputFoto.addEventListener('change', function () {
      var f = inputFoto.files && inputFoto.files[0];
      if (!f) return;
      if (!/^image\//.test(f.type)) { inputFoto.value = ''; return; }
      var reader = new FileReader();
      reader.onload = function (ev) {
        preview.src = ev.target.result;
        preview.classList.remove('d-none');
        var kosong = document.getElementById('fotoKosong');
        if (kosong) kosong.classList.add('d-none');
      };
      reader.readAsDataURL(f);
    });
  }
});
