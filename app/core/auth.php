<?php
/* Session login, throttle percobaan login, dan token API (Bearer) */

function start_session(): void
{
    session_name('SIMASERVIS');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => (base() ?: '/'), 'secure' => is_https(),
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    session_start();
    $GLOBALS['__old'] = $_SESSION['old'] ?? [];
    unset($_SESSION['old']);
}

function user(): ?array
{
    static $u = false;
    if ($u !== false) return $u;
    $u = null;
    if (!empty($_SESSION['uid'])) {
        $r = row('SELECT id, nama, username, role, aktif FROM users WHERE id = ?', [$_SESSION['uid']]);
        if ($r && $r['aktif']) $u = $r; else unset($_SESSION['uid']);
    }
    return $u;
}

function login_user(array $u): void
{
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$u['id'];
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
function logout_user(): void
{
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    session_destroy();
}

function ip(): string { return substr($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', 0, 45); }
function throttle_blocked(): bool
{
    return (int)val('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND waktu > ?', [ip(), date('Y-m-d H:i:s', time() - 900)]) >= 5;
}
function throttle_fail(string $username): void
{
    q('DELETE FROM login_attempts WHERE waktu < ?', [date('Y-m-d H:i:s', time() - 86400)]);
    q('INSERT INTO login_attempts (ip, username, waktu) VALUES (?, ?, ?)', [ip(), substr($username, 0, 50), now_str()]);
}
function throttle_clear(): void { q('DELETE FROM login_attempts WHERE ip = ?', [ip()]); }

function attempt_login(string $username, string $pass): ?array
{
    $u = row('SELECT * FROM users WHERE username = ? AND aktif = 1', [$username]);
    if (!$u) { password_verify($pass, password_hash('dummy', PASSWORD_DEFAULT)); return null; }
    return password_verify($pass, $u['password']) ? $u : null;
}

/* ---------- token API ---------- */
function bearer_token(): ?string
{
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($h === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $k => $v) if (strcasecmp($k, 'Authorization') === 0) $h = $v;
    }
    if (preg_match('/^Bearer\s+(\S+)$/i', $h, $m)) return $m[1];
    $x = $_SERVER['HTTP_X_API_TOKEN'] ?? '';
    return $x !== '' ? $x : null;
}
function token_user(string $token): ?array
{
    $r = row(
        'SELECT u.id, u.nama, u.username, u.role, t.id AS tid FROM api_tokens t JOIN users u ON u.id = t.user_id
         WHERE t.token_hash = ? AND t.expired_at > ? AND u.aktif = 1',
        [hash('sha256', $token), now_str()]
    );
    if ($r) q('UPDATE api_tokens SET last_used = ? WHERE id = ?', [now_str(), $r['tid']]);
    return $r;
}
/** Token mentah hanya dikembalikan sekali; di database disimpan hash SHA-256-nya. */
function issue_token(int $uid): array
{
    $t = bin2hex(random_bytes(32));
    $exp = date('Y-m-d H:i:s', time() + (int)cfg('token_ttl', 86400));
    q('DELETE FROM api_tokens WHERE expired_at < ?', [now_str()]);
    q('INSERT INTO api_tokens (user_id, token_hash, expired_at, dibuat) VALUES (?, ?, ?, ?)', [$uid, hash('sha256', $t), $exp, now_str()]);
    return [$t, $exp];
}
