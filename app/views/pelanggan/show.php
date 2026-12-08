<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 mb-0"><?= e($r['nama']) ?></h1>
  <div><a class="btn btn-outline-primary" href="<?= e(url('/pelanggan/' . $r['id'] . '/edit')) ?>">Ubah</a>
  <a class="btn btn-link" href="<?= e(url('/pelanggan')) ?>">Kembali</a></div>
</div>
<div class="row g-3">
  <div class="col-md-5"><div class="card"><div class="card-body">
    <dl class="dl-grid mb-0">
      <dt>No. HP</dt><dd class="mono"><?= e($r['no_hp']) ?></dd>
      <dt>E-mail</dt><dd><?= e($r['email'] ?: '-') ?></dd>
      <dt>Alamat</dt><dd><?= e($r['alamat'] ?: '-') ?></dd>
      <dt>Terdaftar</dt><dd><?= e(tgl($r['dibuat'], false)) ?></dd>
    </dl>
  </div></div></div>
  <div class="col-md-7"><div class="card">
    <div class="card-header">Riwayat servis</div>
    <div class="table-responsive"><table class="table table-hover align-middle mb-0">
      <thead><tr><th>Tiket</th><th>Perangkat</th><th>Masuk</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($tiket as $t): ?>
        <tr><td class="mono"><a href="<?= e(url('/tiket/' . $t['id'])) ?>"><?= e($t['no_tiket']) ?></a></td>
        <td><?= e($t['jenis_perangkat'] . ' ' . $t['merek']) ?></td><td><?= e(tgl($t['tgl_masuk'], false)) ?></td><td><?= badge($t['status']) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$tiket): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum pernah servis.</td></tr><?php endif; ?>
      </tbody>
    </table></div>
  </div></div>
</div>
