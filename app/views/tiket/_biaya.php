<?php /* Modul 3: kartu rincian biaya pada halaman detail tiket (di-include oleh show.php) */ ?>
    <div class="card mb-3"><div class="card-header">Rincian biaya</div>
      <div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Item</th><th class="text-end">Jml</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th><th></th></tr></thead>
        <tbody>
          <tr><td>Jasa servis</td><td class="text-end">1</td><td class="text-end"><?= e(rupiah($bi['jasa'])) ?></td><td class="text-end"><?= e(rupiah($bi['jasa'])) ?></td><td></td></tr>
          <?php foreach ($bi['parts'] as $p): ?>
          <tr>
            <td><span class="mono small text-muted"><?= e($p['kode']) ?></span> <?= e($p['nama']) ?></td>
            <td class="text-end"><?= (int)$p['jumlah'] ?></td>
            <td class="text-end"><?= e(rupiah($p['harga_satuan'])) ?></td>
            <td class="text-end"><?= e(rupiah($p['jumlah'] * $p['harga_satuan'])) ?></td>
            <td class="text-end"><?php if ($bisaPart): ?>
              <form method="post" action="<?= e(url('/tiket/' . $t['id'] . '/part/' . $p['id'] . '/hapus')) ?>"><?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-danger" data-confirm="Batalkan pemakaian part ini? Stok akan dikembalikan.">Batal</button></form>
            <?php endif; ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot><tr class="table-light"><th colspan="3" class="text-end">Total</th><th class="text-end"><?= e(rupiah($bi['total'])) ?></th><th></th></tr></tfoot>
      </table></div>
      <?php if ($bayar): ?><div class="card-footer">Dibayar <?= e($bayar['metode']) ?> pada <?= e(tgl($bayar['tgl_bayar'])) ?>, <?= e(rupiah($bayar['total'])) ?>.</div><?php endif; ?>
    </div>
