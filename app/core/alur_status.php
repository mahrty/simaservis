<?php
/* Alur status tiket (wajib berurutan) dan format nomor tiket. Logika murni, diuji di tests/ */

final class StatusFlow
{
    public const LABEL = [
        'diterima'             => 'Diterima',
        'diagnosa'             => 'Diagnosa',
        'menunggu_persetujuan' => 'Menunggu persetujuan biaya',
        'dalam_perbaikan'      => 'Dalam perbaikan',
        'selesai'              => 'Selesai - siap diambil',
        'diambil'              => 'Diambil',
        'dibatalkan'           => 'Dibatalkan',
    ];
    /** Urutan wajib (Dibatalkan bukan bagian urutan). */
    public const ORDER = ['Diterima', 'Diagnosa', 'Menunggu persetujuan biaya', 'Dalam perbaikan', 'Selesai - siap diambil', 'Diambil'];
    public const FINAL = ['Diambil', 'Dibatalkan'];
    public const TEKNISI = ['Diagnosa', 'Menunggu persetujuan biaya', 'Dalam perbaikan', 'Selesai - siap diambil'];

    /** Terima slug ("dalam_perbaikan") atau label lengkap, kembalikan label resmi atau null. */
    public static function normalize(string $s): ?string
    {
        $s = trim($s);
        $k = strtolower(str_replace([' ', '-'], '_', $s));
        if (isset(self::LABEL[$k])) return self::LABEL[$k];
        foreach (self::LABEL as $l) if (strcasecmp($l, $s) === 0) return $l;
        return null;
    }
    public static function isFinal(string $s): bool { return in_array($s, self::FINAL, true); }
    public static function next(string $cur): ?string
    {
        $i = array_search($cur, self::ORDER, true);
        return $i === false ? null : (self::ORDER[$i + 1] ?? null);
    }
    /** Hanya boleh ke tahap berikutnya (tanpa loncat), atau Dibatalkan sebelum status final. */
    public static function allowed(string $from, string $to): bool
    {
        if (self::isFinal($from)) return false;
        if ($to === 'Dibatalkan') return true;
        return self::next($from) === $to;
    }
    public static function roleCan(string $role, string $to): bool
    {
        if ($role === 'admin') return true;
        if ($role === 'teknisi') return in_array($to, self::TEKNISI, true);
        return false;
    }
    public static function choices(string $from, string $role): array
    {
        $o = [];
        foreach (self::LABEL as $l) if (self::allowed($from, $l) && self::roleCan($role, $l)) $o[] = $l;
        return $o;
    }
    /** Suku cadang hanya boleh dicatat saat pemeriksaan/perbaikan. */
    public static function partsBoleh(string $s): bool
    {
        return in_array($s, ['Diagnosa', 'Menunggu persetujuan biaya', 'Dalam perbaikan'], true);
    }
    /** Diagnosa & biaya jasa boleh diubah sampai perbaikan berjalan. */
    public static function editBoleh(string $s): bool
    {
        return in_array($s, ['Diterima', 'Diagnosa', 'Menunggu persetujuan biaya', 'Dalam perbaikan'], true);
    }
}

final class NomorTiket
{
    public static function format(string $ymd, int $urutan): string { return sprintf('TFX-%s-%03d', $ymd, $urutan); }
    public static function urutan(?string $terakhir): int
    {
        if (!$terakhir || !preg_match('/-(\d+)$/', $terakhir, $m)) return 1;
        return (int)$m[1] + 1;
    }
    public static function valid(string $s): bool { return (bool)preg_match('/^TFX-\d{8}-\d{3,}$/', $s); }
}
