<?php
class TiketController
{
    public const JENIS = ['Laptop', 'PC', 'Printer', 'Jaringan', 'Lainnya'];

    private static function teknisiAktif(): array
    {
        return rows("SELECT id, nama FROM users WHERE role = 'teknisi' AND aktif = 1 ORDER BY nama");
    }

    /** Muat tiket + cek hak lihat (teknisi hanya tiketnya sendiri). */
    public static function muat($id, array $u): array
    {
        $t = row('SELECT t.*, p.nama AS pelanggan, p.no_hp, p.email, p.alamat, tk.nama AS teknisi
                  FROM tiket_servis t JOIN pelanggan p ON p.id = t.pelanggan_id LEFT JOIN users tk ON tk.id = t.teknisi_id
                  WHERE t.id = ?', [(int)$id]);
        if (!$t) throw new HttpError('Tiket tidak ditemukan.', 404);
        if ($u['role'] === 'teknisi' && (int)$t['teknisi_id'] !== (int)$u['id']) throw new HttpError('Tiket ini bukan tugas Anda.', 403);
        return $t;
    }

    public static function index(): void
    {
        $u = user();
        $q = trim((string)($_GET['q'] ?? ''));
        $st = trim((string)($_GET['status'] ?? ''));
        $tk = (int)($_GET['teknisi'] ?? 0);
        $where = ['1=1']; $p = [];
        if ($u['role'] === 'teknisi') { $where[] = 't.teknisi_id = ?'; $p[] = (int)$u['id']; }
        elseif ($tk > 0) { $where[] = 't.teknisi_id = ?'; $p[] = $tk; }
        if ($q !== '') {
            $where[] = '(t.no_tiket LIKE ? OR p.nama LIKE ? OR t.merek LIKE ? OR t.no_seri LIKE ?)';
            array_push($p, like($q), like($q), like($q), like($q));
        }
        if ($st === 'aktif') $where[] = "t.status NOT IN ('Diambil','Dibatalkan')";
        elseif (in_array($st, StatusFlow::LABEL, true)) { $where[] = 't.status = ?'; $p[] = $st; }
        $from = 'tiket_servis t JOIN pelanggan p ON p.id = t.pelanggan_id LEFT JOIN users tk ON tk.id = t.teknisi_id WHERE ' . implode(' AND ', $where);
        $pg = paginate($from, $p, 't.id, t.no_tiket, t.jenis_perangkat, t.merek, t.status, t.tgl_masuk, p.nama AS pelanggan, tk.nama AS teknisi', 't.id DESC');
        render('tiket/index', [
            'title' => $u['role'] === 'teknisi' ? 'Tiket saya' : 'Tiket servis', 'nav' => 'tiket', 'pg' => $pg,
            'q' => $q, 'st' => $st, 'tk' => $tk, 'teknisi' => $u['role'] === 'admin' ? self::teknisiAktif() : [],
        ]);
    }

    public static function baru(): void
    {
        render('tiket/form', [
            'title' => 'Terima unit baru', 'nav' => 'tiket', 't' => null, 'jenis' => self::JENIS,
            'teknisi' => self::teknisiAktif(), 'pelanggan' => rows('SELECT id, nama, no_hp FROM pelanggan ORDER BY nama LIMIT 1000'),
        ]);
    }

    public static function edit($id): void
    {
        $t = self::muat($id, user());
        if (StatusFlow::isFinal($t['status'])) throw new HttpError('Tiket berstatus final tidak bisa diubah.', 422);
        render('tiket/form', ['title' => 'Ubah ' . $t['no_tiket'], 'nav' => 'tiket', 't' => $t, 'jenis' => self::JENIS, 'teknisi' => self::teknisiAktif(), 'pelanggan' => []]);
    }

    private static function baca(bool $edit): array
    {
        $d = [
            'pelanggan_id' => (int)post('pelanggan_id', 10),
            'jenis_perangkat' => post('jenis_perangkat', 20), 'merek' => post('merek', 100), 'no_seri' => post('no_seri', 100),
            'keluhan' => post('keluhan', 2000), 'kelengkapan' => post('kelengkapan', 255), 'teknisi_id' => (int)post('teknisi_id', 10),
        ];
        $err = [];
        if (!$edit) {
            if ($d['pelanggan_id'] === 0) {
                [$pl, $e2] = PelangganController::baca('pl_');
                $err = array_merge($err, $e2);
                $d += $pl;
            } elseif (!val('SELECT 1 FROM pelanggan WHERE id = ?', [$d['pelanggan_id']])) {
                $err[] = 'Pelanggan tidak ditemukan.';
            }
        }
        if (!in_array($d['jenis_perangkat'], self::JENIS, true)) $err[] = 'Jenis perangkat tidak valid.';
        if ($d['merek'] === '') $err[] = 'Merek wajib diisi.';
        if ($d['keluhan'] === '') $err[] = 'Keluhan wajib diisi.';
        if ($d['teknisi_id'] > 0 && !val("SELECT 1 FROM users WHERE id = ? AND role = 'teknisi' AND aktif = 1", [$d['teknisi_id']])) $err[] = 'Teknisi tidak valid.';
        return [$d, $err];
    }

    public static function simpan(): void
    {
        [$d, $err] = self::baca(false);
        $foto = null;
        if (!$err) {
            try { $foto = simpan_foto($_FILES['foto'] ?? null); }
            catch (HttpError $e) { $err[] = $e->getMessage(); }
        }
        if ($err) gagal($err, '/tiket/baru');
        try {
            $r = TiketService::buat($d, $foto, user());
        } catch (Throwable $e) {
            hapus_foto($foto);
            throw $e;
        }
        flash('success', 'Unit diterima. Nomor tiket: ' . $r['no_tiket']);
        redirect('/tiket/' . $r['id']);
    }

    public static function ubah($id): void
    {
        $t = self::muat($id, user());
        if (StatusFlow::isFinal($t['status'])) throw new HttpError('Tiket berstatus final tidak bisa diubah.', 422);
        [$d, $err] = self::baca(true);
        $foto = null;
        if (!$err) {
            try { $foto = simpan_foto($_FILES['foto'] ?? null); }
            catch (HttpError $e) { $err[] = $e->getMessage(); }
        }
        if ($err) gagal($err, '/tiket/' . $t['id'] . '/edit');
        q('UPDATE tiket_servis SET jenis_perangkat = ?, merek = ?, no_seri = ?, keluhan = ?, kelengkapan = ?, teknisi_id = ?, foto = ? WHERE id = ?',
            [$d['jenis_perangkat'], $d['merek'], $d['no_seri'] ?: null, $d['keluhan'], $d['kelengkapan'] ?: null, $d['teknisi_id'] ?: null, $foto ?: $t['foto'], $t['id']]);
        if ($foto) hapus_foto($t['foto']);
        flash('success', 'Data tiket diperbarui.');
        redirect('/tiket/' . $t['id']);
    }

    public static function show($id): void
    {
        $u = user();
        $t = self::muat($id, $u);
        $punya = $u['role'] === 'admin' || (int)$t['teknisi_id'] === (int)$u['id'];
        // Biaya, pembayaran, dan suku cadang ditangani BiayaService (modul 3); aman bila belum ada.
        $biaya = class_exists('BiayaService') ? BiayaService::konteks($t, $u) : [
            'bi' => ['parts' => [], 'jasa' => (int)$t['biaya_jasa'], 'part_total' => 0, 'total' => (int)$t['biaya_jasa']],
            'bayar' => null, 'bisaPart' => false, 'bisaBayar' => false, 'parts' => [],
        ];
        $riwayat = rows('SELECT r.status, r.catatan, r.waktu, us.nama AS oleh FROM riwayat_status r LEFT JOIN users us ON us.id = r.user_id WHERE r.tiket_id = ? ORDER BY r.waktu, r.id', [$t['id']]);
        render('tiket/show', [
            'title' => $t['no_tiket'], 'nav' => 'tiket', 't' => $t, 'riwayat' => $riwayat,
            'pilihan' => $punya ? StatusFlow::choices($t['status'], $u['role']) : [],
            'bisaDiag' => $punya && StatusFlow::editBoleh($t['status']),
        ] + $biaya);
    }

    private static function hasil(callable $fn, int $id): void
    {
        try { $msg = $fn(); flash('success', $msg); }
        catch (HttpError $e) { flash('danger', $e->getMessage()); }
        redirect('/tiket/' . $id);
    }

    /** Fallback tanpa JavaScript; tombol di halaman memakai REST API (lihat assets/app.js). */
    public static function status($id): void
    {
        $id = (int)$id;
        self::hasil(function () use ($id) {
            $r = TiketService::ubahStatus($id, post('status', 40), post('catatan', 500), user());
            return 'Status diubah menjadi "' . $r['status'] . '".';
        }, $id);
    }

    public static function diagnosa($id): void
    {
        $id = (int)$id;
        self::hasil(function () use ($id) {
            TiketService::simpanDiagnosa($id, post('diagnosa', 2000), (int)preg_replace('/\D/', '', post('biaya_jasa', 12)), user());
            return 'Diagnosa dan biaya jasa disimpan.';
        }, $id);
    }
}
