<?php /* Modul 3: form pembayaran + pakai suku cadang (di-include oleh show.php) */ ?>
    <?php if ($bisaBayar): ?>
    <div class="card mb-3 border-success"><div class="card-header">Pembayaran dan serah terima</div><div class="card-body">
      <form method="post" action="<?= e(url('/tiket/' . $t['id'] . '/bayar')) ?>" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <p>Total yang harus dibayar: <strong><?= e(rupiah($bi['total'])) ?></strong></p>
        <div class="mb-3"><label class="form-label" for="metode">Metode</label>
          <select class="form-select" id="metode" name="metode" required><option>Tunai</option><option>Transfer</option><option>QRIS</option></select></div>
        <button class="btn btn-success" data-confirm="Catat pembayaran dan serahkan unit?">Catat bayar dan serahkan unit</button>
      </form>
    </div></div>
    <?php endif; ?>

    <?php if ($bisaPart): ?>
    <div class="card mb-3"><div class="card-header">Pakai suku cadang</div><div class="card-body">
      <form method="post" action="<?= e(url('/tiket/' . $t['id'] . '/part')) ?>" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label" for="part_id">Suku cadang</label>
          <select class="form-select" id="part_id" name="part_id" required>
            <option value="">- pilih -</option>
            <?php foreach ($parts as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['kode'] . ' - ' . $p['nama'] . ' (stok ' . $p['stok'] . ', ' . rupiah($p['harga']) . ')') ?></option><?php endforeach; ?>
          </select></div>
        <div class="mb-3"><label class="form-label" for="jumlah">Jumlah</label><input class="form-control" type="number" min="1" max="1000" id="jumlah" name="jumlah" value="1" required></div>
        <button class="btn btn-outline-primary">Tambahkan, kurangi stok</button>
      </form>
    </div></div>
    <?php endif; ?>
