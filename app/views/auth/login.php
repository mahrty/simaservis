<div class="container py-5" style="max-width:460px">
  <div class="text-center mb-4">
    <div class="tag"><span class="no-tiket">SIMASERVIS</span></div>
    <p class="text-muted mt-3 mb-0">Sistem Informasi Manajemen Servis Perangkat Komputer<br><?= e(cfg('usaha.nama')) ?></p>
  </div>
  <?= flash_html($flashes) ?>
  <?php if (isset($_GET['out'])): ?><div class="alert alert-info">Anda sudah keluar.</div><?php endif; ?>
  <div class="card"><div class="card-body p-4">
    <form method="post" action="<?= e(url('/login')) ?>" class="needs-validation" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input class="form-control" id="username" name="username" maxlength="50" autocomplete="username" required autofocus>
        <div class="invalid-feedback">Username wajib diisi.</div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
        <div class="invalid-feedback">Password wajib diisi.</div>
      </div>
      <button class="btn btn-primary w-100">Masuk</button>
    </form>
  </div></div>
  <p class="text-center mt-3"><a href="<?= e(url('/cek')) ?>">Pelanggan? Cek status servis tanpa login</a></p>
</div>
