<?php
/* KERANGKA (modul 1): halaman beranda setelah login. Versi lengkap (statistik, grafik, stok menipis) dibuat modul 3 (F11). */
class DashboardController
{
    public static function index(): void
    {
        render('dashboard/index', ['title' => 'Dashboard', 'nav' => 'home']);
    }
}
