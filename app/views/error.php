<div class="container py-5" style="max-width:640px">
  <div class="card"><div class="card-body p-4 text-center">
    <div class="display-4 mono text-muted"><?= (int)$code ?></div>
    <p class="lead mb-4"><?= e($msg) ?></p>
    <a class="btn btn-primary" href="<?= e(url('/')) ?>">Kembali ke beranda</a>
  </div></div>
</div>
