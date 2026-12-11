<?php
$edit = $t !== null;
$v = fn($k, $d = '') => old($k, $t[$k] ?? $d);
$action = $edit ? url('/tiket/' . $t['id'] . '/ubah') : url('/tiket');
?>
<h1 class="h4 mb-3"><?= e($title) ?></h1>
<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data" class="needs-validation" novalidate>
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-lg-6">
      <div class="card h-100"><div class="card-header">Pelanggan</div><div class="card-body">
        <?php if ($edit): ?>
          <p class="mb-0"><strong><?= e($t['pelanggan']) ?></strong><br><span class="mono"><?= e($t['no_hp']) ?></span></p>
          <p class="small text-muted mt-2 mb-0">Pelanggan pada tiket tidak dapat diganti. Ubah datanya lewat menu Pelanggan.</p>
        <?php else: ?>
          <div class="mb-3"><label class="form-label" for="pelanggan_id">Pilih pelanggan</label>
            <select class="form-select" id="pelanggan_id" name="pelanggan_id">
              <option value="0" <?= (string)old('pelanggan_id', '0') === '0' ? 'selected' : '' ?>>+ Pelanggan baru</option>
              <?php foreach ($pelanggan as $p): ?><option value="<?= (int)$p['id'] ?>" <?= (string)old('pelanggan_id') === (string)$p['id'] ? 'selected' : '' ?>><?= e($p['nama'] . ' (' . $p['no_hp'] . ')') ?></option><?php endforeach; ?>
            </select></div>
          <div id="pelangganBaru">
            <div class="mb-3"><label class="form-label" for="pl_nama">Nama</label><input class="form-control" id="pl_nama" name="pl_nama" maxlength="100" data-req value="<?= e(old('pl_nama')) ?>"><div class="invalid-feedback">Nama wajib diisi.</div></div>
            <div class="mb-3"><label class="form-label" for="pl_no_hp">No. HP / WhatsApp</label><input class="form-control mono" id="pl_no_hp" name="pl_no_hp" maxlength="20" inputmode="tel" pattern="[0-9+\-\s().]{8,20}" data-req value="<?= e(old('pl_no_hp')) ?>"><div class="invalid-feedback">Isi nomor HP yang valid.</div></div>
            <div class="mb-3"><label class="form-label" for="pl_email">E-mail (opsional)</label><input class="form-control" type="email" id="pl_email" name="pl_email" maxlength="100" value="<?= e(old('pl_email')) ?>"></div>
            <div><label class="form-label" for="pl_alamat">Alamat (opsional)</label><input class="form-control" id="pl_alamat" name="pl_alamat" maxlength="255" value="<?= e(old('pl_alamat')) ?>"></div>
          </div>
        <?php endif; ?>
      </div></div>
    </div>
    <div class="col-lg-6">
      <div class="card h-100"><div class="card-header">Perangkat</div><div class="card-body">
        <div class="row g-3">
          <div class="col-sm-5"><label class="form-label" for="jenis_perangkat">Jenis</label>
            <select class="form-select" id="jenis_perangkat" name="jenis_perangkat" required>
              <?php foreach ($jenis as $j): ?><option <?= $v('jenis_perangkat', 'Laptop') === $j ? 'selected' : '' ?>><?= e($j) ?></option><?php endforeach; ?>
            </select></div>
          <div class="col-sm-7"><label class="form-label" for="merek">Merek / model</label><input class="form-control" id="merek" name="merek" maxlength="100" value="<?= e($v('merek')) ?>" required><div class="invalid-feedback">Merek wajib diisi.</div></div>
          <div class="col-12"><label class="form-label" for="no_seri">Nomor seri (opsional)</label><input class="form-control mono" id="no_seri" name="no_seri" maxlength="100" value="<?= e($v('no_seri')) ?>"></div>
          <div class="col-12"><label class="form-label" for="teknisi_id">Teknisi yang ditugaskan</label>
            <select class="form-select" id="teknisi_id" name="teknisi_id">
              <option value="0">- Belum ditugaskan -</option>
              <?php foreach ($teknisi as $tk): ?><option value="<?= (int)$tk['id'] ?>" <?= (string)$v('teknisi_id') === (string)$tk['id'] ? 'selected' : '' ?>><?= e($tk['nama']) ?></option><?php endforeach; ?>
            </select></div>
        </div>
      </div></div>
    </div>
    <div class="col-12">
      <div class="card"><div class="card-header">Keluhan dan kelengkapan</div><div class="card-body">
        <div class="row g-3">
          <div class="col-md-8"><label class="form-label" for="keluhan">Keluhan pelanggan</label><textarea class="form-control" id="keluhan" name="keluhan" rows="3" maxlength="2000" required><?= e($v('keluhan')) ?></textarea><div class="invalid-feedback">Keluhan wajib diisi.</div></div>
          <div class="col-md-4"><label class="form-label" for="kelengkapan">Kelengkapan yang dibawa</label><textarea class="form-control" id="kelengkapan" name="kelengkapan" rows="3" maxlength="255" placeholder="Adaptor, tas, mouse..."><?= e($v('kelengkapan')) ?></textarea></div>
          <div class="col-12"><label class="form-label" for="foto">Foto unit (JPG/PNG/WEBP, maks. 2 MB)<?= $edit && $t['foto'] ? ' - kosongkan jika tidak diganti' : '' ?></label>
            <input class="form-control" type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" capture="environment">
            <?php if ($edit && $t['foto']): ?><img class="foto-unit mt-2" src="<?= e(url('uploads/' . $t['foto'])) ?>" alt="Foto unit saat ini"><?php endif; ?></div>
        </div>
      </div></div>
    </div>
  </div>
  <div class="mt-3"><button class="btn btn-primary"><?= $edit ? 'Simpan perubahan' : 'Terima unit dan buat tiket' ?></button>
    <a class="btn btn-link" href="<?= e(url($edit ? '/tiket/' . $t['id'] : '/tiket')) ?>">Batal</a></div>
</form>
