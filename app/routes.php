<?php
/* Menggabungkan semua daftar route di app/routes/*.php (satu file per modul/anggota).
   Format tiap route: [metode, pola, Controller@aksi, peran]
   peran: null = publik, '*' = semua yang login, array = daftar peran yang boleh. */
$semua = [];
foreach (glob(__DIR__ . '/routes/*.php') as $f) {
    $semua = array_merge($semua, require $f);
}
return $semua;
