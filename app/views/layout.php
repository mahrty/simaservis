<?php
$u = user();
$role = $u['role'] ?? '';
$nav = $nav ?? '';
$menu = [
    ['home',      'Dashboard',    '/',          ['admin', 'teknisi', 'pemilik']],
    ['tiket',     $role === 'teknisi' ? 'Tiket saya' : 'Tiket', '/tiket', ['admin', 'teknisi']],
    ['pelanggan', 'Pelanggan',    '/pelanggan', ['admin']],
    ['parts',     'Suku cadang',  '/parts',     ['admin', 'teknisi']],
    ['laporan',   'Laporan',      '/laporan',   ['admin', 'pemilik']],
    ['users',     'Pengguna',     '/users',     ['admin']],
];
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(($title ?? 'Dashboard') . ' | SIMASERVIS') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="<?= e(asset('app.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg app-nav navbar-dark d-print-none">
  <div class="container-xl">
    <a class="navbar-brand" href="<?= e(url('/')) ?>">SIMASERVIS <small class="d-none d-sm-inline">| <?= e(cfg('usaha.nama')) ?></small></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nv" aria-controls="nv" aria-expanded="false" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nv">
      <ul class="navbar-nav me-auto">
        <?php foreach ($menu as [$k, $label, $href, $roles]): if (!in_array($role, $roles, true)) continue; ?>
          <li class="nav-item"><a class="nav-link <?= $nav === $k ? 'active' : '' ?>" href="<?= e(url($href)) ?>"><?= e($label) ?></a></li>
        <?php endforeach; ?>
        <li class="nav-item"><a class="nav-link" href="<?= e(url('/cek')) ?>" target="_blank" rel="noopener">Cek status (publik)</a></li>
      </ul>
      <div class="dropdown">
        <button class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><?= e($u['nama'] ?? '') ?> <span class="opacity-75">(<?= e($role) ?>)</span></button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?= e(url('/profil')) ?>">Profil &amp; password</a></li>
          <li><form method="post" action="<?= e(url('/logout')) ?>"><?= csrf_field() ?><button class="dropdown-item">Keluar</button></form></li>
        </ul>
      </div>
    </div>
  </div>
</nav>
<main class="container-xl py-4">
  <?= flash_html($flashes) ?>
  <?= $content ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('app.js')) ?>"></script>
</body>
</html>
