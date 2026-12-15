<?php
use PHPUnit\Framework\TestCase;

foreach (['cek', 'alur_status', 'biaya'] as $f) {
    require_once __DIR__ . "/../app/core/$f.php";
}

/** 18 kasus uji untuk aturan bisnis murni (alur status, biaya, nomor tiket, validasi). */
class LogicTest extends TestCase
{
    public function testAlurStatusHarusBerurutan(): void
    {
        $this->assertTrue(StatusFlow::allowed('Diterima', 'Diagnosa'));
        $this->assertTrue(StatusFlow::allowed('Diagnosa', 'Menunggu persetujuan biaya'));
        $this->assertTrue(StatusFlow::allowed('Selesai - siap diambil', 'Diambil'));
    }
    public function testTidakBolehLoncatStatus(): void
    {
        $this->assertFalse(StatusFlow::allowed('Diterima', 'Dalam perbaikan'));
        $this->assertFalse(StatusFlow::allowed('Diagnosa', 'Selesai - siap diambil'));
    }
    public function testTidakBolehMundur(): void
    {
        $this->assertFalse(StatusFlow::allowed('Dalam perbaikan', 'Diagnosa'));
    }
    public function testDibatalkanBolehSebelumFinal(): void
    {
        $this->assertTrue(StatusFlow::allowed('Menunggu persetujuan biaya', 'Dibatalkan'));
        $this->assertTrue(StatusFlow::allowed('Selesai - siap diambil', 'Dibatalkan'));
    }
    public function testStatusFinalTidakBisaBerubah(): void
    {
        $this->assertFalse(StatusFlow::allowed('Diambil', 'Dibatalkan'));
        $this->assertFalse(StatusFlow::allowed('Dibatalkan', 'Diterima'));
    }
    public function testNormalizeSlugDanLabel(): void
    {
        $this->assertSame('Dalam perbaikan', StatusFlow::normalize('dalam_perbaikan'));
        $this->assertSame('Selesai - siap diambil', StatusFlow::normalize('selesai'));
        $this->assertSame('Menunggu persetujuan biaya', StatusFlow::normalize('menunggu persetujuan biaya'));
        $this->assertNull(StatusFlow::normalize('ngawur'));
    }
    public function testTeknisiTidakBolehDiambilAtauBatal(): void
    {
        $this->assertTrue(StatusFlow::roleCan('teknisi', 'Dalam perbaikan'));
        $this->assertFalse(StatusFlow::roleCan('teknisi', 'Diambil'));
        $this->assertFalse(StatusFlow::roleCan('teknisi', 'Dibatalkan'));
        $this->assertFalse(StatusFlow::roleCan('pemilik', 'Diagnosa'));
        $this->assertTrue(StatusFlow::roleCan('admin', 'Diambil'));
    }
    public function testPilihanStatusSesuaiPeran(): void
    {
        $this->assertSame(['Diagnosa'], StatusFlow::choices('Diterima', 'teknisi'));
        $this->assertSame(['Diagnosa', 'Dibatalkan'], StatusFlow::choices('Diterima', 'admin'));
        $this->assertSame([], StatusFlow::choices('Diambil', 'admin'));
    }
    public function testSukuCadangHanyaSaatPerbaikan(): void
    {
        $this->assertTrue(StatusFlow::partsBoleh('Dalam perbaikan'));
        $this->assertFalse(StatusFlow::partsBoleh('Diterima'));
        $this->assertFalse(StatusFlow::partsBoleh('Selesai - siap diambil'));
    }
    public function testHitungBiayaJasaDanPart(): void
    {
        $parts = [['jumlah' => 2, 'harga_satuan' => 45000], ['jumlah' => 1, 'harga_satuan' => 350000]];
        $this->assertSame(150000 + 90000 + 350000, Biaya::total(150000, $parts));
    }
    public function testBiayaTanpaPart(): void
    {
        $this->assertSame(75000, Biaya::total(75000, []));
    }
    public function testFormatNomorTiket(): void
    {
        $this->assertSame('TFX-20261203-001', NomorTiket::format('20261203', 1));
        $this->assertSame('TFX-20261203-012', NomorTiket::format('20261203', 12));
    }
    public function testUrutanNomorTiketBerikutnya(): void
    {
        $this->assertSame(1, NomorTiket::urutan(null));
        $this->assertSame(8, NomorTiket::urutan('TFX-20261203-007'));
    }
    public function testValidasiNomorTiket(): void
    {
        $this->assertTrue(NomorTiket::valid('TFX-20261203-001'));
        $this->assertFalse(NomorTiket::valid("TFX-2026-1' OR 1=1"));
        $this->assertFalse(NomorTiket::valid('ABC-20261203-001'));
    }
    public function testNomorHp(): void
    {
        $this->assertSame('081265550101', Cek::hp('0812-6555 0101'));
        $this->assertSame('+6281265550101', Cek::hp('+62 812 6555 0101'));
        $this->assertNull(Cek::hp('12345'));
        $this->assertNull(Cek::hp('abcdefghij'));
    }
    public function testUsername(): void
    {
        $this->assertTrue(Cek::username('teknisi1'));
        $this->assertFalse(Cek::username('Admin Baru'));
        $this->assertFalse(Cek::username('ab'));
    }
    public function testTanggalValid(): void
    {
        $this->assertTrue(Cek::tanggal('2026-12-03'));
        $this->assertFalse(Cek::tanggal('2026-02-31'));
        $this->assertFalse(Cek::tanggal('03/12/2026'));
    }
    public function testNamaDisamarkanDiHalamanPublik(): void
    {
        $this->assertSame('B*** S***', Cek::samar('Budi Santoso'));
        $this->assertSame('A**', Cek::samar('Ani'));
    }
}
