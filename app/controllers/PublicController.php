<?php
class PublicController
{
    /** Halaman cek status; datanya diambil lewat GET /api/tiket/{no_tiket}. */
    public static function cek($no = null): void
    {
        $no = strtoupper(trim((string)($no ?? ($_GET['no'] ?? ''))));
        render('public/cek', ['title' => 'Cek status servis', 'no' => $no], 'layout_public');
    }
}
