<?php
class LaporanController
{
    private static function periode(): array
    {
        $dari = (string)($_GET['dari'] ?? date('Y-m-01'));
        $sampai = (string)($_GET['sampai'] ?? date('Y-m-d'));
        if (!Cek::tanggal($dari)) $dari = date('Y-m-01');
        if (!Cek::tanggal($sampai)) $sampai = date('Y-m-d');
        if ($dari > $sampai) [$dari, $sampai] = [$sampai, $dari];
        return [$dari, $sampai];
    }

    private static function data(string $dari, string $sampai): array
    {
        $a = $dari . ' 00:00:00';
        $b = $sampai . ' 23:59:59';
        $ringkas = [
            'masuk'      => (int)val('SELECT COUNT(*) FROM tiket_servis WHERE tgl_masuk BETWEEN ? AND ?', [$a, $b]),
            'selesai'    => (int)val("SELECT COUNT(*) FROM tiket_servis WHERE tgl_selesai BETWEEN ? AND ? AND status IN ('Selesai - siap diambil','Diambil')", [$a, $b]),
            'dibatalkan' => (int)val("SELECT COUNT(*) FROM tiket_servis WHERE tgl_masuk BETWEEN ? AND ? AND status = 'Dibatalkan'", [$a, $b]),
            'pendapatan' => (int)val('SELECT COALESCE(SUM(total), 0) FROM pembayaran WHERE tgl_bayar BETWEEN ? AND ?', [$a, $b]),
        ];
        $bayar = rows('SELECT p.tgl_bayar, p.metode, p.total, t.no_tiket, pl.nama AS pelanggan
                       FROM pembayaran p JOIN tiket_servis t ON t.id = p.tiket_id JOIN pelanggan pl ON pl.id = t.pelanggan_id
                       WHERE p.tgl_bayar BETWEEN ? AND ? ORDER BY p.tgl_bayar', [$a, $b]);
        $tek = rows("SELECT u.id, u.nama, COUNT(t.id) AS jml_tiket,
                            COALESCE(SUM(t.status IN ('Selesai - siap diambil','Diambil')), 0) AS jml_selesai
                     FROM users u LEFT JOIN tiket_servis t ON t.teknisi_id = u.id AND t.tgl_masuk BETWEEN ? AND ?
                     WHERE u.role = 'teknisi' GROUP BY u.id, u.nama ORDER BY u.nama", [$a, $b]);
        $pt = [];
        foreach (rows('SELECT t.teknisi_id, SUM(p.total) AS pend FROM pembayaran p JOIN tiket_servis t ON t.id = p.tiket_id
                       WHERE p.tgl_bayar BETWEEN ? AND ? GROUP BY t.teknisi_id', [$a, $b]) as $r) {
            $pt[(int)$r['teknisi_id']] = (int)$r['pend'];
        }
        foreach ($tek as &$r) { $r['pendapatan'] = $pt[(int)$r['id']] ?? 0; $r['jml_tiket'] = (int)$r['jml_tiket']; $r['jml_selesai'] = (int)$r['jml_selesai']; }
        unset($r);
        return [$ringkas, $bayar, $tek];
    }

    public static function index(): void
    {
        [$dari, $sampai] = self::periode();
        [$ringkas, $bayar, $tek] = self::data($dari, $sampai);
        render('laporan/index', ['title' => 'Laporan', 'nav' => 'laporan', 'dari' => $dari, 'sampai' => $sampai, 'ringkas' => $ringkas, 'bayar' => $bayar, 'tek' => $tek]);
    }

    public static function excel(): void
    {
        [$dari, $sampai] = self::periode();
        [$r, $bayar, $tek] = self::data($dari, $sampai);
        $x = new Xlsx();
        $x->sheet('Ringkasan', [
            ['Laporan ' . cfg('usaha.nama'), ''],
            ['Periode', "$dari s.d. $sampai"],
            ['Unit masuk', $r['masuk']], ['Unit selesai', $r['selesai']], ['Dibatalkan', $r['dibatalkan']], ['Pendapatan (Rp)', $r['pendapatan']],
        ]);
        $rows = [['No. tiket', 'Pelanggan', 'Metode', 'Tanggal bayar', 'Total (Rp)']];
        foreach ($bayar as $b) $rows[] = [$b['no_tiket'], $b['pelanggan'], $b['metode'], $b['tgl_bayar'], (int)$b['total']];
        $x->sheet('Pembayaran', $rows);
        $rows = [['Teknisi', 'Tiket ditugaskan', 'Tiket selesai', 'Pendapatan (Rp)']];
        foreach ($tek as $t) $rows[] = [$t['nama'], $t['jml_tiket'], $t['jml_selesai'], $t['pendapatan']];
        $x->sheet('Per teknisi', $rows);
        $x->output("laporan-$dari-sd-$sampai");
    }
}
