<?php $admin = user()['role'] === 'admin'; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 mb-0"><?= e($title) ?></h1>
  <?php if ($admin): ?><a class="btn btn-primary" href="<?= e(url('/tiket/baru')) ?>">Terima unit baru</a><?php endif; ?>
</div>
<form class="row g-2 mb-3" method="get">
  <div class="col-12 col-md-4"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="No. tiket, pelanggan, merek, no. seri"></div>
  <div class="col-6 col-md-3">
    <select class="form-select" name="status" aria-label="Status">
      <option value="">Semua status</option>
      <option value="aktif" <?= $st === 'aktif' ? 'selected' : '' ?>>Masih berjalan</option>
      <?php foreach (StatusFlow::LABEL as $l): ?><option <?= $st === $l ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
    </select>
  </div>
  <?php if ($teknisi): ?>
  <div class="col-6 col-md-3">
    <select class="form-select" name="teknisi" aria-label="Teknisi">
      <option value="">Semua teknisi</option>
      <?php foreach ($teknisi as $t): ?><option value="<?= (int)$t['id'] ?>" <?= $tk === (int)$t['id'] ? 'selected' : '' ?>><?= e($t['nama']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <?php endif; ?>
  <div class="col-auto"><button class="btn btn-outline-primary">Terapkan</button></div>
</form>
<div class="card"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>Tiket</th><th>Masuk</th><th>Pelanggan</th><th>Perangkat</th><th>Teknisi</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($pg['rows'] as $r): ?>
      <tr>
        <td class="mono"><a href="<?= e(url('/tiket/' . $r['id'])) ?>"><?= e($r['no_tiket']) ?></a></td>
        <td><?= e(tgl($r['tgl_masuk'], false)) ?></td>
        <td><?= e($r['pelanggan']) ?></td>
        <td><?= e($r['jenis_perangkat'] . ' ' . $r['merek']) ?></td>
        <td><?= e($r['teknisi'] ?: '-') ?></td>
        <td><?= badge($r['status']) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$pg['rows']): ?><tr><td colspan="6" class="text-center text-muted py-4">Tidak ada tiket.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div></div>
<?= pager($pg) ?>
