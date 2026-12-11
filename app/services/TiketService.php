<?php
/* Aturan bisnis tiket servis: penerimaan, nomor tiket, status berurutan, diagnosa.
   Dipakai bersama oleh halaman web dan REST API. Biaya/suku cadang/pembayaran ada di BiayaService. */

final class TiketService
{
    /* ---------- hak akses ---------- */
    public static function aksesUbah(array $t, array $user): void
    {
        if ($user['role'] === 'admin') return;
        if ($user['role'] === 'teknisi' && (int)$t['teknisi_id'] === (int)$user['id']) return;
        throw new HttpError($user['role'] === 'teknisi' ? 'Tiket ini bukan tugas Anda.' : 'Peran Anda tidak boleh mengubah tiket.', 403);
    }
    public static function kunci(int $id): array
    {
        $t = row('SELECT * FROM tiket_servis WHERE id = ? FOR UPDATE', [$id]);
        if (!$t) throw new HttpError('Tiket tidak ditemukan.', 404);
        return $t;
    }

    /* ---------- penerimaan unit ---------- */
    public static function buat(array $d, ?string $foto, array $user): array
    {
        for ($i = 0; $i < 5; $i++) {
            try {
                return tx(function () use ($d, $foto, $user) {
                    $pid = (int)$d['pelanggan_id'];
                    if ($pid === 0) {
                        q('INSERT INTO pelanggan (nama, no_hp, email, alamat, dibuat) VALUES (?, ?, ?, ?, ?)',
                            [$d['nama'], $d['no_hp'], $d['email'] ?: null, $d['alamat'] ?: null, now_str()]);
                        $pid = (int)db()->lastInsertId();
                    }
                    $ymd = date('Ymd');
                    // dibaca di luar snapshot transaksi: unik dijaga index no_tiket + retry
                    $last = val('SELECT no_tiket FROM tiket_servis WHERE no_tiket LIKE ? ORDER BY no_tiket DESC LIMIT 1', ["TFX-$ymd-%"]);
                    $no = NomorTiket::format($ymd, NomorTiket::urutan($last));
                    $now = now_str();
                    q('INSERT INTO tiket_servis (no_tiket, pelanggan_id, teknisi_id, jenis_perangkat, merek, no_seri, keluhan, kelengkapan, foto, status, biaya_jasa, tgl_masuk)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?)',
                        [$no, $pid, $d['teknisi_id'] ?: null, $d['jenis_perangkat'], $d['merek'], $d['no_seri'] ?: null,
                         $d['keluhan'], $d['kelengkapan'] ?: null, $foto, 'Diterima', $now]);
                    $id = (int)db()->lastInsertId();
                    q('INSERT INTO riwayat_status (tiket_id, status, catatan, user_id, waktu) VALUES (?, ?, ?, ?, ?)',
                        [$id, 'Diterima', 'Unit diterima di konter', $user['id'], $now]);
                    return ['id' => $id, 'no_tiket' => $no];
                });
            } catch (PDOException $e) {
                if ((int)($e->errorInfo[1] ?? 0) === 1062) continue;   // nomor tiket bentrok: ulangi
                throw $e;
            }
        }
        throw new HttpError('Gagal membuat nomor tiket, silakan coba lagi.', 500);
    }

    /* ---------- status ---------- */
    public static function terapkan(array $t, string $to, ?string $catatan, array $user): array
    {
        $selesai = $to === 'Selesai - siap diambil' ? now_str() : $t['tgl_selesai'];
        q('UPDATE tiket_servis SET status = ?, tgl_selesai = ? WHERE id = ?', [$to, $selesai, $t['id']]);
        q('INSERT INTO riwayat_status (tiket_id, status, catatan, user_id, waktu) VALUES (?, ?, ?, ?, ?)',
            [$t['id'], $to, $catatan !== '' ? $catatan : null, $user['id'], now_str()]);
        return ['id' => (int)$t['id'], 'no_tiket' => $t['no_tiket'], 'dari' => $t['status'], 'status' => $to];
    }

    public static function ubahStatus(int $id, string $to, ?string $catatan, array $user): array
    {
        $label = StatusFlow::normalize($to);
        if (!$label) throw new HttpError('Status tidak dikenal. Pilihan: ' . implode(', ', array_keys(StatusFlow::LABEL)) . '.', 422);
        return tx(function () use ($id, $label, $catatan, $user) {
            $t = self::kunci($id);
            self::aksesUbah($t, $user);
            if (!StatusFlow::roleCan($user['role'], $label)) {
                throw new HttpError('Peran Anda tidak boleh mengubah ke status "' . $label . '".', 403);
            }
            if (!StatusFlow::allowed($t['status'], $label)) {
                $n = StatusFlow::next($t['status']);
                throw new HttpError('Alur status tidak valid: ' . $t['status'] . ' ke ' . $label . '. '
                    . ($n ? 'Tahap berikutnya adalah "' . $n . '" (atau Dibatalkan).' : 'Tiket sudah berstatus final.'), 422);
            }
            if ($label === 'Diambil' && !val('SELECT 1 FROM pembayaran WHERE tiket_id = ?', [$id])) {
                throw new HttpError('Catat pembayaran terlebih dahulu sebelum unit diserahkan.', 422);
            }
            return self::terapkan($t, $label, $catatan, $user);
        });
    }

    /* ---------- diagnosa & biaya jasa ---------- */
    public static function simpanDiagnosa(int $id, string $diagnosa, int $jasa, array $user): void
    {
        if ($jasa < 0 || $jasa > 100000000) throw new HttpError('Biaya jasa tidak valid.', 422);
        tx(function () use ($id, $diagnosa, $jasa, $user) {
            $t = self::kunci($id);
            self::aksesUbah($t, $user);
            if (!StatusFlow::editBoleh($t['status'])) throw new HttpError('Diagnosa dan biaya tidak bisa diubah pada status "' . $t['status'] . '".', 422);
            q('UPDATE tiket_servis SET diagnosa = ?, biaya_jasa = ? WHERE id = ?', [$diagnosa !== '' ? $diagnosa : null, $jasa, $id]);
        });
    }
}
