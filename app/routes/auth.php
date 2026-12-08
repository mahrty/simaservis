<?php
/* Modul 1: autentikasi, dashboard, pengguna, pelanggan (F01-F03) */
$A = ['admin'];

return [
    ['GET',  '/login',   'AuthController@form',  null],
    ['POST', '/login',   'AuthController@login', null],
    ['POST', '/logout',  'AuthController@logout', '*'],
    ['GET',  '/profil',  'AuthController@profil', '*'],
    ['POST', '/profil',  'AuthController@profilSimpan', '*'],

    ['GET',  '/',        'DashboardController@index', '*'],

    ['GET',  '/users',            'UserController@index',  $A],
    ['GET',  '/users/baru',       'UserController@baru',   $A],
    ['POST', '/users',            'UserController@simpan', $A],
    ['GET',  '/users/{id}/edit',  'UserController@edit',   $A],
    ['POST', '/users/{id}',       'UserController@ubah',   $A],
    ['POST', '/users/{id}/hapus', 'UserController@hapus',  $A],

    ['GET',  '/pelanggan',            'PelangganController@index',  $A],
    ['GET',  '/pelanggan/baru',       'PelangganController@baru',   $A],
    ['POST', '/pelanggan',            'PelangganController@simpan', $A],
    ['GET',  '/pelanggan/{id}',       'PelangganController@show',   $A],
    ['GET',  '/pelanggan/{id}/edit',  'PelangganController@edit',   $A],
    ['POST', '/pelanggan/{id}',       'PelangganController@ubah',   $A],
    ['POST', '/pelanggan/{id}/hapus', 'PelangganController@hapus',  $A],
];
