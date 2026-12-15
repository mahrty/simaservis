<?php
$v = fn($k, $d = '') => old($k, $r[$k] ?? $d);
$action = $r ? url('/parts/' . $r['id']) : url('/parts');
?>
<h1 class="h4 mb-3"><?= e($title) ?></h1>
<div class="card" style="max-width:640px"><div class="card-body">
<form method="post" action="<?= e($action) ?>" class="needs-validation" novalidate>
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-sm-5"><label class="form-label" for="kode">Kode</label>
      <input class="form-control mono" id="kode" name="kode" maxlength="30" pattern="[A-Za-z0-9\-_.]{2,30}" value="<?= e($v('kode')) ?>" required><div class="invalid-feedback">Kode 2-30 karakter.</div></div>
    <div class="col-sm-7"><label class="form-label" for="kategori">Kategori</label>
      <input class="form-control" id="kategori" name="kategori" maxlength="50" list="kat" value="<?= e($v('kategori')) ?>" required>
      <datalist id="kat"><option>RAM</option><option>SSD</option><option>HDD</option><option>Keyboard</option><option>Adaptor</option><option>Baterai</option><option>Layar</option><option>Printer</option><option>Jaringan</option><option>Lainnya</option></datalist>
      <div class="invalid-feedback">Kategori wajib diisi.</div></div>
    <div class="col-12"><label class="form-label" for="nama">Nama</label>
      <input class="form-control" id="nama" name="nama" maxlength="100" value="<?= e($v('nama')) ?>" required><div class="invalid-feedback">Nama wajib diisi.</div></div>
    <div class="col-4"><label class="form-label" for="stok">Stok</label><input class="form-control" type="number" min="0" id="stok" name="stok" value="<?= e($v('stok', 0)) ?>" required></div>
    <div class="col-4"><label class="form-label" for="stok_minimum">Stok minimum</label><input class="form-control" type="number" min="0" id="stok_minimum" name="stok_minimum" value="<?= e($v('stok_minimum', 3)) ?>" required></div>
    <div class="col-4"><label class="form-label" for="harga">Harga (Rp)</label><input class="form-control" type="number" min="0" step="500" id="harga" name="harga" value="<?= e($v('harga', 0)) ?>" required></div>
  </div>
  <div class="mt-4"><button class="btn btn-primary">Simpan</button> <a class="btn btn-link" href="<?= e(url('/parts')) ?>">Batal</a></div>
</form>
</div></div>
