<section class="cek-hero">
  <div class="container" style="max-width:720px">
    <h1 class="h2 mb-2">Cek status servis</h1>
    <p class="mb-4">Masukkan nomor tiket yang tertera di nota untuk melihat progres perbaikan unit Anda di <?= e(cfg('usaha.nama')) ?>.</p>
    <form id="fCek" class="d-flex flex-column flex-sm-row gap-2" novalidate>
      <input id="no" class="form-control form-control-lg mono" placeholder="TFX-20261203-001" maxlength="24" autocomplete="off" autocapitalize="characters" value="<?= e($no) ?>" aria-label="Nomor tiket" required>
      <button class="btn btn-warning btn-lg px-4" type="submit">Cek</button>
    </form>
  </div>
</section>

<div class="container py-4" style="max-width:720px">
  <div id="hasil" aria-live="polite"></div>
  <noscript><div class="alert alert-warning">Aktifkan JavaScript untuk melihat status servis.</div></noscript>
</div>

<script>
(function () {
  var API = <?= json_encode(url('/api/tiket/'), JSON_UNESCAPED_SLASHES) ?>;
  var URUT = ['Diterima', 'Diagnosa', 'Menunggu persetujuan biaya', 'Dalam perbaikan', 'Selesai - siap diambil', 'Diambil'];
  var hasil = document.getElementById('hasil'), inp = document.getElementById('no');

  function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : s; return d.innerHTML; }
  function tgl(s) {
    if (!s) return '';
    var d = new Date(s.replace(' ', 'T'));
    return isNaN(d) ? s : d.toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
  }
  function alertBox(type, msg) { hasil.innerHTML = '<div class="alert alert-' + type + '">' + esc(msg) + '</div>'; }

  function tampil(d) {
    var waktu = {}, batal = false;
    d.riwayat.forEach(function (r) { waktu[r.status] = r.waktu; if (r.status === 'Dibatalkan') batal = true; });
    var posisi = URUT.indexOf(d.status);
    var html = '<div class="card"><div class="card-body p-4">'
      + '<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">'
      + '<div class="tag"><span class="no-tiket">' + esc(d.no_tiket) + '</span></div>'
      + '<span class="badge ' + (batal ? 'text-bg-danger' : (d.status === 'Diambil' ? 'text-bg-dark' : 'text-bg-primary')) + ' fs-6">' + esc(d.status) + '</span></div>'
      + '<dl class="dl-grid mb-4"><dt>Perangkat</dt><dd>' + esc(d.perangkat) + '</dd>'
      + '<dt>Atas nama</dt><dd>' + esc(d.pelanggan) + '</dd>'
      + '<dt>Masuk</dt><dd>' + esc(tgl(d.tgl_masuk)) + '</dd>'
      + (d.tgl_selesai ? '<dt>Selesai</dt><dd>' + esc(tgl(d.tgl_selesai)) + '</dd>' : '') + '</dl>'
      + '<ul class="steps">';
    URUT.forEach(function (s, i) {
      var cls = '';
      if (batal) cls = waktu[s] ? 'done' : '';
      else if (i < posisi) cls = 'done';
      else if (i === posisi) cls = 'done now';
      html += '<li class="' + cls + '">' + esc(s) + '<span class="t">' + (waktu[s] ? esc(tgl(waktu[s])) : '') + '</span></li>';
    });
    if (batal) html += '<li class="done cancel">Dibatalkan<span class="t">' + esc(tgl(waktu['Dibatalkan'])) + '</span></li>';
    html += '</ul>';
    if (d.status === 'Menunggu persetujuan biaya') html += '<div class="alert alert-warning mt-3 mb-0">Teknisi menunggu persetujuan biaya dari Anda. Silakan hubungi <?= e(cfg('usaha.telp')) ?>.</div>';
    if (d.status === 'Selesai - siap diambil') html += '<div class="alert alert-success mt-3 mb-0">Unit sudah selesai. Silakan ambil dengan membawa nota.</div>';
    hasil.innerHTML = html + '</div></div>';
  }

  function cari(no) {
    no = (no || '').trim().toUpperCase();
    if (!no) { alertBox('warning', 'Masukkan nomor tiket terlebih dahulu.'); return; }
    hasil.innerHTML = '<div class="text-center text-muted py-4">Memuat...</div>';
    fetch(API + encodeURIComponent(no), { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (j) { if (j.ok) tampil(j.data); else alertBox('danger', j.message || 'Tiket tidak ditemukan.'); })
      .catch(function () { alertBox('danger', 'Tidak dapat menghubungi server. Coba lagi.'); });
  }

  document.getElementById('fCek').addEventListener('submit', function (e) { e.preventDefault(); cari(inp.value); });
  if (inp.value) cari(inp.value);
})();
</script>
