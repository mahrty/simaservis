<?php $admin = user()['role'] === 'admin'; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 mb-0">Suku cadang</h1>
  <?php if ($admin): ?><a class="btn btn-primary" href="<?= e(url('/parts/baru')) ?>">Tambah suku cadang</a><?php endif; ?>
</div>
<form class="row g-2 mb-3 align-items-center" method="get">
  <div class="col-sm-6 col-md-4"><input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Cari kode, nama, kategori"></div>
  <div class="col-auto"><div class="form-check"><input class="form-check-input" type="checkbox" id="menipis" name="menipis" value="1" <?= $menipis ? 'checked' : '' ?>><label class="form-check-label" for="menipis">Hanya stok menipis</label></div></div>
  <div class="col-auto"><button class="btn btn-outline-primary">Terapkan</button></div>
</form>
<div class="card"><div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th class="text-end">Stok</th><th class="text-end">Min.</th><th class="text-end">Harga</th><?php if ($admin): ?><th class="text-end">Aksi</th><?php endif; ?></tr></thead>
    <tbody>
    <?php foreach ($pg['rows'] as $r): $low = (int)$r['stok'] <= (int)$r['stok_minimum']; ?>
      <tr class="<?= $low ? 'table-warning' : '' ?>">
        <td class="mono"><?= e($r['kode']) ?></td>
        <td><?= e($r['nama']) ?> <?= $low ? '<span class="badge text-bg-danger ms-1">menipis</span>' : '' ?></td>
        <td><?= e($r['kategori']) ?></td>
        <td class="text-end fw-semibold"><?= (int)$r['stok'] ?></td>
        <td class="text-end"><?= (int)$r['stok_minimum'] ?></td>
        <td class="text-end"><?= e(rupiah($r['harga'])) ?></td>
        <?php if ($admin): ?><td class="text-end text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/parts/' . $r['id'] . '/edit')) ?>">Ubah</a>
          <form class="d-inline" method="post" action="<?= e(url('/parts/' . $r['id'] . '/hapus')) ?>">
            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus <?= e($r['nama']) ?>?">Hapus</button>
          </form></td><?php endif; ?>
      </tr>
    <?php endforeach; ?>
    <?php if (!$pg['rows']): ?><tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div></div>
<?= pager($pg) ?>
