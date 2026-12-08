<?php $u = user(); ?>
<h1 class="h4 mb-3">Profil saya</h1>
<div class="row g-3">
  <div class="col-md-5"><div class="card"><div class="card-body">
    <dl class="dl-grid mb-0">
      <dt>Nama</dt><dd><?= e($u['nama']) ?></dd>
      <dt>Username</dt><dd class="mono"><?= e($u['username']) ?></dd>
      <dt>Peran</dt><dd><?= e($u['role']) ?></dd>
    </dl>
  </div></div></div>
  <div class="col-md-7"><div class="card">
    <div class="card-header">Ganti password</div>
    <div class="card-body">
      <form method="post" action="<?= e(url('/profil')) ?>" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="lama">Password lama</label><input class="form-control" type="password" id="lama" name="lama" autocomplete="current-password" required></div>
        <div class="mb-3"><label class="form-label" for="baru">Password baru (min. 8 karakter)</label><input class="form-control" type="password" id="baru" name="baru" minlength="8" autocomplete="new-password" required></div>
        <div class="mb-3"><label class="form-label" for="ulang">Ulangi password baru</label><input class="form-control" type="password" id="ulang" name="ulang" minlength="8" autocomplete="new-password" required></div>
        <button class="btn btn-primary">Simpan password</button>
      </form>
    </div>
  </div></div>
</div>
