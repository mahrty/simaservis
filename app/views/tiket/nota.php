<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="<?= e(asset('app.css')) ?>" rel="stylesheet">
</head>
<body>
<div class="nota">
  <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
    <div>
      <h1 class="h4 mb-1"><?= e(cfg('usaha.nama')) ?></h1>
      <div class="small text-muted"><?= e(cfg('usaha.alamat')) ?><br>Telp/WA <?= e(cfg('usaha.telp')) ?></div>
    </div>
    <div class="text-end">
      <div class="small text-muted">Nota servis</div>
      <div class="no-tiket fs-5"><?= e($t['no_tiket']) ?></div>
      <div class="small"><?= e(tgl($t['tgl_masuk'])) ?></div>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-6"><div class="small text-muted">Pelanggan</div><strong><?= e($t['pelanggan']) ?></strong><br><span class="mono small"><?= e($t['no_hp']) ?></span></div>
    <div class="col-6"><div class="small text-muted">Perangkat</div><strong><?= e($t['jenis_perangkat'] . ' ' . $t['merek']) ?></strong><br><span class="mono small"><?= e($t['no_seri'] ?: '-') ?></span></div>
  </div>
  <div class="mb-3"><div class="small text-muted">Keluhan</div><?= nl2br(e($t['keluhan'])) ?></div>
  <?php if ($t['kelengkapan']): ?><div class="mb-3"><div class="small text-muted">Kelengkapan</div><?= e($t['kelengkapan']) ?></div><?php endif; ?>
  <?php if ($t['diagnosa']): ?><div class="mb-3"><div class="small text-muted">Diagnosa</div><?= nl2br(e($t['diagnosa'])) ?></div><?php endif; ?>

  <table class="table table-sm">
    <thead><tr><th>Item</th><th class="text-end">Jml</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
    <tbody>
      <tr><td>Jasa servis</td><td class="text-end">1</td><td class="text-end"><?= e(rupiah($bi['jasa'])) ?></td><td class="text-end"><?= e(rupiah($bi['jasa'])) ?></td></tr>
      <?php foreach ($bi['parts'] as $p): ?>
      <tr><td><?= e($p['nama']) ?></td><td class="text-end"><?= (int)$p['jumlah'] ?></td><td class="text-end"><?= e(rupiah($p['harga_satuan'])) ?></td><td class="text-end"><?= e(rupiah($p['jumlah'] * $p['harga_satuan'])) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3" class="text-end">TOTAL</th><th class="text-end"><?= e(rupiah($bi['total'])) ?></th></tr></tfoot>
  </table>

  <div class="d-flex justify-content-between align-items-end mt-4">
    <div>
      <div class="small text-muted">Status saat ini</div><strong><?= e($t['status']) ?></strong>
      <?php if ($bayar): ?><div class="small mt-1">Lunas (<?= e($bayar['metode']) ?>) <?= e(tgl($bayar['tgl_bayar'])) ?></div><?php endif; ?>
      <div class="small text-muted mt-3" style="max-width:340px">Cek progres servis kapan saja dengan memindai kode QR atau buka halaman cek status dan masukkan nomor tiket. Bawa nota ini saat mengambil unit.</div>
    </div>
    <div class="text-center">
      <div id="qr"></div>
      <div class="small mono mt-1"><?= e($t['no_tiket']) ?></div>
    </div>
  </div>

  <div class="text-center mt-4 no-print">
    <button class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
    <a class="btn btn-link" href="<?= e(url('/tiket/' . $t['id'])) ?>">Kembali ke tiket</a>
  </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
  (function () {
    var el = document.getElementById('qr');
    if (window.QRCode) new QRCode(el, { text: <?= json_encode($cekUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>, width: 112, height: 112 });
    else el.textContent = <?= json_encode($cekUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  })();
</script>
</body>
</html>
