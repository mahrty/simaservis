<?php
class PartController
{
    public static function index(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $menipis = isset($_GET['menipis']);
        $where = ['1=1']; $p = [];
        if ($q !== '') { $where[] = '(kode LIKE ? OR nama LIKE ? OR kategori LIKE ?)'; array_push($p, like($q), like($q), like($q)); }
        if ($menipis) $where[] = 'stok <= stok_minimum';
        $pg = paginate('suku_cadang WHERE ' . implode(' AND ', $where), $p, '*', 'nama', 20);
        render('parts/index', ['title' => 'Suku cadang', 'nav' => 'parts', 'pg' => $pg, 'q' => $q, 'menipis' => $menipis]);
    }

    public static function baru(): void
    {
        render('parts/form', ['title' => 'Tambah suku cadang', 'nav' => 'parts', 'r' => null]);
    }

    public static function edit($id): void
    {
        render('parts/form', ['title' => 'Ubah suku cadang', 'nav' => 'parts', 'r' => self::cari($id)]);
    }

    private static function cari($id): array
    {
        $r = row('SELECT * FROM suku_cadang WHERE id = ?', [(int)$id]);
        if (!$r) throw new HttpError('Suku cadang tidak ditemukan.', 404);
        return $r;
    }

    private static function baca(?int $id): array
    {
        $d = [
            'kode' => strtoupper(post('kode', 30)), 'nama' => post('nama', 100), 'kategori' => post('kategori', 50),
            'stok' => (int)post('stok', 9), 'stok_minimum' => (int)post('stok_minimum', 9), 'harga' => (int)post('harga', 12),
        ];
        $err = [];
        if (!preg_match('/^[A-Z0-9\-_.]{2,30}$/', $d['kode'])) $err[] = 'Kode 2-30 karakter: huruf, angka, strip.';
        elseif (val('SELECT 1 FROM suku_cadang WHERE kode = ? AND id <> ?', [$d['kode'], $id ?? 0])) $err[] = 'Kode sudah dipakai.';
        if ($d['nama'] === '') $err[] = 'Nama wajib diisi.';
        if ($d['kategori'] === '') $err[] = 'Kategori wajib diisi.';
        if ($d['stok'] < 0 || $d['stok_minimum'] < 0 || $d['harga'] < 0) $err[] = 'Stok, stok minimum, dan harga tidak boleh negatif.';
        return [$d, $err];
    }

    public static function simpan(): void
    {
        [$d, $err] = self::baca(null);
        if ($err) gagal($err, '/parts/baru');
        q('INSERT INTO suku_cadang (kode, nama, kategori, stok, stok_minimum, harga) VALUES (?, ?, ?, ?, ?, ?)',
            [$d['kode'], $d['nama'], $d['kategori'], $d['stok'], $d['stok_minimum'], $d['harga']]);
        flash('success', 'Suku cadang ditambahkan.');
        redirect('/parts');
    }

    public static function ubah($id): void
    {
        $r = self::cari($id);
        [$d, $err] = self::baca((int)$r['id']);
        if ($err) gagal($err, '/parts/' . $r['id'] . '/edit');
        q('UPDATE suku_cadang SET kode = ?, nama = ?, kategori = ?, stok = ?, stok_minimum = ?, harga = ? WHERE id = ?',
            [$d['kode'], $d['nama'], $d['kategori'], $d['stok'], $d['stok_minimum'], $d['harga'], $r['id']]);
        flash('success', 'Suku cadang diperbarui.');
        redirect('/parts');
    }

    public static function hapus($id): void
    {
        $r = self::cari($id);
        try {
            q('DELETE FROM suku_cadang WHERE id = ?', [$r['id']]);
            flash('success', 'Suku cadang dihapus.');
        } catch (PDOException $e) {
            flash('warning', 'Suku cadang sudah pernah dipakai pada tiket sehingga tidak bisa dihapus.');
        }
        redirect('/parts');
    }
}
