<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
$cfg = require __DIR__ . '/config.php';

function db() {
  static $pdo;
  global $cfg;
  if (!$pdo) {
    $pdo = new PDO(
      "mysql:host={$cfg['host']};dbname={$cfg['db']};charset=utf8mb4",
      $cfg['user'], $cfg['pass'],
      [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
  }
  return $pdo;
}
function q($sql, $args = []) { $s = db()->prepare($sql); $s->execute($args); return $s; }
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function tgl($d) { $t = strtotime($d); return $t ? date('j M Y', $t) : '-'; }
function url($path = '') { global $cfg; return rtrim($cfg['base'], '/') . '/' . ltrim($path, '/'); }
function redirect($path) { header('Location: ' . url($path)); exit; }
// Kembali ke halaman asal (dipakai tombol favorit dsb). $referer sudah berupa URL penuh,
// jadi tidak diproses lewat url() lagi -- hanya dipakai bila berasal dari situs sendiri.
function redirect_back($fallbackPath = '') {
  $ref = $_SERVER['HTTP_REFERER'] ?? '';
  $self = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? '');
  if ($ref && strpos($ref, $self) === 0) { header('Location: ' . $ref); exit; }
  redirect($fallbackPath);
}
function json_out($data) { header('Content-Type: application/json'); echo json_encode($data); exit; }

function flash($msg = null) {
  if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
  $m = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $m;
}
function user() { return $_SESSION['user'] ?? null; }
function csrf() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field() { return '<input type="hidden" name="_csrf" value="' . csrf() . '">'; }
function check_csrf() {
  if (!hash_equals(csrf(), $_POST['_csrf'] ?? '')) { http_response_code(400); die('Token tidak valid, muat ulang halaman.'); }
}
function need_role(array $roles) {
  $u = user();
  if (!$u) { flash('Silakan masuk terlebih dahulu.'); redirect('portal/masuk'); }
  if (!in_array($u['peran'], $roles, true)) {
    http_response_code(403);
    view('404', ['title' => 'Akses ditolak', 'pesan' => 'Peran akunmu tidak berhak membuka halaman ini.']);
    exit;
  }
}
function need_login() {
  if (!user()) { flash('Masuk dulu untuk melanjutkan.'); redirect('masuk'); }
}

// Breadcrumb: $parts = [['Label', 'url atau null']]; item terakhir biasanya null (halaman aktif).
function breadcrumb(array $parts) {
  $out = '<nav class="bc" aria-label="Breadcrumb">';
  foreach ($parts as $i => $p) {
    if ($i > 0) $out .= '<span class="bcsep">&rsaquo;</span>';
    $out .= $p[1] ? '<a href="' . e($p[1]) . '">' . e($p[0]) . '</a>' : '<span class="bcnow">' . e($p[0]) . '</span>';
  }
  return $out . '</nav>';
}

function render($view, $data = []) {
  extract($data);
  ob_start();
  require __DIR__ . "/views/$view.php";
  return ob_get_clean();
}
function view($view, $data = []) {
  extract($data); // supaya $title, $nav, dsb juga tersedia di file layout
  $content = render($view, $data);
  $layout = strpos($view, 'admin/') === 0 ? 'admin/layout' : 'layout';
  require __DIR__ . "/views/$layout.php";
}

function product_image($p) { return url('img/' . rawurlencode($p['gambar'] ?: 'default_produk.jpg')); }

// Ongkir: gratis di atas ambang batas, selain itu tarif kurir per kg (pembulatan ke atas).
function hitung_ongkir($belanja, $gram, $kurir) {
  global $cfg;
  if ($cfg['gratis_ongkir_min'] > 0 && $belanja >= $cfg['gratis_ongkir_min']) return 0;
  $tarif = $cfg['tarif'][$kurir] ?? 0;
  return $tarif * max(1, (int)ceil($gram / 1000));
}

// === Keranjang (disimpan di session: [produk_id => qty]) ===
function cart_items() {
  $cart = $_SESSION['cart'] ?? [];
  if (!$cart) return [];
  $ids = array_keys($cart);
  $in = implode(',', array_fill(0, count($ids), '?'));
  $rows = q("SELECT p.*, k.nama_kategori, k.slug AS kategori_slug FROM produk p
             JOIN kategori k ON k.id = p.kategori_id
             WHERE p.status = 'aktif' AND p.id IN ($in)", $ids)->fetchAll();
  foreach ($rows as &$r) { $r['qty'] = min((int)$cart[$r['id']], (int)$r['stok']); }
  return array_values(array_filter($rows, fn($r) => $r['qty'] > 0));
}
function cart_count() { return array_sum($_SESSION['cart'] ?? []); }
function cart_subtotal($items) { return array_reduce($items, fn($a, $r) => $a + $r['harga_jual'] * $r['qty'], 0); }

// Markup drawer keranjang yang dipakai header.php dan dikirim ulang via AJAX.
function cart_drawer_html() {
  $items = cart_items();
  $sub = cart_subtotal($items);
  global $cfg;
  $need = $cfg['gratis_ongkir_min'] - $sub;
  $html = '<div class="dh"><h3>Keranjang (' . count($items) . ')</h3><button class="ib" data-cart-close aria-label="Tutup">&times;</button></div><div class="db">';
  if (!$items) {
    $html .= '<p style="margin:30px 0">Keranjangmu masih kosong. <a href="' . url('belanja') . '" data-cart-close>Lanjut belanja</a></p>';
  } else {
    if ($need > 0) $html .= '<p class="fs">Tambah ' . rp($need) . ' lagi untuk gratis ongkir</p>';
    else $html .= '<p class="fs">Selamat! Pesananmu gratis ongkir.</p>';
    $pct = $cfg['gratis_ongkir_min'] > 0 ? min(100, $sub / $cfg['gratis_ongkir_min'] * 100) : 100;
    $html .= '<div class="pb"><i style="width:' . $pct . '%"></i></div>';
    foreach ($items as $r) {
      $html .= '<div class="di"><img src="' . e(product_image($r)) . '" alt="" class="dimg">
        <div class="dg"><div class="dn"><span>' . e($r['nama_varian']) . '</span><span>' . rp($r['harga_jual']) . '</span></div>
        <div class="dqr"><form method="post" action="' . url('keranjang/ubah') . '" data-cart-form><input type="hidden" name="_csrf" value="' . csrf() . '"><input type="hidden" name="id" value="' . $r['id'] . '">
        <div class="q"><button type="submit" name="qty" value="' . max(0, $r['qty'] - 1) . '">&minus;</button><span>' . $r['qty'] . '</span><button type="submit" name="qty" value="' . min($r['stok'], $r['qty'] + 1) . '">+</button></div></form>
        <form method="post" action="' . url('keranjang/ubah') . '" data-cart-form><input type="hidden" name="_csrf" value="' . csrf() . '"><input type="hidden" name="id" value="' . $r['id'] . '"><input type="hidden" name="qty" value="0"><button class="rm" type="submit">Hapus</button></form>
        </div></div></div>';
    }
  }
  $html .= '</div><div class="df">';
  if ($items) {
    $html .= '<div class="sb"><span>Subtotal:</span><span>' . rp($sub) . '</span></div><p class="tx">Pajak dan ongkir dihitung saat checkout.</p>
      <div class="dbt"><a class="btn" href="' . url('keranjang') . '" data-cart-close>Lihat Keranjang</a><a class="btn p" href="' . url('checkout') . '" data-cart-close>Checkout</a></div>';
  }
  $html .= '</div>';
  return $html;
}
