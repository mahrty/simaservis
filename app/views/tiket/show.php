<?php
$admin = user()['role'] === 'admin';
$final = StatusFlow::isFinal($t['status']);
?>
<div class="d-flex flex-wrap justify-content-between align-items-start mb-3 gap-3">
  <div>
    <div class="tag"><span class="no-tiket"><?= e($t['no_tiket']) ?></span></div>
    <span class="ms-2"><?= badge($t['status']) ?></span>
  </div>
  <div class="d-print-none">
    <a class="btn btn-outline-primary" href="<?= e(url('/tiket/' . $t['id'] . '/nota')) ?>" target="_blank" rel="noopener">Cetak nota</a>
    <?php if ($admin && !$final): ?><a class="btn btn-outline-primary" href="<?= e(url('/tiket/' . $t['id'] . '/edit')) ?>">Ubah data</a><?php endif; ?>
    <a class="btn btn-link" href="<?= e(url('/tiket')) ?>">Kembali</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card mb-3"><div class="card-header">Data unit</div><div class="card-body">
      <dl class="dl-grid mb-0">
        <dt>Pelanggan</dt><dd><?= $admin ? '<a href="' . e(url('/pelanggan/' . $t['pelanggan_id'])) . '">' . e($t['pelanggan']) . '</a>' : e($t['pelanggan']) ?> <span class="mono small text-muted">(<?= e($t['no_hp']) ?>)</span></dd>
        <dt>Perangkat</dt><dd><?= e($t['jenis_perangkat'] . ' ' . $t['merek']) ?></dd>
        <dt>No. seri</dt><dd class="mono"><?= e($t['no_seri'] ?: '-') ?></dd>
        <dt>Keluhan</dt><dd><?= nl2br(e($t['keluhan'])) ?></dd>
        <dt>Kelengkapan</dt><dd><?= e($t['kelengkapan'] ?: '-') ?></dd>
        <dt>Teknisi</dt><dd><?= e($t['teknisi'] ?: 'Belum ditugaskan') ?></dd>
        <dt>Masuk</dt><dd><?= e(tgl($t['tgl_masuk'])) ?></dd>
        <dt>Selesai</dt><dd><?= e(tgl($t['tgl_selesai'])) ?></dd>
        <dt>Diagnosa</dt><dd><?= $t['diagnosa'] ? nl2br(e($t['diagnosa'])) : '<span class="text-muted">Belum diisi</span>' ?></dd>
        <?php if ($t['foto']): ?><dt>Foto</dt><dd><a href="<?= e(url('uploads/' . $t['foto'])) ?>" target="_blank" rel="noopener"><img class="foto-unit" src="<?= e(url('uploads/' . $t['foto'])) ?>" alt="Foto unit"></a></dd><?php endif; ?>
      </dl>
    </div></div>

    <?php if (is_file(__DIR__ . '/_biaya.php')) include __DIR__ . '/_biaya.php'; /* modul 3 */ ?>

    <div class="card"><div class="card-header">Riwayat status</div><div class="card-body">
      <ul class="steps">
        <?php foreach ($riwayat as $i => $r): $last = $i === count($riwayat) - 1; ?>
          <li class="done <?= $last ? ($r['status'] === 'Dibatalkan' ? 'cancel' : 'now') : '' ?>">
            <?= e($r['status']) ?>
            <span class="t"><?= e(tgl($r['waktu'])) ?> &middot; <?= e($r['oleh'] ?: '-') ?><?= $r['catatan'] ? ' &middot; ' . e($r['catatan']) : '' ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div></div>
  </div>

  <div class="col-lg-5 d-print-none">
    <?php if ($pilihan): ?>
    <div class="card mb-3"><div class="card-header">Ubah status</div><div class="card-body">
      <form id="fStatus" method="post" action="<?= e(url('/tiket/' . $t['id'] . '/status')) ?>" data-api="<?= e(url('/api/tiket/' . $t['id'] . '/status')) ?>" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <p class="small text-muted">Status sekarang: <strong><?= e($t['status']) ?></strong>. Urutan wajib, tidak boleh loncat.</p>
        <div class="mb-3"><label class="form-label" for="status">Ubah ke</label>
          <select class="form-select" id="status" name="status" required>
            <option value="">- pilih -</option>
            <?php foreach ($pilihan as $p): ?><option><?= e($p) ?></option><?php endforeach; ?>
          </select></div>
        <div class="mb-3"><label class="form-label" for="catatan">Catatan (opsional)</label><input class="form-control" id="catatan" name="catatan" maxlength="500"></div>
        <button class="btn btn-primary" type="submit">Simpan status</button>
      </form>
    </div></div>
    <?php elseif ($final): ?>
      <div class="alert alert-secondary">Tiket sudah berstatus final.</div>
    <?php elseif ($t['status'] === 'Selesai - siap diambil' && !$admin): ?>
      <div class="alert alert-info">Unit siap diambil. Serah terima dan pembayaran dilakukan admin.</div>
    <?php endif; ?>

    <?php if ($bisaDiag): ?>
    <div class="card mb-3"><div class="card-header">Diagnosa dan biaya jasa</div><div class="card-body">
      <form method="post" action="<?= e(url('/tiket/' . $t['id'] . '/diagnosa')) ?>" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="diagnosa">Hasil diagnosa</label><textarea class="form-control" id="diagnosa" name="diagnosa" rows="3" maxlength="2000"><?= e($t['diagnosa']) ?></textarea></div>
        <div class="mb-3"><label class="form-label" for="biaya_jasa">Biaya jasa (Rp)</label><input class="form-control" type="number" min="0" step="1000" id="biaya_jasa" name="biaya_jasa" value="<?= (int)$t['biaya_jasa'] ?>" required></div>
        <button class="btn btn-outline-primary">Simpan</button>
      </form>
    </div></div>
    <?php endif; ?>

    <?php if (is_file(__DIR__ . '/_aksi_biaya.php')) include __DIR__ . '/_aksi_biaya.php'; /* modul 3 */ ?>
  </div>
</div>
