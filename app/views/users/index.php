<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 mb-0">Pengguna</h1>
  <a class="btn btn-primary" href="<?= e(url('/users/baru')) ?>">Tambah pengguna</a>
</div>
<form class="row g-2 mb-3" method="get">
  <div class="col-sm-6 col-md-4"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari nama atau username"></div>
  <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
</form>
<div class="card"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>Nama</th><th>Username</th><th>Peran</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($pg['rows'] as $r): ?>
      <tr>
        <td><?= e($r['nama']) ?></td>
        <td class="mono"><?= e($r['username']) ?></td>
        <td><?= e($r['role']) ?></td>
        <td><?= $r['aktif'] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></td>
        <td class="text-end text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/users/' . $r['id'] . '/edit')) ?>">Ubah</a>
          <?php if ((int)$r['id'] !== (int)user()['id']): ?>
          <form class="d-inline" method="post" action="<?= e(url('/users/' . $r['id'] . '/hapus')) ?>">
            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus pengguna <?= e($r['nama']) ?>?">Hapus</button>
          </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div></div>
<?= pager($pg) ?>
