<?php
$GLOBALS['cfg'] = require __DIR__ . '/config.php';
if (is_file(__DIR__ . '/config.local.php')) {   // opsional: kredensial lokal/hosting, jangan di-commit (lihat .gitignore)
    $GLOBALS['cfg'] = array_replace_recursive($GLOBALS['cfg'], require __DIR__ . '/config.local.php');
}
date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL);
ini_set('display_errors', !empty($GLOBALS['cfg']['debug']) ? '1' : '0');
ini_set('log_errors', '1');

// Semua file di core/ hanya berisi deklarasi fungsi/kelas, jadi urutan muat tidak penting.
foreach (glob(__DIR__ . '/core/*.php') as $f) {
    require $f;
}
spl_autoload_register(function ($c) {
    foreach (['controllers', 'services'] as $d) {
        $p = __DIR__ . "/$d/$c.php";
        if (is_file($p)) { require $p; return; }
    }
});
