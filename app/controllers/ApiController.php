<?php
/* REST API JSON. Autentikasi: header "Authorization: Bearer <token>" ATAU session login + token CSRF. */
class ApiController
{
    private static function input(): array
    {
        $raw = file_get_contents('php://input');
        if ($raw !== '' && stripos($_SERVER['CONTENT_TYPE'] ?? '', 'json') !== false) {
            $j = json_decode($raw, true);
            if (!is_array($j)) throw new HttpError('Body JSON tidak valid.', 400);
            return $j;
        }
        return $_POST;
    }

    /** @return array [user, lewatSession] */
    private static function auth(array $in): array
    {
        $tok = bearer_token();
        if ($tok !== null) {
            $u = token_user($tok);
            if (!$u) throw new HttpError('Token tidak valid atau sudah kedaluwarsa.', 401);
            return [$u, false];
        }
        $u = user();
        if (!$u) throw new HttpError('Perlu autentikasi: kirim header "Authorization: Bearer <token>" (token dari POST /api/login).', 401);
        $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($in['_csrf'] ?? null);
        if (!csrf_ok($csrf)) throw new HttpError('Token CSRF tidak valid.', 419);
        return [$u, true];
    }

    public static function login(): void
    {
        $in = self::input();
        $username = strtolower(substr((string)($in['username'] ?? ''), 0, 50));
        $pass = (string)($in['password'] ?? '');
        if (throttle_blocked()) throw new HttpError('Terlalu banyak percobaan login. Coba lagi dalam 15 menit.', 429);
        $u = attempt_login($username, $pass);
        if (!$u) { throttle_fail($username); throw new HttpError('Username atau password salah.', 401); }
        throttle_clear();
        [$t, $exp] = issue_token((int)$u['id']);
        json_out(['ok' => true, 'data' => [
            'token' => $t, 'tipe' => 'Bearer', 'kedaluwarsa' => $exp,
            'user' => ['id' => (int)$u['id'], 'nama' => $u['nama'], 'role' => $u['role']],
        ]]);
    }

    public static function logout(): void
    {
        $tok = bearer_token();
        if ($tok === null) throw new HttpError('Kirim token yang ingin dicabut pada header Authorization.', 401);
        $n = q('DELETE FROM api_tokens WHERE token_hash = ?', [hash('sha256', $tok)])->rowCount();
        if ($n === 0) throw new HttpError('Token tidak ditemukan.', 401);
        json_out(['ok' => true, 'message' => 'Token dicabut.']);
    }

    /** Publik: hanya data yang aman ditampilkan ke pelanggan (tanpa HP, alamat, biaya, catatan internal). */
    public static function tiket($no): void
    {
        $no = strtoupper((string)$no);
        if (!NomorTiket::valid($no)) throw new HttpError('Format nomor tiket tidak valid. Contoh: TFX-20261203-001', 400);
        $t = row('SELECT t.id, t.no_tiket, t.jenis_perangkat, t.merek, t.status, t.tgl_masuk, t.tgl_selesai, p.nama AS pelanggan, u.nama AS teknisi
                  FROM tiket_servis t JOIN pelanggan p ON p.id = t.pelanggan_id LEFT JOIN users u ON u.id = t.teknisi_id WHERE t.no_tiket = ?', [$no]);
        if (!$t) throw new HttpError('Tiket tidak ditemukan.', 404);
        $r = rows('SELECT status, waktu FROM riwayat_status WHERE tiket_id = ? ORDER BY waktu, id', [$t['id']]);
        json_out(['ok' => true, 'data' => [
            'no_tiket' => $t['no_tiket'], 'status' => $t['status'], 'perangkat' => trim($t['jenis_perangkat'] . ' ' . $t['merek']),
            'pelanggan' => Cek::samar($t['pelanggan']), 'teknisi' => $t['teknisi'],
            'tgl_masuk' => $t['tgl_masuk'], 'tgl_selesai' => $t['tgl_selesai'],
            'riwayat' => array_map(fn($x) => ['status' => $x['status'], 'waktu' => $x['waktu']], $r),
        ]]);
    }

    public static function parts(): void
    {
        $q = trim((string)($_GET['q'] ?? ''));
        $where = '1=1'; $p = [];
        if ($q !== '') { $where = '(kode LIKE ? OR nama LIKE ? OR kategori LIKE ?)'; $p = [like($q), like($q), like($q)]; }
        $d = rows("SELECT id, kode, nama, kategori, stok, stok_minimum, harga FROM suku_cadang WHERE $where ORDER BY nama", $p);
        foreach ($d as &$r) {
            foreach (['id', 'stok', 'stok_minimum', 'harga'] as $k) $r[$k] = (int)$r[$k];
            $r['menipis'] = $r['stok'] <= $r['stok_minimum'];
        }
        unset($r);
        json_out(['ok' => true, 'jumlah' => count($d), 'data' => $d]);
    }

    public static function status($id): void
    {
        $in = self::input();
        [$u, $viaSession] = self::auth($in);
        $to = (string)($in['status'] ?? '');
        $cat = isset($in['catatan']) ? mb_substr(trim((string)$in['catatan']), 0, 500) : null;
        $r = TiketService::ubahStatus((int)$id, $to, $cat, $u);
        $msg = 'Status tiket ' . $r['no_tiket'] . ' diubah menjadi "' . $r['status'] . '".';
        if ($viaSession) flash('success', $msg);
        json_out(['ok' => true, 'message' => $msg, 'data' => $r]);
    }
}
