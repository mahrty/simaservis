<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 mb-0">Laporan <span class="text-muted fs-6"><?= e(tgl($dari, false)) ?> s.d. <?= e(tgl($sampai, false)) ?></span></h1>
  <div class="d-print-none">
    <a class="btn btn-outline-primary" href="<?= e(url('/laporan/excel?' . http_build_query(['dari' => $dari, 'sampai' => $sampai]))) ?>">Ekspor Excel</a>
    <button class="btn btn-primary" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
  </div>
</div>

<form class="row g-2 mb-4 d-print-none" method="get">
  <div class="col-6 col-md-3"><label class="form-label small mb-0" for="dari">Dari</label><input class="form-control" type="date" id="dari" name="dari" value="<?= e($dari) ?>" required></div>
  <div class="col-6 col-md-3"><label class="form-label small mb-0" for="sampai">Sampai</label><input class="form-control" type="date" id="sampai" name="sampai" value="<?= e($sampai) ?>" required></div>
  <div class="col-auto d-flex align-items-end"><button class="btn btn-outline-primary">Tampilkan</button></div>
</form>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="stat"><div class="n"><?= (int)$ringkas['masuk'] ?></div><div class="l">Unit masuk</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat"><div class="n"><?= (int)$ringkas['selesai'] ?></div><div class="l">Unit selesai</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat"><div class="n"><?= (int)$ringkas['dibatalkan'] ?></div><div class="l">Dibatalkan</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat warn"><div class="n"><?= e(rupiah($ringkas['pendapatan'])) ?></div><div class="l">Pendapatan</div></div></div>
</div>

<div class="card mb-4">
  <div class="card-header">Jumlah servis per teknisi</div>
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Teknisi</th><th class="text-end">Tiket ditugaskan</th><th class="text-end">Tiket selesai</th><th class="text-end">Pendapatan</th></tr></thead>
    <tbody>
    <?php foreach ($tek as $t): ?>
      <tr><td><?= e($t['nama']) ?></td><td class="text-end"><?= (int)$t['jml_tiket'] ?></td><td class="text-end"><?= (int)$t['jml_selesai'] ?></td><td class="text-end"><?= e(rupiah($t['pendapatan'])) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$tek): ?><tr><td colspan="4" class="text-center text-muted py-3">Belum ada teknisi.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>

<div class="card">
  <div class="card-header">Rincian pembayaran</div>
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Tanggal</th><th>Tiket</th><th>Pelanggan</th><th>Metode</th><th class="text-end">Total</th></tr></thead>
    <tbody>
    <?php foreach ($bayar as $b): ?>
      <tr><td><?= e(tgl($b['tgl_bayar'])) ?></td><td class="mono"><?= e($b['no_tiket']) ?></td><td><?= e($b['pelanggan']) ?></td><td><?= e($b['metode']) ?></td><td class="text-end"><?= e(rupiah($b['total'])) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$bayar): ?><tr><td colspan="5" class="text-center text-muted py-3">Tidak ada pembayaran pada periode ini.</td></tr><?php endif; ?>
    </tbody>
    <?php if ($bayar): ?><tfoot><tr class="table-light"><th colspan="4" class="text-end">Total pendapatan</th><th class="text-end"><?= e(rupiah($ringkas['pendapatan'])) ?></th></tr></tfoot><?php endif; ?>
  </table></div>
</div>
