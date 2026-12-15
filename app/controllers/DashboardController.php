<?php
class DashboardController
{
    public static function index(): void
    {
        $u = user();
        $bulan = date('Y-m-01 00:00:00');

        if ($u['role'] === 'teknisi') {
            $mine = (int)$u['id'];
            $stat = [
                'aktif'   => (int)val("SELECT COUNT(*) FROM tiket_servis WHERE teknisi_id = ? AND status NOT IN ('Diambil','Dibatalkan')", [$mine]),
                'selesai' => (int)val("SELECT COUNT(*) FROM tiket_servis WHERE teknisi_id = ? AND tgl_selesai >= ? AND status IN ('Selesai - siap diambil','Diambil')", [$mine, $bulan]),
                'masuk'   => (int)val('SELECT COUNT(*) FROM tiket_servis WHERE teknisi_id = ? AND tgl_masuk >= ?', [$mine, $bulan]),
            ];
            $tugas = rows("SELECT t.id, t.no_tiket, t.jenis_perangkat, t.merek, t.status, t.tgl_masuk, p.nama pelanggan
                           FROM tiket_servis t JOIN pelanggan p ON p.id = t.pelanggan_id
                           WHERE t.teknisi_id = ? AND t.status NOT IN ('Diambil','Dibatalkan') ORDER BY t.tgl_masuk LIMIT 20", [$mine]);
            render('dashboard/teknisi', ['title' => 'Dashboard', 'nav' => 'home', 'stat' => $stat, 'tugas' => $tugas]);
            return;
        }

        $stat = [
            'masuk'      => (int)val('SELECT COUNT(*) FROM tiket_servis WHERE tgl_masuk >= ?', [$bulan]),
            'selesai'    => (int)val("SELECT COUNT(*) FROM tiket_servis WHERE tgl_selesai >= ? AND status IN ('Selesai - siap diambil','Diambil')", [$bulan]),
            'pendapatan' => (int)val('SELECT COALESCE(SUM(total), 0) FROM pembayaran WHERE tgl_bayar >= ?', [$bulan]),
            'aktif'      => (int)val("SELECT COUNT(*) FROM tiket_servis WHERE status NOT IN ('Diambil','Dibatalkan')"),
        ];
        $menipis = rows('SELECT id, kode, nama, stok, stok_minimum FROM suku_cadang WHERE stok <= stok_minimum ORDER BY (stok - stok_minimum), nama LIMIT 10');
        $perStatus = rows('SELECT status, COUNT(*) n FROM tiket_servis GROUP BY status');
        $awal = date('Y-m-01', strtotime('-5 months'));
        $pend = rows("SELECT DATE_FORMAT(tgl_bayar, '%Y-%m') bln, SUM(total) t FROM pembayaran WHERE tgl_bayar >= ? GROUP BY DATE_FORMAT(tgl_bayar, '%Y-%m')", [$awal . ' 00:00:00']);
        $map = [];
        foreach ($pend as $r) $map[$r['bln']] = (int)$r['t'];
        $bulanLabel = []; $bulanNilai = [];
        for ($i = 5; $i >= 0; $i--) {
            $k = date('Y-m', strtotime(date('Y-m-01') . " -$i months"));
            $bulanLabel[] = date('M y', strtotime($k . '-01'));
            $bulanNilai[] = $map[$k] ?? 0;
        }
        $terbaru = rows('SELECT t.id, t.no_tiket, t.jenis_perangkat, t.merek, t.status, t.tgl_masuk, p.nama pelanggan
                         FROM tiket_servis t JOIN pelanggan p ON p.id = t.pelanggan_id ORDER BY t.id DESC LIMIT 8');
        render('dashboard/index', compact('stat', 'menipis', 'perStatus', 'bulanLabel', 'bulanNilai', 'terbaru') + ['title' => 'Dashboard', 'nav' => 'home']);
    }
}
