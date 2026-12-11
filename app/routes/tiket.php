<?php
/* Modul 2: penerimaan unit, tiket servis, halaman publik cek status (F04-F06, F10) */
$A  = ['admin'];
$AT = ['admin', 'teknisi'];

return [
    ['GET',  '/cek',      'PublicController@cek', null],
    ['GET',  '/cek/{no}', 'PublicController@cek', null],

    ['GET',  '/tiket',                'TiketController@index',    $AT],
    ['GET',  '/tiket/baru',           'TiketController@baru',     $A],
    ['POST', '/tiket',                'TiketController@simpan',   $A],
    ['GET',  '/tiket/{id}',           'TiketController@show',     $AT],
    ['GET',  '/tiket/{id}/edit',      'TiketController@edit',     $A],
    ['POST', '/tiket/{id}/ubah',      'TiketController@ubah',     $A],
    ['POST', '/tiket/{id}/status',    'TiketController@status',   $AT],
    ['POST', '/tiket/{id}/diagnosa',  'TiketController@diagnosa', $AT],
];
