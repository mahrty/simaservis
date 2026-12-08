<?php
/* Router sederhana: pencocokan pola, cek peran, cek CSRF, penanganan error */

function dispatch(): void
{
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'HEAD') $method = 'GET';
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $b = base();
    if ($b !== '' && strpos($path, $b) === 0) $path = substr($path, strlen($b));
    $path = '/' . trim(rawurldecode($path), '/');
    if ($path === '/index.php') $path = '/';
    $isApi = strpos($path, '/api/') === 0;

    // Request API ber-token tidak butuh session (hemat file session)
    if (!$isApi || isset($_COOKIE['SIMASERVIS'])) start_session(); else $_SESSION = [];

    try {
        $routes = require ROOT . '/app/routes.php';
        $pathMatched = false;
        foreach ($routes as [$m, $pat, $handler, $roles]) {
            $re = '#^' . str_replace(['{id}', '{pid}', '{no}'], ['(\d+)', '(\d+)', '([A-Za-z0-9\-]+)'], $pat) . '$#';
            if (!preg_match($re, $path, $mm)) continue;
            $pathMatched = true;
            if ($m !== $method) continue;
            array_shift($mm);

            if (!$isApi) {
                $u = user();
                if ($roles !== null) {
                    if (!$u) redirect('/login');
                    if (is_array($roles) && !in_array($u['role'], $roles, true)) {
                        throw new HttpError('Anda tidak punya akses ke halaman ini.', 403);
                    }
                }
                if ($method === 'POST' && !csrf_ok($_POST['_csrf'] ?? null)) {
                    throw new HttpError('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.', 419);
                }
            }
            [$class, $fn] = explode('@', $handler);
            $class::$fn(...$mm);
            return;
        }
        throw new HttpError($pathMatched ? 'Metode HTTP tidak diizinkan.' : 'Halaman tidak ditemukan.', $pathMatched ? 405 : 404);
    } catch (HttpError $e) {
        if ($isApi) json_out(['ok' => false, 'message' => $e->getMessage()], $e->status);
        http_response_code($e->status);
        render('error', ['title' => 'Error ' . $e->status, 'code' => $e->status, 'msg' => $e->getMessage()], 'layout_public');
    } catch (Throwable $e) {
        error_log('[SIMASERVIS] ' . $e);
        $msg = cfg('debug') ? $e->getMessage() : 'Terjadi kesalahan pada server.';
        if ($isApi) json_out(['ok' => false, 'message' => $msg], 500);
        http_response_code(500);
        render('error', ['title' => 'Error 500', 'code' => 500, 'msg' => $msg], 'layout_public');
    }
}
