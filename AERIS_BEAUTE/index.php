<?php
// Server bawaan PHP (php -S) sudah menangani file statis sendiri.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH))) return false;

require __DIR__ . '/app/core.php';
foreach (glob(__DIR__ . '/app/controllers/*.php') as $f) require $f;

$path = trim(substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen($cfg['base'])), '/');
$method = $_SERVER['REQUEST_METHOD'];

$routes = [
  // Toko
  'GET:'                          => 'Shop@home',
  'GET:belanja'                   => 'Shop@index',
  'GET:belanja/best-seller'       => 'Shop@bestSeller',
  'GET:produk/([^/]+)'            => 'Shop@detail',
  'GET:cari'                      => 'Shop@search',
  'GET:halaman/([^/]+)'           => 'Shop@page',
  'POST:favorit/toggle'           => 'Shop@toggleFavorite',

  // Keranjang & checkout
  'GET:keranjang'                 => 'Cart@index',
  'GET:keranjang/json'            => 'Cart@json',
  'POST:keranjang/tambah'         => 'Cart@add',
  'POST:keranjang/ubah'           => 'Cart@update',
  'GET:checkout'                  => 'Cart@form',
  'POST:checkout'                 => 'Cart@save',

  // Akun pelanggan
  'GET:masuk'                     => 'Auth@loginForm',
  'POST:masuk'                    => 'Auth@login',
  'GET:daftar'                    => 'Auth@registerForm',
  'POST:daftar'                   => 'Auth@register',
  'GET:keluar'                    => 'Auth@logout',
  'GET:akun'                      => 'Account@ringkasan',
  'GET:akun/riwayat'              => 'Account@riwayat',
  'POST:akun/riwayat'             => 'Account@unggahBukti',
  'GET:akun/keranjang'            => 'Account@keranjang',
  'GET:akun/favorit'              => 'Account@favorit',
  'GET:akun/profil'               => 'Account@profil',
  'POST:akun/profil'              => 'Account@profilSimpan',

  // Portal staf
  'GET:portal/masuk'              => 'Admin@loginForm',
  'POST:portal/masuk'             => 'Admin@login',
  'GET:portal/keluar'             => 'Admin@logout',
  'GET:portal'                    => 'Admin@dashboard',
  'GET:portal/pesanan'            => 'Admin@pesanan',
  'GET:portal/pesanan/(\d+)'      => 'Admin@pesananDetail',
  'POST:portal/pesanan/(\d+)'     => 'Admin@pesananAksi',
  'GET:portal/stok'               => 'Admin@stok',
  'POST:portal/stok'              => 'Admin@stokMutasi',
  'POST:portal/stok/tambah'       => 'Admin@stokTambahProduk',
  'GET:portal/jurnal'             => 'Admin@jurnal',
  'GET:portal/laporan'            => 'Admin@laporan',
];

foreach ($routes as $key => $handler) {
  [$m, $pattern] = explode(':', $key, 2);
  if ($m !== $method) continue;
  if (preg_match('#^' . $pattern . '$#', $path, $matches)) {
    array_shift($matches);
    [$class, $fn] = explode('@', $handler);
    $class .= 'Controller';
    (new $class())->$fn(...$matches);
    exit;
  }
}
http_response_code(404);
view('404', ['title' => 'Halaman tidak ditemukan']);
