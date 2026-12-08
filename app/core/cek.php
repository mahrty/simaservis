<?php
/* Validasi masukan murni (tanpa database): nomor HP, username, tanggal, penyamaran nama */

final class Cek
{
    /** Kembalikan nomor HP yang sudah dibersihkan, atau null bila tidak valid. */
    public static function hp(string $s): ?string
    {
        $c = preg_replace('/[\s\-().]/', '', $s);
        return preg_match('/^\+?\d{8,15}$/', (string)$c) ? $c : null;
    }
    public static function username(string $s): bool { return (bool)preg_match('/^[a-z0-9_.]{3,30}$/', $s); }
    public static function tanggal(string $s): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $s);
        return $d && $d->format('Y-m-d') === $s;
    }
    /** "Budi Santoso" -> "B*** S***" untuk halaman publik. */
    public static function samar(string $nama): string
    {
        $o = [];
        foreach (preg_split('/\s+/', trim($nama)) as $w) {
            if ($w === '') continue;
            $o[] = mb_substr($w, 0, 1) . str_repeat('*', min(3, max(1, mb_strlen($w) - 1)));
        }
        return implode(' ', $o);
    }
}
