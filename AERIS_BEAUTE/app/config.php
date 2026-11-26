<?php
// Sesuaikan dengan server kamu.
// 'base' otomatis dihitung dari lokasi folder proyek terhadap document root Apache.
// Contoh: http://localhost/aeris_code_REB/ -> base '/aeris_code_REB'. Kalau proyek ada di root, base ''.
// Boleh diisi manual (mis. '/aeris_code_REB') kalau deteksi otomatis salah.
$__root = str_replace('\\', '/', (string)realpath(__DIR__ . '/..'));
$__doc  = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$__base = ($__doc !== '' && stripos($__root, $__doc) === 0) ? substr($__root, strlen($__doc)) : '';
return [
  'host' => '127.0.0.1',
  'db'   => 'db_aeris_beaute',
  'user' => 'root',
  'pass' => '',
  'base' => rtrim($__base, '/'),
  'gratis_ongkir_min' => 150000, // belanja >= nilai ini gratis ongkir; isi 0 untuk mematikan
  'tarif' => ['JNE Regular' => 15000, 'SiCepat BEST' => 18000, 'J&T Express' => 17000], // Rp per kg
];
