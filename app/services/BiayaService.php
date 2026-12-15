<?php
/* Aturan bisnis biaya: suku cadang terpakai (stok otomatis), rincian biaya, pembayaran + serah terima. */

final class BiayaService
{
    /* ---------- suku cadang (stok berkurang otomatis) ---------- */
    public static function tambahPart(int $id, int $partId, int $jumlah, array $user): void
    {
        if ($jumlah < 1 || $jumlah > 1000) throw new HttpError('Jumlah harus 1 sampai 1000.', 422);
        tx(function () use ($id, $partId, $jumlah, $user) {
            $t = TiketService::kunci($id);
            TiketService::aksesUbah($t, $user);
            if (!StatusFlow::partsBoleh($t['status'])) {
                throw new HttpError('Suku cadang hanya bisa dicatat saat status Diagnosa sampai Dalam perbaikan.', 422);
            }
            $p = row('SELECT * FROM suku_cadang WHERE id = ? FOR UPDATE', [$partId]);
            if (!$p) throw new HttpError('Suku cadang tidak ditemukan.', 404);
            $st = q('UPDATE suku_cadang SET stok = stok - ? WHERE id = ? AND stok >= ?', [$jumlah, $partId, $jumlah]);
            if ($st->rowCount() !== 1) throw new HttpError('Stok ' . $p['nama'] . ' tidak cukup (sisa ' . (int)$p['stok'] . ').', 422);
            q('INSERT INTO pemakaian_part (tiket_id, part_id, jumlah, harga_satuan) VALUES (?, ?, ?, ?)', [$id, $partId, $jumlah, $p['harga']]);
        });
    }

    public static function hapusPart(int $id, int $pemakaianId, array $user): void
    {
        tx(function () use ($id, $pemakaianId, $user) {
            $t = TiketService::kunci($id);
            TiketService::aksesUbah($t, $user);
            if (!StatusFlow::partsBoleh($t['status'])) throw new HttpError('Pemakaian suku cadang sudah terkunci pada status ini.', 422);
            $pp = row('SELECT * FROM pemakaian_part WHERE id = ? AND tiket_id = ?', [$pemakaianId, $id]);
            if (!$pp) throw new HttpError('Data pemakaian tidak ditemukan.', 404);
            q('UPDATE suku_cadang SET stok = stok + ? WHERE id = ?', [$pp['jumlah'], $pp['part_id']]);   // stok dikembalikan
            q('DELETE FROM pemakaian_part WHERE id = ?', [$pemakaianId]);
        });
    }

    /* ---------- biaya & pembayaran ---------- */
    public static function biaya(array $t): array
    {
        $parts = rows('SELECT pp.id, pp.jumlah, pp.harga_satuan, s.kode, s.nama
                       FROM pemakaian_part pp JOIN suku_cadang s ON s.id = pp.part_id WHERE pp.tiket_id = ? ORDER BY pp.id', [$t['id']]);
        $total = Biaya::total((int)$t['biaya_jasa'], $parts);
        return ['parts' => $parts, 'jasa' => (int)$t['biaya_jasa'], 'part_total' => $total - (int)$t['biaya_jasa'], 'total' => $total];
    }

    /** Catat pembayaran lalu serahkan unit (status Diambil) dalam satu transaksi. */
    public static function bayarDanAmbil(int $id, string $metode, array $user): void
    {
        if ($user['role'] !== 'admin') throw new HttpError('Hanya admin yang boleh mencatat pembayaran.', 403);
        if (!in_array($metode, ['Tunai', 'Transfer', 'QRIS'], true)) throw new HttpError('Metode pembayaran tidak valid.', 422);
        tx(function () use ($id, $metode, $user) {
            $t = TiketService::kunci($id);
            if ($t['status'] !== 'Selesai - siap diambil') throw new HttpError('Pembayaran hanya bisa dicatat saat status "Selesai - siap diambil".', 422);
            if (val('SELECT 1 FROM pembayaran WHERE tiket_id = ?', [$id])) throw new HttpError('Tiket ini sudah dibayar.', 422);
            $b = self::biaya($t);
            q('INSERT INTO pembayaran (tiket_id, total, metode, tgl_bayar, user_id) VALUES (?, ?, ?, ?, ?)', [$id, $b['total'], $metode, now_str(), $user['id']]);
            TiketService::terapkan($t, 'Diambil', 'Dibayar ' . $metode . ' ' . rupiah($b['total']), $user);
        });
    }

    /** Data tambahan untuk halaman detail tiket: rincian biaya, pembayaran, dan hak mencatat part/bayar. */
    public static function konteks(array $t, array $u): array
    {
        $punya = $u['role'] === 'admin' || (int)$t['teknisi_id'] === (int)$u['id'];
        $bayar = row('SELECT * FROM pembayaran WHERE tiket_id = ?', [$t['id']]);
        $bisaPart = $punya && StatusFlow::partsBoleh($t['status']);
        return [
            'bi' => self::biaya($t),
            'bayar' => $bayar,
            'bisaPart' => $bisaPart,
            'bisaBayar' => $u['role'] === 'admin' && $t['status'] === 'Selesai - siap diambil' && !$bayar,
            'parts' => $bisaPart ? rows('SELECT id, kode, nama, stok, harga FROM suku_cadang WHERE stok > 0 ORDER BY nama') : [],
        ];
    }
}
