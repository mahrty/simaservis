<?php
/* Fungsi bantu umum: escape, URL, flash, CSRF, render view, paginasi, upload foto */

class HttpError extends RuntimeException
{
    public int $status;
    public function __construct(string $message, int $status = 400)
    {
        parent::__construct($message, $status);
        $this->status = $status;
    }
}

function cfg(string $path, $default = null)
{
    $v = $GLOBALS['cfg'] ?? [];
    foreach (explode('.', $path) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) return $default;
        $v = $v[$k];
    }
    return $v;
}

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function base(): string
{
    static $b = null;
    if ($b === null) $b = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    return $b;
}
function url(string $p = ''): string { return base() . '/' . ltrim($p, '/'); }
function asset(string $p): string { return url('assets/' . $p); }
function abs_url(string $p = ''): string
{
    return (is_https() ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url($p);
}
function redirect(string $p)
{
    header('Location: ' . url($p));
    exit;
}
function now_str(): string { return date('Y-m-d H:i:s'); }

/* ---------- flash & old input ---------- */
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function flashes(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }
function flash_html(array $f): string
{
    $o = '';
    foreach ($f as [$t, $m]) {
        $o .= '<div class="alert alert-' . e($t) . ' alert-dismissible fade show d-print-none" role="alert">'
            . nl2br(e($m)) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>';
    }
    return $o;
}
function old(string $k, $d = '') { return $GLOBALS['__old'][$k] ?? $d; }
/** Simpan input lama + pesan error, lalu kembali ke formulir. */
function gagal(array $err, string $back)
{
    $old = $_POST;
    unset($old['password'], $old['_csrf']);
    $_SESSION['old'] = $old;
    flash('danger', implode("\n", $err));
    redirect($back);
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function csrf_ok($t): bool
{
    return is_string($t) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $t);
}

/* ---------- input & format ---------- */
function post(string $k, int $max = 255): string
{
    $v = $_POST[$k] ?? '';
    return is_string($v) ? mb_substr(trim($v), 0, $max) : '';
}
function rupiah($n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function tgl(?string $d, bool $jam = true): string
{
    if (!$d) return '-';
    $t = strtotime($d);
    return $t ? date($jam ? 'd/m/Y H:i' : 'd/m/Y', $t) : '-';
}
function badge(string $s): string
{
    $c = [
        'Diterima' => 'secondary', 'Diagnosa' => 'info', 'Menunggu persetujuan biaya' => 'warning',
        'Dalam perbaikan' => 'primary', 'Selesai - siap diambil' => 'success',
        'Diambil' => 'dark', 'Dibatalkan' => 'danger',
    ][$s] ?? 'secondary';
    return '<span class="badge text-bg-' . $c . '">' . e($s) . '</span>';
}
function json_out(array $d, int $code = 200)
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function like(string $q): string { return '%' . addcslashes($q, '%_\\') . '%'; }

/* ---------- view ---------- */
function render(string $view, array $d = [], $layout = 'layout'): void
{
    $flashes = flashes();
    extract($d, EXTR_SKIP);
    ob_start();
    require ROOT . '/app/views/' . $view . '.php';
    $content = ob_get_clean();
    if ($layout) require ROOT . '/app/views/' . $layout . '.php';
    else echo $content;
}

/* ---------- paginasi ---------- */
function paginate(string $from, array $p, string $select, string $order, int $per = 15): array
{
    $total = (int)val("SELECT COUNT(*) FROM $from", $p);
    $pages = max(1, (int)ceil($total / $per));
    $page = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
    $off = ($page - 1) * $per;
    $rows = rows("SELECT $select FROM $from ORDER BY $order LIMIT " . (int)$per . ' OFFSET ' . (int)$off, $p);
    return ['rows' => $rows, 'page' => $page, 'pages' => $pages, 'total' => $total];
}
function pager(array $pg): string
{
    if ($pg['pages'] <= 1) return '<div class="small text-muted mt-2">' . (int)$pg['total'] . ' data</div>';
    $link = function (int $i, string $label, bool $active = false, bool $off = false): string {
        $q = http_build_query(array_merge($_GET, ['page' => $i]));
        return '<li class="page-item' . ($active ? ' active' : '') . ($off ? ' disabled' : '') . '"><a class="page-link" href="?' . e($q) . '">' . $label . '</a></li>';
    };
    $o = '<nav class="d-print-none mt-3"><ul class="pagination pagination-sm flex-wrap mb-1">';
    $o .= $link($pg['page'] - 1, '&laquo;', false, $pg['page'] <= 1);
    for ($i = max(1, $pg['page'] - 2); $i <= min($pg['pages'], $pg['page'] + 2); $i++) $o .= $link($i, (string)$i, $i === $pg['page']);
    $o .= $link($pg['page'] + 1, '&raquo;', false, $pg['page'] >= $pg['pages']);
    return $o . '</ul><div class="small text-muted">' . (int)$pg['total'] . ' data, halaman ' . (int)$pg['page'] . ' dari ' . (int)$pg['pages'] . '</div></nav>';
}
