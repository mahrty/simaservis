<?php
class PelangganController
{
    public static function index(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $where = '1=1'; $p = [];
        if ($q !== '') { $where = '(p.nama LIKE ? OR p.no_hp LIKE ? OR p.email LIKE ?)'; $p = [like($q), like($q), like($q)]; }
        $pg = paginate("pelanggan p WHERE $where", $p,
            'p.id, p.nama, p.no_hp, p.email, p.alamat, (SELECT COUNT(*) FROM tiket_servis t WHERE t.pelanggan_id = p.id) AS jml_tiket',
            'p.id DESC');
        render('pelanggan/index', ['title' => 'Pelanggan', 'nav' => 'pelanggan', 'pg' => $pg, 'q' => $q]);
    }

    public static function baru(): void
    {
        render('pelanggan/form', ['title' => 'Tambah pelanggan', 'nav' => 'pelanggan', 'r' => null]);
    }

    public static function show($id): void
    {
        $r = self::cari($id);
        $tiket = rows('SELECT id, no_tiket, jenis_perangkat, merek, status, tgl_masuk FROM tiket_servis WHERE pelanggan_id = ? ORDER BY id DESC', [$r['id']]);
        render('pelanggan/show', ['title' => $r['nama'], 'nav' => 'pelanggan', 'r' => $r, 'tiket' => $tiket]);
    }

    public static function edit($id): void
    {
        render('pelanggan/form', ['title' => 'Ubah pelanggan', 'nav' => 'pelanggan', 'r' => self::cari($id)]);
    }

    private static function cari($id): array
    {
        $r = row('SELECT * FROM pelanggan WHERE id = ?', [(int)$id]);
        if (!$r) throw new HttpError('Pelanggan tidak ditemukan.', 404);
        return $r;
    }

    /** Dipakai juga oleh form tiket (pelanggan baru). */
    public static function baca(string $prefix = ''): array
    {
        $d = [
            'nama' => post($prefix . 'nama', 100), 'no_hp' => post($prefix . 'no_hp', 20),
            'email' => post($prefix . 'email', 100), 'alamat' => post($prefix . 'alamat', 255),
        ];
        $err = [];
        if ($d['nama'] === '') $err[] = 'Nama pelanggan wajib diisi.';
        $hp = Cek::hp($d['no_hp']);
        if ($hp === null) $err[] = 'No. HP tidak valid (8-15 digit, boleh diawali +).'; else $d['no_hp'] = $hp;
        if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Format e-mail tidak valid.';
        return [$d, $err];
    }

    public static function simpan(): void
    {
        [$d, $err] = self::baca();
        if ($err) gagal($err, '/pelanggan/baru');
        q('INSERT INTO pelanggan (nama, no_hp, email, alamat, dibuat) VALUES (?, ?, ?, ?, ?)', [$d['nama'], $d['no_hp'], $d['email'] ?: null, $d['alamat'] ?: null, now_str()]);
        flash('success', 'Pelanggan ditambahkan.');
        redirect('/pelanggan');
    }

    public static function ubah($id): void
    {
        $r = self::cari($id);
        [$d, $err] = self::baca();
        if ($err) gagal($err, '/pelanggan/' . $r['id'] . '/edit');
        q('UPDATE pelanggan SET nama = ?, no_hp = ?, email = ?, alamat = ? WHERE id = ?', [$d['nama'], $d['no_hp'], $d['email'] ?: null, $d['alamat'] ?: null, $r['id']]);
        flash('success', 'Data pelanggan diperbarui.');
        redirect('/pelanggan/' . $r['id']);
    }

    public static function hapus($id): void
    {
        $r = self::cari($id);
        try {
            q('DELETE FROM pelanggan WHERE id = ?', [$r['id']]);
            flash('success', 'Pelanggan dihapus.');
        } catch (PDOException $e) {
            flash('warning', 'Pelanggan masih punya tiket servis sehingga tidak bisa dihapus.');
        }
        redirect('/pelanggan');
    }
}
