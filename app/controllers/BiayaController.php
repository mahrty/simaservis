<?php
/* Suku cadang terpakai pada tiket, pembayaran + serah terima, dan nota cetak. */
class BiayaController
{
    private static function hasil(callable $fn, int $id): void
    {
        try { $msg = $fn(); flash('success', $msg); }
        catch (HttpError $e) { flash('danger', $e->getMessage()); }
        redirect('/tiket/' . $id);
    }

    public static function part($id): void
    {
        $id = (int)$id;
        self::hasil(function () use ($id) {
            BiayaService::tambahPart($id, (int)post('part_id', 10), (int)post('jumlah', 5), user());
            return 'Suku cadang dicatat, stok berkurang otomatis.';
        }, $id);
    }

    public static function partHapus($id, $pid): void
    {
        $id = (int)$id;
        self::hasil(function () use ($id, $pid) {
            BiayaService::hapusPart($id, (int)$pid, user());
            return 'Pemakaian suku cadang dibatalkan, stok dikembalikan.';
        }, $id);
    }

    public static function bayar($id): void
    {
        $id = (int)$id;
        self::hasil(function () use ($id) {
            BiayaService::bayarDanAmbil($id, post('metode', 20), user());
            return 'Pembayaran dicatat dan unit diserahkan ke pelanggan.';
        }, $id);
    }

    public static function nota($id): void
    {
        $t = TiketController::muat($id, user());
        render('tiket/nota', [
            'title' => 'Nota ' . $t['no_tiket'], 't' => $t, 'bi' => BiayaService::biaya($t),
            'bayar' => row('SELECT * FROM pembayaran WHERE tiket_id = ?', [$t['id']]),
            'cekUrl' => abs_url('/cek/' . $t['no_tiket']),
        ], null);
    }
}
