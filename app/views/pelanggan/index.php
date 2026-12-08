<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 mb-0">Pelanggan</h1>
  <a class="btn btn-primary" href="<?= e(url('/pelanggan/baru')) ?>">Tambah pelanggan</a>
</div>
<form class="row g-2 mb-3" method="get">
  <div class="col-sm-6 col-md-4"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari nama, HP, atau e-mail"></div>
  <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
</form>
<div class="card"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>Nama</th><th>No. HP</th><th>E-mail</th><th class="text-center">Tiket</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($pg['rows'] as $r): ?>
      <tr>
        <td><a href="<?= e(url('/pelanggan/' . $r['id'])) ?>"><?= e($r['nama']) ?></a></td>
        <td class="mono"><?= e($r['no_hp']) ?></td>
        <td><?= e($r['email'] ?: '-') ?></td>
        <td class="text-center"><?= (int)$r['jml_tiket'] ?></td>
        <td class="text-end text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/pelanggan/' . $r['id'] . '/edit')) ?>">Ubah</a>
          <form class="d-inline" method="post" action="<?= e(url('/pelanggan/' . $r['id'] . '/hapus')) ?>">
            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus pelanggan <?= e($r['nama']) ?>?">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$pg['rows']): ?><tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div></div>
<?= pager($pg) ?>
