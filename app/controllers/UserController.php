<?php
class UserController
{
    private const ROLES = ['admin', 'teknisi', 'pemilik'];

    public static function index(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $where = '1=1'; $p = [];
        if ($q !== '') { $where = '(nama LIKE ? OR username LIKE ?)'; $p = [like($q), like($q)]; }
        $pg = paginate("users WHERE $where", $p, 'id, nama, username, role, aktif, dibuat', 'id DESC');
        render('users/index', ['title' => 'Pengguna', 'nav' => 'users', 'pg' => $pg, 'q' => $q]);
    }

    public static function baru(): void
    {
        render('users/form', ['title' => 'Tambah pengguna', 'nav' => 'users', 'r' => null, 'roles' => self::ROLES]);
    }

    public static function edit($id): void
    {
        $r = row('SELECT id, nama, username, role, aktif FROM users WHERE id = ?', [(int)$id]);
        if (!$r) throw new HttpError('Pengguna tidak ditemukan.', 404);
        render('users/form', ['title' => 'Ubah pengguna', 'nav' => 'users', 'r' => $r, 'roles' => self::ROLES]);
    }

    private static function baca(?int $id): array
    {
        $d = [
            'nama' => post('nama', 100), 'username' => strtolower(post('username', 30)),
            'role' => post('role', 10), 'aktif' => isset($_POST['aktif']) ? 1 : 0,
            'password' => (string)($_POST['password'] ?? ''),
        ];
        if ($id !== null && $id === (int)user()['id']) { $d['role'] = 'admin'; $d['aktif'] = 1; }   // tidak boleh menurunkan/menonaktifkan diri sendiri
        $err = [];
        if ($d['nama'] === '') $err[] = 'Nama wajib diisi.';
        if (!Cek::username($d['username'])) $err[] = 'Username 3-30 karakter: huruf kecil, angka, titik, atau garis bawah.';
        elseif (val('SELECT 1 FROM users WHERE username = ? AND id <> ?', [$d['username'], $id ?? 0])) $err[] = 'Username sudah dipakai.';
        if (!in_array($d['role'], self::ROLES, true)) $err[] = 'Peran tidak valid.';
        if (($id === null || $d['password'] !== '') && strlen($d['password']) < 8) $err[] = 'Password minimal 8 karakter.';
        return [$d, $err];
    }

    public static function simpan(): void
    {
        [$d, $err] = self::baca(null);
        if ($err) gagal($err, '/users/baru');
        q('INSERT INTO users (nama, username, password, role, aktif, dibuat) VALUES (?, ?, ?, ?, ?, ?)',
            [$d['nama'], $d['username'], password_hash($d['password'], PASSWORD_DEFAULT), $d['role'], $d['aktif'], now_str()]);
        flash('success', 'Pengguna ditambahkan.');
        redirect('/users');
    }

    public static function ubah($id): void
    {
        $id = (int)$id;
        if (!row('SELECT id FROM users WHERE id = ?', [$id])) throw new HttpError('Pengguna tidak ditemukan.', 404);
        [$d, $err] = self::baca($id);
        if ($err) gagal($err, "/users/$id/edit");
        q('UPDATE users SET nama = ?, username = ?, role = ?, aktif = ? WHERE id = ?', [$d['nama'], $d['username'], $d['role'], $d['aktif'], $id]);
        if ($d['password'] !== '') q('UPDATE users SET password = ? WHERE id = ?', [password_hash($d['password'], PASSWORD_DEFAULT), $id]);
        if (!$d['aktif']) q('DELETE FROM api_tokens WHERE user_id = ?', [$id]);
        flash('success', 'Pengguna diperbarui.');
        redirect('/users');
    }

    public static function hapus($id): void
    {
        $id = (int)$id;
        if ($id === (int)user()['id']) { flash('danger', 'Anda tidak bisa menghapus akun sendiri.'); redirect('/users'); }
        try {
            q('DELETE FROM users WHERE id = ?', [$id]);
            flash('success', 'Pengguna dihapus.');
        } catch (PDOException $e) {
            flash('warning', 'Pengguna sudah punya riwayat kerja sehingga tidak bisa dihapus. Nonaktifkan saja.');
        }
        redirect('/users');
    }
}
