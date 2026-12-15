<?php
/* Jalankan tanpa Composer:  php tests/run.php   (jika PHPUnit terpasang: vendor/bin/phpunit) */
if (!class_exists('PHPUnit\Framework\TestCase')) require __DIR__ . '/shim.php';
require __DIR__ . '/LogicTest.php';

$ok = 0; $gagal = 0;
$obj = new LogicTest();
foreach (get_class_methods($obj) as $m) {
    if (strpos($m, 'test') !== 0) continue;
    try { $obj->$m(); $ok++; echo "  ok    $m\n"; }
    catch (Throwable $e) { $gagal++; echo "  GAGAL $m: " . $e->getMessage() . "\n"; }
}
echo "\n$ok lulus, $gagal gagal\n";
exit($gagal ? 1 : 0);
