<?php
$v = fn($k, $d = '') => old($k, $r[$k] ?? $d);
$aktif = $r === null ? true : (bool)$r['aktif'];
if ($GLOBALS['__old']) $aktif = isset($GLOBALS['__old']['aktif']);
$action = $r ? url('/users/' . $r['id']) : url('/users');
$self = $r && (int)$r['id'] === (int)user()['id'];
?>
<h1 class="h4 mb-3"><?= e($title) ?></h1>
<div class="card" style="max-width:640px"><div class="card-body">
<form method="post" action="<?= e($action) ?>" class="needs-validation" novalidate>
  <?= csrf_field() ?>
  <div class="mb-3"><label class="form-label" for="nama">Nama lengkap</label>
    <input class="form-control" id="nama" name="nama" maxlength="100" value="<?= e($v('nama')) ?>" required><div class="invalid-feedback">Nama wajib diisi.</div></div>
  <div class="mb-3"><label class="form-label" for="username">Username</label>
    <input class="form-control mono" id="username" name="username" maxlength="30" pattern="[a-z0-9_.]{3,30}" value="<?= e($v('username')) ?>" required>
    <div class="form-text">3-30 karakter: huruf kecil, angka, titik, garis bawah.</div><div class="invalid-feedback">Format username tidak valid.</div></div>
  <div class="mb-3"><label class="form-label" for="role">Peran</label>
    <select class="form-select" id="role" name="role" <?= $self ? 'disabled' : '' ?> required>
      <?php foreach ($roles as $ro): ?><option value="<?= e($ro) ?>" <?= $v('role', 'teknisi') === $ro ? 'selected' : '' ?>><?= e(ucfirst($ro)) ?></option><?php endforeach; ?>
    </select>
    <?php if ($self): ?><div class="form-text">Peran akun sendiri tidak bisa diubah.</div><?php endif; ?></div>
  <div class="mb-3"><label class="form-label" for="password">Password <?= $r ? '(kosongkan jika tidak diganti)' : '' ?></label>
    <input class="form-control" type="password" id="password" name="password" minlength="8" autocomplete="new-password" <?= $r ? '' : 'required' ?>>
    <div class="form-text">Minimal 8 karakter.</div><div class="invalid-feedback">Password minimal 8 karakter.</div></div>
  <div class="form-check mb-4"><input class="form-check-input" type="checkbox" id="aktif" name="aktif" value="1" <?= $aktif ? 'checked' : '' ?> <?= $self ? 'disabled' : '' ?>>
    <label class="form-check-label" for="aktif">Akun aktif</label></div>
  <button class="btn btn-primary">Simpan</button> <a class="btn btn-link" href="<?= e(url('/users')) ?>">Batal</a>
</form>
</div></div>
