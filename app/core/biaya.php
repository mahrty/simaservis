<?php
/* Perhitungan biaya servis: jasa + suku cadang. Logika murni, diuji di tests/ */

final class Biaya
{
    /** @param array $parts baris dengan kunci jumlah & harga_satuan */
    public static function total(int $jasa, array $parts): int
    {
        $t = $jasa;
        foreach ($parts as $p) $t += (int)$p['jumlah'] * (int)$p['harga_satuan'];
        return $t;
    }
}
