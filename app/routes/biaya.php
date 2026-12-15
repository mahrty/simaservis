<?php
/* Modul 3: suku cadang, biaya & pembayaran, laporan, REST API (F07-F09, F12) */
$A  = ['admin'];
$AT = ['admin', 'teknisi'];
$AP = ['admin', 'pemilik'];

return [
    ['GET',  '/parts',            'PartController@index',  $AT],
    ['GET',  '/parts/baru',       'PartController@baru',   $A],
    ['POST', '/parts',            'PartController@simpan', $A],
    ['GET',  '/parts/{id}/edit',  'PartController@edit',   $A],
    ['POST', '/parts/{id}',       'PartController@ubah',   $A],
    ['POST', '/parts/{id}/hapus', 'PartController@hapus',  $A],

    ['POST', '/tiket/{id}/part',             'BiayaController@part',      $AT],
    ['POST', '/tiket/{id}/part/{pid}/hapus', 'BiayaController@partHapus', $AT],
    ['POST', '/tiket/{id}/bayar',            'BiayaController@bayar',     $A],
    ['GET',  '/tiket/{id}/nota',             'BiayaController@nota',      $AT],

    ['GET',  '/laporan',       'LaporanController@index', $AP],
    ['GET',  '/laporan/excel', 'LaporanController@excel', $AP],

    // REST API (autentikasi ditangani ApiController: Bearer token atau session+CSRF)
    ['POST', '/api/login',             'ApiController@login',  null],
    ['POST', '/api/logout',            'ApiController@logout', null],
    ['GET',  '/api/tiket/{no}',        'ApiController@tiket',  null],
    ['GET',  '/api/suku-cadang',       'ApiController@parts',  null],
    ['POST', '/api/tiket/{id}/status', 'ApiController@status', null],
];
