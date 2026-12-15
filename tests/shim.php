<?php
namespace PHPUnit\Framework;

/** Pengganti ringan TestCase supaya tes bisa dijalankan tanpa Composer: php tests/run.php */
class TestCase
{
    public function assertSame($e, $a, string $m = ''): void { if ($e !== $a) throw new \RuntimeException($m ?: 'Diharapkan ' . var_export($e, true) . ', didapat ' . var_export($a, true)); }
    public function assertTrue($a, string $m = ''): void { $this->assertSame(true, $a, $m); }
    public function assertFalse($a, string $m = ''): void { $this->assertSame(false, $a, $m); }
    public function assertNull($a, string $m = ''): void { $this->assertSame(null, $a, $m); }
    public function assertCount(int $n, $a, string $m = ''): void { $this->assertSame($n, count($a), $m); }
}
