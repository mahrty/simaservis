<h1 class="h4 mb-3">Halo, <?= e(user()['nama']) ?></h1>
<div class="row g-3 mb-4">
  <div class="col-6 col-md-4"><div class="stat warn"><div class="n"><?= (int)$stat['aktif'] ?></div><div class="l">Tiket aktif saya</div></div></div>
  <div class="col-6 col-md-4"><div class="stat"><div class="n"><?= (int)$stat['masuk'] ?></div><div class="l">Ditugaskan bulan ini</div></div></div>
  <div class="col-12 col-md-4"><div class="stat"><div class="n"><?= (int)$stat['selesai'] ?></div><div class="l">Saya selesaikan bulan ini</div></div></div>
</div>
<div class="card">
  <div class="card-header">Tugas yang sedang berjalan</div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead><tr><th>Tiket</th><th>Pelanggan</th><th>Perangkat</th><th>Masuk</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($tugas as $r): ?>
        <tr>
          <td class="mono"><a href="<?= e(url('/tiket/' . $r['id'])) ?>"><?= e($r['no_tiket']) ?></a></td>
          <td><?= e($r['pelanggan']) ?></td>
          <td><?= e($r['jenis_perangkat'] . ' ' . $r['merek']) ?></td>
          <td><?= e(tgl($r['tgl_masuk'], false)) ?></td>
          <td><?= badge($r['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$tugas): ?><tr><td colspan="5" class="text-center text-muted py-4">Tidak ada tugas aktif.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
