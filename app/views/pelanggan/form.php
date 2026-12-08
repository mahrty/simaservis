<?php
$v = fn($k, $d = '') => old($k, $r[$k] ?? $d);
$action = $r ? url('/pelanggan/' . $r['id']) : url('/pelanggan');
?>
<h1 class="h4 mb-3"><?= e($title) ?></h1>
<div class="card" style="max-width:640px"><div class="card-body">
<form method="post" action="<?= e($action) ?>" class="needs-validation" novalidate>
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label" for="nama">Nama</label>
    <input class="form-control" id="nama" name="nama" maxlength="100" value="<?= e($v('nama')) ?>" required><div class="invalid-feedback">Nama wajib diisi.</div></div>
  <div class="mb-3"><label class="form-label" for="no_hp">No. HP / WhatsApp</label>
    <input class="form-control mono" id="no_hp" name="no_hp" maxlength="20" inputmode="tel" pattern="[0-9+\-\s().]{8,20}" value="<?= e($v('no_hp')) ?>" required>
    <div class="invalid-feedback">Isi nomor HP yang valid.</div></div>
  <div class="mb-3"><label class="form-label" for="email">E-mail (opsional)</label>
    <input class="form-control" type="email" id="email" name="email" maxlength="100" value="<?= e($v('email')) ?>"><div class="invalid-feedback">Format e-mail tidak valid.</div></div>
  <div class="mb-4"><label class="form-label" for="alamat">Alamat (opsional)</label>
    <textarea class="form-control" id="alamat" name="alamat" rows="2" maxlength="255"><?= e($v('alamat')) ?></textarea></div>
  <button class="btn btn-primary">Simpan</button> <a class="btn btn-link" href="<?= e(url('/pelanggan')) ?>">Batal</a>
</form>
</div></div>
