<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(($title ?? 'SIMASERVIS') . ' | ' . cfg('usaha.nama')) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="<?= e(asset('app.css')) ?>" rel="stylesheet">
</head>
<body>
<?= $content ?>
<footer class="text-center text-muted small py-4">
  <?= e(cfg('usaha.nama')) ?> &middot; <?= e(cfg('usaha.telp')) ?> &middot; <a href="<?= e(url('/login')) ?>">Login staf</a>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('app.js')) ?>"></script>
</body>
</html>
